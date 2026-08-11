<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;

class TicketCommissionController extends Controller
{
    /**
     * Display a listing of bookings with computed commission and the settings form.
     */
    public function index(Request $request)
    {
        $incomeRefTypes = [
            'booking_customer_paid',
            'booking_service_income',
            'booking_change_customer_income',
            'booking_supplement_income'
        ];
        $expenseRefTypes = [
            'booking_refund_customer_expense'
        ];
        $allRefTypes = array_merge($incomeRefTypes, $expenseRefTypes);

        $bookingsQuery = Booking::where(function ($q) use ($allRefTypes) {
                $q->whereHas('transactions', function ($sub) use ($allRefTypes) {
                    $sub->where('status', 'approved')
                        ->whereIn('reference_type', $allRefTypes);
                })
                ->orWhere('status', 'cancelled')
                ->orWhere('customer_payment_status', 'paid');
            })
            ->with(['seller', 'customerTransaction', 'transactions' => function ($q) use ($allRefTypes) {
                $q->where('status', 'approved')
                  ->whereIn('reference_type', $allRefTypes)
                  ->orderBy('transaction_date', 'asc');
            }])
            ->latest();

        // Filter by seller / restriction by permission
        if (auth()->user()->can('view_all_business_results')) {
            if ($request->filled('seller_id')) {
                $bookingsQuery->where('seller_id', $request->seller_id);
            }
        } else {
            $bookingsQuery->where('seller_id', auth()->id());
        }

        // Filter by search (PNR or Customer)
        if ($request->filled('search')) {
            $search = $request->search;
            $bookingsQuery->where(function ($q) use ($search) {
                $searchLower = mb_strtolower($search, 'UTF-8');
                $q->where('pnr_code', 'like', "%{$search}%")
                  ->orWhereRaw("JSON_SEARCH(LOWER(customer_name), 'one', ?, NULL, '$[*].name') IS NOT NULL", ["%{$searchLower}%"])
                  ->orWhereRaw("LOWER(CONVERT(customer_name USING utf8mb4)) LIKE ?", ["%{$searchLower}%"]);
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $startDate = $request->start_date;
            $bookingsQuery->where(function ($q) use ($startDate, $allRefTypes) {
                $q->whereHas('transactions', function ($sq) use ($startDate, $allRefTypes) {
                    $sq->where('status', 'approved')
                       ->whereIn('reference_type', $allRefTypes)
                       ->whereDate('transaction_date', '>=', $startDate);
                })
                ->orWhereDate('created_at', '>=', $startDate)
                ->orWhereDate('updated_at', '>=', $startDate);
            });
        }

        if ($request->filled('end_date')) {
            $endDate = $request->end_date;
            $bookingsQuery->where(function ($q) use ($endDate, $allRefTypes) {
                $q->whereHas('transactions', function ($sq) use ($endDate, $allRefTypes) {
                    $sq->where('status', 'approved')
                       ->whereIn('reference_type', $allRefTypes)
                       ->whereDate('transaction_date', '<=', $endDate);
                })
                ->orWhereDate('created_at', '<=', $endDate)
                ->orWhereDate('updated_at', '<=', $endDate);
            });
        }

        $bookings = $bookingsQuery->get();

        // Get current settings (with default values if not set yet)
        $settings = json_decode(SiteSetting::get('ticket_commission_settings', '{}'), true);
        $settings = array_merge([
            'domestic_1' => 0,
            'domestic_2' => 0,
            'international_1' => 0,
            'international_2' => 0,
        ], $settings);

        // Group by seller_id
        $sellerGroups = $bookings->groupBy('seller_id');
        $sellerData = [];

        foreach ($sellerGroups as $sellerId => $group) {
            $sellerName = 'Không xác định';
            if ($sellerId) {
                $seller = $group->first()->seller;
                $sellerName = $seller ? $seller->name : 'Không xác định';
            }

            $totalCommission = 0;
            $detailedBookings = [];

            foreach ($group as $b) {
                $key = $b->ticket_type . '_' . $b->trip_type;
                $unitCommission = $settings[$key] ?? 0;
                $ticketCommission = $unitCommission * ($b->quantity ?? 1);
                $totalCommission += $ticketCommission;

                // 1. Dòng chính của vé (Vé bán / Vé hủy)
                $mainSaleDate = '—';
                if ($b->customerTransaction && $b->customerTransaction->transaction_date) {
                    $mainSaleDate = $b->customerTransaction->transaction_date->format('d/m/Y');
                } elseif ($b->customerTransaction && $b->customerTransaction->created_at) {
                    $mainSaleDate = $b->customerTransaction->created_at->format('d/m/Y');
                } elseif ($b->created_at) {
                    $mainSaleDate = $b->created_at->format('d/m/Y');
                }

                $mainPrice = (float) ($b->selling_price ?? 0);

                $detailedBookings[] = [
                    'pnr_code'      => $b->pnr_code,
                    'customer_name' => $b->formatted_customer_name,
                    'ticket_type'   => $b->ticket_type,
                    'trip_type'     => $b->trip_type,
                    'sale_date'     => $mainSaleDate,
                    'commission'    => $ticketCommission,
                    'points'        => round($mainPrice / 1000000, 2),
                    'selling_price' => $mainPrice,
                    'is_expense'    => false,
                    'txn_label'     => $b->status === 'cancelled' ? 'Thu tiền vé (Vé hủy)' : 'Thu tiền vé',
                ];

                // 2. Dòng các giao dịch bổ sung / dịch vụ / hoàn tiền đã duyệt
                $supplementalTxns = $b->transactions->filter(function ($t) {
                    return $t->status === 'approved' && $t->reference_type !== 'booking_customer_paid';
                });

                // Lọc theo khoảng ngày nếu người dùng chọn lọc ngày
                if ($request->filled('start_date') || $request->filled('end_date')) {
                    $supplementalTxns = $supplementalTxns->filter(function ($t) use ($request) {
                        $date = $t->transaction_date ? $t->transaction_date->format('Y-m-d') : $t->created_at->format('Y-m-d');
                        if ($request->filled('start_date') && $date < $request->start_date) return false;
                        if ($request->filled('end_date') && $date > $request->end_date) return false;
                        return true;
                    });
                }

                foreach ($supplementalTxns as $t) {
                    $isExpense = $t->type === 'expense';
                    $amount = (float) $t->amount;
                    $signedAmount = $isExpense ? -$amount : $amount;

                    $label = 'Phiếu thu';
                    if ($t->reference_type === 'booking_service_income') {
                        $label = 'Dịch vụ';
                    } elseif ($t->reference_type === 'booking_change_customer_income') {
                        $label = 'Phí đổi vé';
                    } elseif ($t->reference_type === 'booking_supplement_income') {
                        $label = 'Thu bổ sung';
                    } elseif ($t->reference_type === 'booking_refund_customer_expense') {
                        $label = 'Chi hoàn tiền';
                    }

                    $detailedBookings[] = [
                        'pnr_code'      => $b->pnr_code,
                        'customer_name' => $b->formatted_customer_name,
                        'ticket_type'   => $b->ticket_type,
                        'trip_type'     => $b->trip_type,
                        'sale_date'     => $t->transaction_date ? $t->transaction_date->format('d/m/Y') : $t->created_at->format('d/m/Y'),
                        'commission'    => 0,
                        'points'        => round($signedAmount / 1000000, 2),
                        'selling_price' => $signedAmount,
                        'is_expense'    => $isExpense,
                        'txn_label'     => $label,
                    ];
                }
            }

            $totalRevenue = collect($detailedBookings)->sum('selling_price');

            $sellerData[] = [
                'seller_id'        => $sellerId ?: 0,
                'seller_name'      => $sellerName,
                'ticket_count'     => $group->sum('quantity'),
                'total_revenue'    => $totalRevenue,
                'total_commission' => $totalCommission,
                'total_points'     => round($totalRevenue / 1000000),
                'bookings'         => $detailedBookings,
            ];
        }

        // Sort by total commission descending
        usort($sellerData, function ($a, $b) {
            return $b['total_commission'] <=> $a['total_commission'];
        });

        // Fetch users for dropdown filtering
        $users = User::all();

        return view('admin.ticket_commissions.index', compact('sellerData', 'settings', 'users'));
    }

    /**
     * Export the commission report to Excel.
     */
    public function exportExcel(Request $request)
    {
        $incomeRefTypes = [
            'booking_customer_paid',
            'booking_service_income',
            'booking_change_customer_income',
            'booking_supplement_income'
        ];
        $expenseRefTypes = [
            'booking_refund_customer_expense'
        ];
        $allRefTypes = array_merge($incomeRefTypes, $expenseRefTypes);

        $bookingsQuery = Booking::where(function ($q) use ($allRefTypes) {
                $q->whereHas('transactions', function ($sub) use ($allRefTypes) {
                    $sub->where('status', 'approved')
                        ->whereIn('reference_type', $allRefTypes);
                })
                ->orWhere('status', 'cancelled')
                ->orWhere('customer_payment_status', 'paid');
            })
            ->with(['seller', 'customerTransaction', 'transactions' => function ($q) use ($allRefTypes) {
                $q->where('status', 'approved')
                  ->whereIn('reference_type', $allRefTypes)
                  ->orderBy('transaction_date', 'asc');
            }])
            ->latest();

        // Filter by seller / restriction by permission
        if (auth()->user()->can('view_all_business_results')) {
            if ($request->filled('seller_id')) {
                $bookingsQuery->where('seller_id', $request->seller_id);
            }
        } else {
            $bookingsQuery->where('seller_id', auth()->id());
        }

        // Filter by search (PNR or Customer)
        if ($request->filled('search')) {
            $search = $request->search;
            $bookingsQuery->where(function ($q) use ($search) {
                $searchLower = mb_strtolower($search, 'UTF-8');
                $q->where('pnr_code', 'like', "%{$search}%")
                  ->orWhereRaw("JSON_SEARCH(LOWER(customer_name), 'one', ?, NULL, '$[*].name') IS NOT NULL", ["%{$searchLower}%"])
                  ->orWhereRaw("LOWER(CONVERT(customer_name USING utf8mb4)) LIKE ?", ["%{$searchLower}%"]);
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $startDate = $request->start_date;
            $bookingsQuery->where(function ($q) use ($startDate, $allRefTypes) {
                $q->whereHas('transactions', function ($sq) use ($startDate, $allRefTypes) {
                    $sq->where('status', 'approved')
                       ->whereIn('reference_type', $allRefTypes)
                       ->whereDate('transaction_date', '>=', $startDate);
                })
                ->orWhereDate('created_at', '>=', $startDate)
                ->orWhereDate('updated_at', '>=', $startDate);
            });
        }

        if ($request->filled('end_date')) {
            $endDate = $request->end_date;
            $bookingsQuery->where(function ($q) use ($endDate, $allRefTypes) {
                $q->whereHas('transactions', function ($sq) use ($endDate, $allRefTypes) {
                    $sq->where('status', 'approved')
                       ->whereIn('reference_type', $allRefTypes)
                       ->whereDate('transaction_date', '<=', $endDate);
                })
                ->orWhereDate('created_at', '<=', $endDate)
                ->orWhereDate('updated_at', '<=', $endDate);
            });
        }

        $bookings = $bookingsQuery->get();

        // Get current settings
        $settings = json_decode(SiteSetting::get('ticket_commission_settings', '{}'), true);
        $settings = array_merge([
            'domestic_1' => 0,
            'domestic_2' => 0,
            'international_1' => 0,
            'international_2' => 0,
        ], $settings);

        // Group by seller_id
        $sellerGroups = $bookings->groupBy('seller_id');
        $sellerData = [];

        foreach ($sellerGroups as $sellerId => $group) {
            $sellerName = 'Không xác định';
            if ($sellerId) {
                $seller = $group->first()->seller;
                $sellerName = $seller ? $seller->name : 'Không xác định';
            }

            $domestic_1_count = 0;
            $domestic_2_count = 0;
            $international_1_count = 0;
            $international_2_count = 0;
            $totalRevenue = 0;

            foreach ($group as $b) {
                $qty = $b->quantity ?? 1;
                if ($b->ticket_type === 'domestic') {
                    if ($b->trip_type == 2) {
                        $domestic_2_count += $qty;
                    } else {
                        $domestic_1_count += $qty;
                    }
                } else {
                    if ($b->trip_type == 2) {
                        $international_2_count += $qty;
                    } else {
                        $international_1_count += $qty;
                    }
                }

                // Doanh thu vé chính
                $bRevenue = (float) ($b->selling_price ?? 0);

                // Cộng/trừ các giao dịch bổ sung đã duyệt
                $supplementalTxns = $b->transactions->filter(function ($t) {
                    return $t->status === 'approved' && $t->reference_type !== 'booking_customer_paid';
                });

                foreach ($supplementalTxns as $t) {
                    if ($t->type === 'expense') {
                        $bRevenue -= (float) $t->amount;
                    } else {
                        $bRevenue += (float) $t->amount;
                    }
                }

                $totalRevenue += $bRevenue;
            }

            $totalComm = ($domestic_1_count * $settings['domestic_1']) +
                         ($domestic_2_count * $settings['domestic_2']) +
                         ($international_1_count * $settings['international_1']) +
                         ($international_2_count * $settings['international_2']);

            $sellerData[] = [
                'seller_name' => $sellerName,
                'domestic_1' => $domestic_1_count,
                'domestic_2' => $domestic_2_count,
                'international_1' => $international_1_count,
                'international_2' => $international_2_count,
                'total_commission' => $totalComm,
                'total_points' => round($totalRevenue / 1000000),
            ];
        }

        // Sort by total commission descending (matching the web view)
        usort($sellerData, function ($a, $b) {
            return $b['total_commission'] <=> $a['total_commission'];
        });

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Hoa hồng bán vé');

        // Set default font to Times New Roman to match administrative style
        $spreadsheet->getDefaultStyle()->getFont()->setName('Times New Roman')->setSize(11);

        // Page settings: orientation landscape for wider sheets
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        // Header info
        $sheet->setCellValue('A1', 'CÔNG TY CỔ PHẦN DU LỊCH KBTECH TRAVEL');
        $sheet->setCellValue('A2', 'Số 11, đường Huỳnh Thúc Kháng, Phường Trường Vinh, tỉnh Nghệ An');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A2')->getFont()->setSize(11);

        // Title
        $titleDate = '';
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = \Illuminate\Support\Carbon::parse($request->start_date);
            $endDate = \Illuminate\Support\Carbon::parse($request->end_date);
            if ($startDate->format('Y-m') === $endDate->format('Y-m')) {
                $titleDate = "THÁNG " . $startDate->format('n/Y');
            } else {
                $titleDate = "TỪ THÁNG " . $startDate->format('n/Y') . " ĐẾN THÁNG " . $endDate->format('n/Y');
            }
        } elseif ($request->filled('start_date')) {
            $titleDate = "TỪ THÁNG " . \Illuminate\Support\Carbon::parse($request->start_date)->format('n/Y');
        } else {
            $titleDate = "THÁNG " . now()->format('n/Y');
        }
        
        $sheet->mergeCells('A4:M4');
        $sheet->setCellValue('A4', "BẢNG THANH TOÁN HOA HỒNG BÁN VÉ MÁY BAY $titleDate");
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(4)->setRowHeight(35);

        // Row 6 & 7 Header setup
        // Merges
        $sheet->mergeCells('A6:A7'); // TT
        $sheet->mergeCells('B6:B7'); // Cán bộ nhân viên
        $sheet->mergeCells('C6:J6'); // Số vé bán ra
        $sheet->mergeCells('K6:K7'); // Tổng điểm
        $sheet->mergeCells('L6:L7'); // Tổng tiền thanh toán
        $sheet->mergeCells('M6:M7'); // Ghi chú

        // Header values
        $sheet->setCellValue('A6', 'TT');
        $sheet->setCellValue('B6', 'Cán bộ nhân viên');
        $sheet->setCellValue('C6', 'Số vé bán ra');
        $sheet->setCellValue('K6', 'Tổng điểm');
        $sheet->setCellValue('L6', 'Tổng tiền thanh toán');
        $sheet->setCellValue('M6', 'Ghi chú');

        $sheet->setCellValue('C7', 'Nội địa 1 chiều');
        $sheet->setCellValue('D7', 'Số tiền');
        $sheet->setCellValue('E7', 'Nội địa khứ hồi');
        $sheet->setCellValue('F7', 'Số tiền');
        $sheet->setCellValue('G7', 'Quốc tế 1 chiều');
        $sheet->setCellValue('H7', 'Số tiền');
        $sheet->setCellValue('I7', 'Quốc tế khứ hồi');
        $sheet->setCellValue('J7', 'Số tiền');

        // Header formatting
        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];

        $sheet->getStyle('A6:M7')->applyFromArray($headerStyle);

        // Set row heights for header
        $sheet->getRowDimension(6)->setRowHeight(25);
        $sheet->getRowDimension(7)->setRowHeight(25);

        // Data output starting from row 8
        $row = 8;
        foreach ($sellerData as $index => $data) {
            $sheet->setCellValue("A$row", $index + 1);
            $sheet->setCellValue("B$row", $data['seller_name']);
            
            $sheet->setCellValue("C$row", $data['domestic_1']);
            $sheet->setCellValue("D$row", $settings['domestic_1']);
            
            $sheet->setCellValue("E$row", $data['domestic_2']);
            $sheet->setCellValue("F$row", $settings['domestic_2']);
            
            $sheet->setCellValue("G$row", $data['international_1']);
            $sheet->setCellValue("H$row", $settings['international_1']);
            
            $sheet->setCellValue("I$row", $data['international_2']);
            $sheet->setCellValue("J$row", $settings['international_2']);

            $sheet->setCellValue("K$row", $data['total_points']);
            // Formula: L8 = C8*D8 + E8*F8 + G8*H8 + I8*J8
            $sheet->setCellValue("L$row", "=C$row*D$row+E$row*F$row+G$row*H$row+I$row*J$row");
            $sheet->setCellValue("M$row", '');

            $row++;
        }

        $endRow = $row - 1;

        // Total Row
        $sheet->mergeCells("A$row:B$row");
        $sheet->setCellValue("A$row", 'TỔNG CỘNG');
        
        if ($endRow < 8) {
            $sheet->setCellValue("C$row", 0);
            $sheet->setCellValue("E$row", 0);
            $sheet->setCellValue("G$row", 0);
            $sheet->setCellValue("I$row", 0);
            $sheet->setCellValue("K$row", 0);
            $sheet->setCellValue("L$row", 0);
        } else {
            $sheet->setCellValue("C$row", "=SUM(C8:C$endRow)");
            $sheet->setCellValue("E$row", "=SUM(E8:E$endRow)");
            $sheet->setCellValue("G$row", "=SUM(G8:G$endRow)");
            $sheet->setCellValue("I$row", "=SUM(I8:I$endRow)");
            $sheet->setCellValue("K$row", "=SUM(K8:K$endRow)");
            $sheet->setCellValue("L$row", "=SUM(L8:L$endRow)");
        }
        $sheet->setCellValue("D$row", '');
        $sheet->setCellValue("F$row", '');
        $sheet->setCellValue("H$row", '');
        $sheet->setCellValue("J$row", '');
        $sheet->setCellValue("M$row", '');

        // Formatting cells
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];

        $sheet->getStyle("A8:M$row")->applyFromArray($dataStyle);

        // Center alignments
        $centerCols = ['A', 'C', 'E', 'G', 'I', 'K'];
        foreach ($centerCols as $col) {
            $sheet->getStyle("{$col}8:{$col}$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

        // Decimal formatting for points (Column K)
        $sheet->getStyle("K8:K$row")->getNumberFormat()->setFormatCode('#,##0');

        // Right alignments
        $moneyCols = ['D', 'F', 'H', 'J', 'L'];
        foreach ($moneyCols as $col) {
            $sheet->getStyle("{$col}8:{$col}$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("{$col}8:{$col}$row")->getNumberFormat()->setFormatCode('#,##0');
        }

        // Bold for total row
        $sheet->getStyle("A$row:M$row")->getFont()->setBold(true);
        $sheet->getStyle("A$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Center vertical alignment and set row heights for all data rows
        $sheet->getStyle("A8:M$row")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        for ($i = 8; $i <= $row; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(20);
        }

        // Signatures setup
        $sigDateRow = $row + 2;
        $sigTitleRow = $sigDateRow + 1;
        
        $sheet->mergeCells("K$sigDateRow:M$sigDateRow");
        $sheet->setCellValue("K$sigDateRow", "Nghệ An, ngày " . date('j') . " tháng " . date('m') . " năm " . date('Y'));
        $sheet->getStyle("K$sigDateRow")->getFont()->setItalic(true)->setSize(11);
        $sheet->getStyle("K$sigDateRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Titles
        $sheet->mergeCells("A$sigTitleRow:C$sigTitleRow");
        $sheet->setCellValue("A$sigTitleRow", 'Giám đốc');
        
        $sheet->mergeCells("E$sigTitleRow:I$sigTitleRow");
        $sheet->setCellValue("E$sigTitleRow", 'TP. KBTECH Travel');
        
        $sheet->mergeCells("K$sigTitleRow:M$sigTitleRow");
        $sheet->setCellValue("K$sigTitleRow", 'Người lập');

        $sheet->getStyle("A$sigTitleRow:M$sigTitleRow")->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle("A$sigTitleRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("E$sigTitleRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("K$sigTitleRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Set explicit column widths for beautiful layout without merged cell auto-size bugs
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(12);
        $sheet->getColumnDimension('D')->setWidth(12);
        $sheet->getColumnDimension('E')->setWidth(12);
        $sheet->getColumnDimension('F')->setWidth(12);
        $sheet->getColumnDimension('G')->setWidth(12);
        $sheet->getColumnDimension('H')->setWidth(12);
        $sheet->getColumnDimension('I')->setWidth(12);
        $sheet->getColumnDimension('J')->setWidth(12);
        $sheet->getColumnDimension('K')->setWidth(14);
        $sheet->getColumnDimension('L')->setWidth(16);
        $sheet->getColumnDimension('M')->setWidth(12);

        // Output file download
        $filename = "Hoa_Hong_Ban_Ve_May_Bay_" . date('Ymd_His') . ".xlsx";
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Update the commission settings.
     */
    public function updateSettings(Request $request)
    {
        $this->authorize('view_finance');

        $validated = $request->validate([
            'domestic_1' => 'required|numeric|min:0',
            'domestic_2' => 'required|numeric|min:0',
            'international_1' => 'required|numeric|min:0',
            'international_2' => 'required|numeric|min:0',
        ]);

        SiteSetting::set('ticket_commission_settings', json_encode($validated), 'Cấu hình hoa hồng vé máy bay');

        return back()->with('success', 'Cập nhật cấu hình hoa hồng thành công!');
    }
}

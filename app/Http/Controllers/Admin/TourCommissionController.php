<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TourCommissionController extends Controller
{
    /**
     * Display a listing of tour commissions grouped by consultant.
     */
    public function index(Request $request)
    {
        $toursQuery = Tour::with(['consultant', 'tourCustomers'])->latest();

        // 1. Filter by consultant / restriction by permission
        if (auth()->user()->can('view_all_business_results')) {
            if ($request->filled('consultant_id')) {
                $toursQuery->where('consultant_id', $request->consultant_id);
            }
        } else {
            $toursQuery->where('consultant_id', auth()->id());
        }

        // 2. Filter by search (name or code)
        if ($request->filled('search')) {
            $search = $request->search;
            $toursQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('tour_code', 'like', "%{$search}%");
            });
        }

        // 3. Filter by date range (departure_date)
        if ($request->filled('start_date')) {
            $toursQuery->whereDate('departure_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $toursQuery->whereDate('departure_date', '<=', $request->end_date);
        }

        $tours = $toursQuery->get();

        // Group by consultant_id
        $toursGrouped = $tours->groupBy('consultant_id');
        $consultantData = [];

        foreach ($toursGrouped as $consultantId => $group) {
            // Only process tours that have a consultant assigned
            if (!$consultantId) {
                continue;
            }

            $consultant = $group->first()->consultant;
            $consultantName = $consultant ? $consultant->name : 'Không xác định';

            $totalCommission = 0;
            $totalRevenue = 0;
            $detailedTours = [];

            foreach ($group as $tour) {
                // Calculate revenue using the exact tour pricing logic
                $revenue = 0;
                foreach ($tour->tourCustomers as $customer) {
                    $adultCost = $tour->price * ($customer->adult_count ?? 0);
                    $childCost = $tour->price * ($customer->child_count ?? 0) * ($tour->children_price ?? 0) / 100;
                    $infantCost = $tour->price * ($customer->infant_count ?? 0) * ($tour->baby_price ?? 0) / 100;
                    $revenue += $adultCost + $childCost + $infantCost;
                }

                $netRevenue = $revenue;
                if ($tour->status === 'hủy') {
                    // Lấy các phiếu chi liên quan đến tour
                    // 1. Chi phí quản lý và chi phí dịch vụ của tour
                    $managementCostIds = \App\Models\TourManagementCost::where('tour_id', $tour->id)->pluck('id')->toArray();
                    $serviceCostIds = \App\Models\TourServiceCost::where('tour_id', $tour->id)->pluck('id')->toArray();

                    $costExpense = \App\Models\Transaction::where('type', 'expense')
                        ->where('status', 'approved')
                        ->where(function($q) use ($managementCostIds, $serviceCostIds) {
                            $q->where(function($sq) use ($managementCostIds) {
                                $sq->where('reference_type', 'tour_management_cost')
                                   ->whereIn('reference_id', $managementCostIds);
                            })->orWhere(function($sq) use ($serviceCostIds) {
                                $sq->where('reference_type', 'tour_service_cost')
                                   ->whereIn('reference_id', $serviceCostIds);
                            });
                        })
                        ->sum('amount');

                    // 2. Chi trực tiếp liên quan đến tour ID (lọc theo reference_type = 'tour' để tránh xung đột ID)
                    $directExpense = \App\Models\Transaction::where('type', 'expense')
                        ->where('status', 'approved')
                        ->where('reference_id', $tour->id)
                        ->where('reference_type', 'tour')
                        ->sum('amount');

                    $totalExpense = $costExpense + $directExpense;
                    $netRevenue = max(0, $revenue - $totalExpense);
                }

                $commission = $netRevenue * ($tour->commission_percent ?? 0) / 100;
                
                $totalRevenue += $netRevenue;
                $totalCommission += $commission;

                $detailedTours[] = [
                    'id' => $tour->id,
                    'tour_code' => $tour->tour_code,
                    'name' => $tour->name,
                    'departure_date' => $tour->departure_date ? $tour->departure_date->format('d/m/Y') : '—',
                    'revenue' => $netRevenue,
                    'commission_percent' => $tour->commission_percent ?? 0,
                    'commission' => $commission,
                    'points' => round($netRevenue / 1000000, 2),
                ];
            }

            $consultantData[] = [
                'consultant_id' => $consultantId,
                'consultant_name' => $consultantName,
                'tour_count' => $group->count(),
                'total_revenue' => $totalRevenue,
                'total_commission' => $totalCommission,
                'total_points' => round($totalRevenue / 1000000),
                'tours' => $detailedTours,
            ];
        }

        // Sort by total commission descending
        usort($consultantData, function ($a, $b) {
            return $b['total_commission'] <=> $a['total_commission'];
        });

        // Fetch users for dropdown filtering
        $users = User::all();

        return view('admin.tour_commissions.index', compact('consultantData', 'users'));
    }

    /**
     * Export the commission report to Excel.
     */
    public function exportExcel(Request $request)
    {
        $toursQuery = Tour::with(['consultant', 'tourCustomers'])->latest();

        if (auth()->user()->can('view_all_business_results')) {
            if ($request->filled('consultant_id')) {
                $toursQuery->where('consultant_id', $request->consultant_id);
            }
        } else {
            $toursQuery->where('consultant_id', auth()->id());
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $toursQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('tour_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $toursQuery->whereDate('departure_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $toursQuery->whereDate('departure_date', '<=', $request->end_date);
        }

        $tours = $toursQuery->get();

        $toursGrouped = $tours->groupBy('consultant_id');
        $consultantData = [];

        foreach ($toursGrouped as $consultantId => $group) {
            if (!$consultantId) {
                continue;
            }

            $consultant = $group->first()->consultant;
            $consultantName = $consultant ? $consultant->name : 'Không xác định';

            $totalCommission = 0;
            $totalRevenue = 0;
            $detailedTours = [];

            foreach ($group as $tour) {
                $revenue = 0;
                foreach ($tour->tourCustomers as $customer) {
                    $adultCost = $tour->price * ($customer->adult_count ?? 0);
                    $childCost = $tour->price * ($customer->child_count ?? 0) * ($tour->children_price ?? 0) / 100;
                    $infantCost = $tour->price * ($customer->infant_count ?? 0) * ($tour->baby_price ?? 0) / 100;
                    $revenue += $adultCost + $childCost + $infantCost;
                }

                $netRevenue = $revenue;
                if ($tour->status === 'hủy') {
                    // Lấy các phiếu chi liên quan đến tour
                    // 1. Chi phí quản lý và chi phí dịch vụ của tour
                    $managementCostIds = \App\Models\TourManagementCost::where('tour_id', $tour->id)->pluck('id')->toArray();
                    $serviceCostIds = \App\Models\TourServiceCost::where('tour_id', $tour->id)->pluck('id')->toArray();

                    $costExpense = \App\Models\Transaction::where('type', 'expense')
                        ->where('status', 'approved')
                        ->where(function($q) use ($managementCostIds, $serviceCostIds) {
                            $q->where(function($sq) use ($managementCostIds) {
                                $sq->where('reference_type', 'tour_management_cost')
                                   ->whereIn('reference_id', $managementCostIds);
                            })->orWhere(function($sq) use ($serviceCostIds) {
                                $sq->where('reference_type', 'tour_service_cost')
                                   ->whereIn('reference_id', $serviceCostIds);
                            });
                        })
                        ->sum('amount');

                    // 2. Chi trực tiếp liên quan đến tour ID (lọc theo reference_type = 'tour' để tránh xung đột ID)
                    $directExpense = \App\Models\Transaction::where('type', 'expense')
                        ->where('status', 'approved')
                        ->where('reference_id', $tour->id)
                        ->where('reference_type', 'tour')
                        ->sum('amount');

                    $totalExpense = $costExpense + $directExpense;
                    $netRevenue = max(0, $revenue - $totalExpense);
                }

                $commission = $netRevenue * ($tour->commission_percent ?? 0) / 100;
                
                $totalRevenue += $netRevenue;
                $totalCommission += $commission;

                $detailedTours[] = [
                    'tour_code' => $tour->tour_code,
                    'name' => $tour->name,
                    'departure_date' => $tour->departure_date ? $tour->departure_date->format('d/m/Y') : '—',
                    'revenue' => $netRevenue,
                    'commission_percent' => $tour->commission_percent ?? 0,
                    'commission' => $commission,
                ];
            }

            $consultantData[] = [
                'consultant_name' => $consultantName,
                'tour_count' => $group->count(),
                'total_revenue' => $totalRevenue,
                'total_commission' => $totalCommission,
                'total_points' => round($totalRevenue / 1000000),
                'tours' => $detailedTours,
            ];
        }

        usort($consultantData, function ($a, $b) {
            return $b['total_commission'] <=> $a['total_commission'];
        });

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Hoa hồng Tour');

        // Set default font to Times New Roman
        $spreadsheet->getDefaultStyle()->getFont()->setName('Times New Roman')->setSize(11);
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        // Header info
        $sheet->setCellValue('A1', 'CÔNG TY CỔ PHẦN DU LỊCH KBTECH TRAVEL');
        $sheet->setCellValue('A2', 'Số 11, đường Huỳnh Thúc Kháng, Phường Trường Vinh, tỉnh Nghệ An');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A2')->getFont()->setSize(11);

        // Title
        $titleDate = '';
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            if ($startDate->format('Y-m') === $endDate->format('Y-m')) {
                $titleDate = "THÁNG " . $startDate->format('n/Y');
            } else {
                $titleDate = "TỪ THÁNG " . $startDate->format('n/Y') . " ĐẾN THÁNG " . $endDate->format('n/Y');
            }
        } elseif ($request->filled('start_date')) {
            $titleDate = "TỪ THÁNG " . Carbon::parse($request->start_date)->format('n/Y');
        } else {
            $titleDate = "THÁNG " . now()->format('n/Y');
        }
        
        $sheet->mergeCells('A4:G4');
        $sheet->setCellValue('A4', "BẢNG THANH TOÁN HOA HỒNG TƯ VẤN TOUR $titleDate");
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(4)->setRowHeight(35);

        // Headers setup
        $sheet->setCellValue('A6', 'TT');
        $sheet->setCellValue('B6', 'Cán bộ tư vấn');
        $sheet->setCellValue('C6', 'Số lượng Tour');
        $sheet->setCellValue('D6', 'Tổng doanh thu');
        $sheet->setCellValue('E6', 'Tổng điểm tích lũy');
        $sheet->setCellValue('F6', 'Tổng tiền hoa hồng');
        $sheet->setCellValue('G6', 'Ghi chú');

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

        $sheet->getStyle('A6:G6')->applyFromArray($headerStyle);
        $sheet->getRowDimension(6)->setRowHeight(25);

        // Data output
        $row = 7;
        foreach ($consultantData as $index => $data) {
            $sheet->setCellValue("A$row", $index + 1);
            $sheet->setCellValue("B$row", $data['consultant_name']);
            $sheet->setCellValue("C$row", $data['tour_count']);
            $sheet->setCellValue("D$row", $data['total_revenue']);
            $sheet->setCellValue("E$row", $data['total_points']);
            $sheet->setCellValue("F$row", $data['total_commission']);
            $sheet->setCellValue("G$row", '');
            $row++;
        }

        $endRow = $row - 1;

        // Total Row
        $sheet->mergeCells("A$row:B$row");
        $sheet->setCellValue("A$row", 'TỔNG CỘNG');
        
        if ($endRow < 7) {
            $sheet->setCellValue("C$row", 0);
            $sheet->setCellValue("D$row", 0);
            $sheet->setCellValue("E$row", 0);
            $sheet->setCellValue("F$row", 0);
        } else {
            $sheet->setCellValue("C$row", "=SUM(C7:C$endRow)");
            $sheet->setCellValue("D$row", "=SUM(D7:D$endRow)");
            $sheet->setCellValue("E$row", "=SUM(E7:E$endRow)");
            $sheet->setCellValue("F$row", "=SUM(F7:F$endRow)");
        }
        $sheet->setCellValue("G$row", '');

        // Formatting cells
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];

        $sheet->getStyle("A7:G$row")->applyFromArray($dataStyle);

        // Center alignments
        $centerCols = ['A', 'C', 'E'];
        foreach ($centerCols as $col) {
            $sheet->getStyle("{$col}7:{$col}$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

        // Format points (Column E) as integer
        $sheet->getStyle("E7:E$row")->getNumberFormat()->setFormatCode('#,##0');

        // Right alignments
        $moneyCols = ['D', 'F'];
        foreach ($moneyCols as $col) {
            $sheet->getStyle("{$col}7:{$col}$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("{$col}7:{$col}$row")->getNumberFormat()->setFormatCode('#,##0');
        }

        // Bold for total row
        $sheet->getStyle("A$row:G$row")->getFont()->setBold(true);
        $sheet->getStyle("A$row")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Center vertical alignment and set row heights for all data rows
        $sheet->getStyle("A7:G$row")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        for ($i = 7; $i <= $row; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(20);
        }

        // Signatures setup
        $sigDateRow = $row + 2;
        $sigTitleRow = $sigDateRow + 1;
        
        $sheet->mergeCells("F$sigDateRow:G$sigDateRow");
        $sheet->setCellValue("F$sigDateRow", "Nghệ An, ngày " . date('j') . " tháng " . date('m') . " năm " . date('Y'));
        $sheet->getStyle("F$sigDateRow")->getFont()->setItalic(true)->setSize(11);
        $sheet->getStyle("F$sigDateRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Titles
        $sheet->mergeCells("A$sigTitleRow:B$sigTitleRow");
        $sheet->setCellValue("A$sigTitleRow", 'Giám đốc');
        
        $sheet->mergeCells("C$sigTitleRow:E$sigTitleRow");
        $sheet->setCellValue("C$sigTitleRow", 'TP. KBTECH Travel');
        
        $sheet->mergeCells("F$sigTitleRow:G$sigTitleRow");
        $sheet->setCellValue("F$sigTitleRow", 'Người lập');

        $sheet->getStyle("A$sigTitleRow:G$sigTitleRow")->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle("A$sigTitleRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("C$sigTitleRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("F$sigTitleRow")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Set explicit column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(15);

        // Output file download
        $filename = "Hoa_Hong_Tu_Van_Tour_" . date('Ymd_His') . ".xlsx";
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}

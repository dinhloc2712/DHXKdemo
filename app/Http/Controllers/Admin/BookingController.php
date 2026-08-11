<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function generateTransactionCode(string $type): string
    {
        $prefix = $type === 'income' ? 'PT' : 'PC';
        $datePart = now()->format('Ymd');

        $lastCode = Transaction::query()
            ->where('type', $type)
            ->where('code', 'like', $prefix . '-' . $datePart . '-%')
            ->orderByDesc('id')
            ->value('code');

        $nextIndex = $lastCode ? ((int) substr((string) $lastCode, -4)) + 1 : 1;

        return $prefix . '-' . $datePart . '-' . str_pad((string) $nextIndex, 4, '0', STR_PAD_LEFT);
    }

    private function createBookingTransactionIfMissing(Booking $booking, string $type, string $status = 'approved'): void
    {
        $referenceType = $type === 'income' ? 'booking_customer_paid' : 'booking_airline_paid';

        $isIncome = $type === 'income';

        // Nếu là phiếu thu tiền khách mà chưa ở trạng thái 'paid' hoặc 'pending_approval' thì chưa tạo phiếu thu
        if ($isIncome && !in_array($booking->customer_payment_status, ['paid', 'pending_approval'])) {
            return;
        }

        // Xóa phiếu thu pending cũ (nếu có) để tạo phiếu thu mới theo thông tin đã chỉnh sửa
        Transaction::query()
            ->where('reference_type', $referenceType)
            ->where('reference_id', (string) $booking->id)
            ->where('status', 'pending')
            ->delete();

        $existsApproved = Transaction::query()
            ->where('reference_type', $referenceType)
            ->where('reference_id', (string) $booking->id)
            ->where('status', 'approved')
            ->exists();

        if ($existsApproved) {
            return;
        }

        $servicesTotal = $booking->getServicesTotalAmount();
        $amount = $isIncome 
            ? ((float) ($booking->selling_price ?? 0) + $servicesTotal)
            : (float) ($booking->net_price ?? 0);

        if ($amount <= 0) {
            return;
        }

        $airlineName = $booking->airline_name ?? (string) $booking->airline_code;

        $desc = $isIncome
            ? ($servicesTotal > 0
                ? 'Thu tiền vé (' . number_format($booking->selling_price) . 'đ) và dịch vụ đi kèm (' . number_format($servicesTotal) . 'đ) - Booking ' . $booking->pnr_code
                : 'Thu tiền vé booking ' . $booking->pnr_code)
            : 'Chi trả hãng vé booking ' . $booking->pnr_code;

        Transaction::create([
            'code' => $this->generateTransactionCode($type),
            'customer_name' => $isIncome ? (string) $booking->primary_customer_name : $airlineName,
            'type' => $type,
            'amount' => $amount,
            'currency' => 'VND',
            'payment_method' => 'transfer',
            'status' => $status,
            'description' => $desc,
            'reference_id' => (string) $booking->id,
            'reference_type' => $referenceType,
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);

        // Đánh dấu dịch vụ là đã tính tiền CHỈ KHI phiếu thu ở trạng thái đã duyệt (approved)
        if ($isIncome && $servicesTotal > 0 && $status === 'approved') {
            $services = $booking->services ?: [];
            foreach ($services as &$svc) {
                $svc['is_paid'] = true;
            }
            $booking->update(['services' => $services]);
        }
    }

    private function deleteBookingTransactionIfExists(Booking $booking, string $type): void
    {
        $referenceType = $type === 'income' ? 'booking_customer_paid' : 'booking_airline_paid';

        Transaction::query()
            ->where('reference_type', $referenceType)
            ->where('reference_id', (string) $booking->id)
            ->delete();
    }

    private function createBookingRefundTransactions(Booking $booking): void
    {
        $amount = (float) ($booking->refund_amount ?? 0);
        if ($amount <= 0) {
            return;
        }

        // Xóa phiếu chi cũ chưa được duyệt (pending/rejected) để có thể tạo phiếu chi mới khi người dùng nhập lại tiền hoàn
        Transaction::query()
            ->where('reference_type', 'booking_refund_customer_expense')
            ->where('reference_id', (string) $booking->id)
            ->where('status', '!=', 'approved')
            ->delete();

        $existsApprovedExpense = Transaction::query()
            ->where('reference_type', 'booking_refund_customer_expense')
            ->where('reference_id', (string) $booking->id)
            ->where('status', 'approved')
            ->exists();

        if (!$existsApprovedExpense) {
            Transaction::create([
                'code' => $this->generateTransactionCode('expense'),
                'customer_name' => (string) $booking->primary_customer_name,
                'type' => 'expense',
                'amount' => $amount,
                'currency' => 'VND',
                'payment_method' => 'transfer',
                'status' => 'pending',
                'description' => 'Chi trả tiền hoàn vé cho khách hàng - Booking ' . $booking->pnr_code,
                'reference_id' => (string) $booking->id,
                'reference_type' => 'booking_refund_customer_expense',
                'user_id' => auth()->id(),
                'transaction_date' => now(),
            ]);
        }
    }

    private function createTicketChangeTransaction(Booking $booking, float $changeFee, float $fundFee): void
    {
        Transaction::query()
            ->where('reference_type', 'booking_change_customer_income')
            ->where('reference_id', (string) $booking->id)
            ->where('status', 'pending')
            ->delete();

        Transaction::create([
            'code' => $this->generateTransactionCode('income'),
            'customer_name' => (string) $booking->primary_customer_name,
            'type' => 'income',
            'amount' => $changeFee,
            'currency' => 'VND',
            'payment_method' => 'transfer',
            'status' => 'pending',
            'description' => 'Thu phí đổi vé - Booking ' . $booking->pnr_code,
            'reference_id' => (string) $booking->id,
            'reference_type' => 'booking_change_customer_income',
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);
    }

    private function handleBookingSupplementTransactions(Booking $booking, float $newServicesAmount, array $newServiceNames, float $diffChange, float $diffFund): void
    {
        // Luôn dọn phiếu thu bổ sung/dịch vụ chờ duyệt (pending) hoặc bị từ chối (rejected) cũ của booking này (nếu có sửa/xóa thì xóa phiếu cũ)
        Transaction::query()
            ->whereIn('reference_type', ['booking_service_income', 'booking_supplement_income'])
            ->where('reference_id', (string) $booking->id)
            ->whereIn('status', ['pending', 'rejected'])
            ->delete();

        if (!in_array($booking->customer_payment_status, ['paid', 'pending_approval'])) {
            return;
        }

        if ($newServicesAmount > 0 && $diffChange > 0) {
            // Tạo 1 phiếu thu mới cho cả Dịch vụ mới + Phí đổi vé
            $desc = 'Thu bổ sung dịch vụ mua thêm (' . implode(', ', $newServiceNames) . ') & Phí đổi vé (' . number_format($diffChange) . 'đ) - Booking ' . $booking->pnr_code;
            Transaction::create([
                'code'             => $this->generateTransactionCode('income'),
                'customer_name'    => (string) $booking->primary_customer_name,
                'type'             => 'income',
                'amount'           => $newServicesAmount + $diffChange,
                'currency'         => 'VND',
                'payment_method'   => 'transfer',
                'status'           => 'pending',
                'description'      => $desc,
                'reference_id'     => (string) $booking->id,
                'reference_type'   => 'booking_supplement_income',
                'user_id'          => auth()->id(),
                'transaction_date' => now(),
            ]);
        } elseif ($newServicesAmount > 0) {
            // Tạo phiếu thu mới riêng cho dịch vụ mua thêm bổ sung
            $desc = 'Thu tiền dịch vụ mua thêm bổ sung (' . implode(', ', $newServiceNames) . ') - Booking ' . $booking->pnr_code;
            Transaction::create([
                'code'             => $this->generateTransactionCode('income'),
                'customer_name'    => (string) $booking->primary_customer_name,
                'type'             => 'income',
                'amount'           => $newServicesAmount,
                'currency'         => 'VND',
                'payment_method'   => 'transfer',
                'status'           => 'pending',
                'description'      => $desc,
                'reference_id'     => (string) $booking->id,
                'reference_type'   => 'booking_service_income',
                'user_id'          => auth()->id(),
                'transaction_date' => now(),
            ]);
        } elseif ($diffChange > 0 || $diffFund > 0) {
            $this->createTicketChangeTransaction($booking, $diffChange, $diffFund);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_travel');
        $tab = $request->get('tab', 'ticketing');
        $search = $request->get('search');

        $bookingsQuery = Booking::with('customerTransaction');
        if ($search && $tab === 'ticketing') {
            $bookingsQuery->where(function ($q) use ($search) {
                $searchLower = mb_strtolower($search, 'UTF-8');
                $q->where('pnr_code', 'LIKE', "%{$search}%")
                  ->orWhereRaw("JSON_SEARCH(LOWER(customer_name), 'one', ?, NULL, '$[*].name') IS NOT NULL", ["%{$searchLower}%"])
                  ->orWhereRaw("LOWER(CONVERT(customer_name USING utf8mb4)) LIKE ?", ["%{$searchLower}%"]);
            });
        }

        if ($request->filled('airline_code') && $tab === 'ticketing') {
            $bookingsQuery->where('airline_code', $request->airline_code);
        }
        if ($request->filled('min_net_price') && $tab === 'ticketing') {
            $bookingsQuery->where('net_price', '>=', $request->min_net_price);
        }
        if ($request->filled('max_net_price') && $tab === 'ticketing') {
            $bookingsQuery->where('net_price', '<=', $request->max_net_price);
        }
        if ($request->filled('min_selling_price') && $tab === 'ticketing') {
            $bookingsQuery->where('selling_price', '>=', $request->min_selling_price);
        }
        if ($request->filled('max_selling_price') && $tab === 'ticketing') {
            $bookingsQuery->where('selling_price', '<=', $request->max_selling_price);
        }
        if ($request->filled('flight_date_start') && $tab === 'ticketing') {
            $bookingsQuery->whereDate('flight_date', '>=', $request->flight_date_start);
        }
        if ($request->filled('flight_date_end') && $tab === 'ticketing') {
            $bookingsQuery->whereDate('flight_date', '<=', $request->flight_date_end);
        }
        if ($request->filled('sale_date_start') && $tab === 'ticketing') {
            $bookingsQuery->whereHas('customerTransaction', function ($q) use ($request) {
                $q->whereDate('transaction_date', '>=', $request->sale_date_start);
            });
        }
        if ($request->filled('sale_date_end') && $tab === 'ticketing') {
            $bookingsQuery->whereHas('customerTransaction', function ($q) use ($request) {
                $q->whereDate('transaction_date', '<=', $request->sale_date_end);
            });
        }
        if ($request->filled('customer_payment_status') && $tab === 'ticketing') {
            $bookingsQuery->where('customer_payment_status', $request->customer_payment_status);
        }
        if ($request->filled('airline_payment_status') && $tab === 'ticketing') {
            $bookingsQuery->where('airline_payment_status', $request->airline_payment_status);
        }
        if ($request->filled('status') && $tab === 'ticketing') {
            $bookingsQuery->where('status', $request->status);
        }
        if ($request->filled('year_filter')) {
            $year = $request->year_filter;
            $bookingsQuery->whereYear('created_at', $year);
        }

        if ($request->filled('sort_by') && $tab === 'ticketing') {
            $allowedSorts = ['flight_date', 'customer_name', 'selling_price', 'seller_id', 'trip_type', 'ticket_type'];
            if (in_array($request->sort_by, $allowedSorts)) {
                $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
                $bookingsQuery->orderBy($request->sort_by, $sortDir);
            } else {
                $bookingsQuery->latest();
            }
        } else {
            $bookingsQuery->latest();
        }

        $bookings = $bookingsQuery->paginate(10, ['*'], 'ticketing_page');
        foreach ($bookings as $b) {
            $b->normalizeServicesPaidStatus();
        }

        $toursQuery = \App\Models\Tour::with(['itineraries', 'tourCustomers', 'serviceCosts', 'managementCosts', 'materialCosts.warehouseRecord.warehouse', 'inCharge', 'consultant', 'transactions'])
            ->whereIn('status', [
                \App\Models\Tour::STATUS_DEPOSITED,
                \App\Models\Tour::STATUS_PARTIALLY_DEPOSITED,
                \App\Models\Tour::STATUS_PAID,
                \App\Models\Tour::STATUS_PARTIALLY_PAID,
                \App\Models\Tour::STATUS_LOCKED,
                \App\Models\Tour::STATUS_END,
                \App\Models\Tour::STATUS_CANCELED
            ]);
        if ($search && $tab === 'tours') {
            $toursQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('tour_code', 'like', "%{$search}%");
            });
        }
        $tours = $toursQuery->orderByRaw("CASE 
                WHEN status = '" . \App\Models\Tour::STATUS_DEPOSITED . "' OR status = '" . \App\Models\Tour::STATUS_PARTIALLY_DEPOSITED . "' THEN 0 
                WHEN status = '" . \App\Models\Tour::STATUS_PAID . "' OR status = '" . \App\Models\Tour::STATUS_PARTIALLY_PAID . "' THEN 1 
                WHEN status = '" . \App\Models\Tour::STATUS_LOCKED . "' THEN 2 
                ELSE 3 END")
            ->latest()
            ->paginate(9, ['*'], 'tours_page');
        
        $ticketFunds = \App\Models\TicketFund::all();
        
        $users = User::all();

        $warehouses = \App\Models\Warehouse::all();
        $warehouseDetails = $warehouses->map(function($w) {
            $sizes = $this->getWarehouseSizes($w);
            $lastRecord = $w->records()->orderBy('date', 'desc')->orderBy('id', 'desc')->first();
            $stock = $lastRecord ? $lastRecord->stock_data : [];
            
            foreach ($sizes as &$s) {
                $s['stock'] = $stock[$s['key']] ?? 0;
            }
            
            return [
                'id' => $w->id,
                'name' => $w->name,
                'item_name' => $w->item_name,
                'items' => $sizes
            ];
        });

        return view('admin.travel-ticket.index', compact('bookings', 'tours', 'tab', 'ticketFunds', 'users', 'warehouseDetails'));
    }

    /**
     * Export filtered bookings to XLSX.
     */
    public function export(Request $request)
    {
        $search = $request->get('search');
        $query = Booking::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $searchLower = mb_strtolower($search, 'UTF-8');
                $q->whereRaw('CONVERT(pnr_code USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE ?', ["%{$search}%"])
                  ->orWhereRaw("JSON_SEARCH(LOWER(customer_name), 'one', ?, NULL, '$[*].name') IS NOT NULL", ["%{$searchLower}%"])
                  ->orWhereRaw("LOWER(CONVERT(customer_name USING utf8mb4)) LIKE ?", ["%{$searchLower}%"]);
            });
        }
        if ($request->filled('airline_code')) {
            $query->where('airline_code', $request->airline_code);
        }
        if ($request->filled('min_net_price')) {
            $query->where('net_price', '>=', $request->min_net_price);
        }
        if ($request->filled('max_net_price')) {
            $query->where('net_price', '<=', $request->max_net_price);
        }
        if ($request->filled('min_selling_price')) {
            $query->where('selling_price', '>=', $request->min_selling_price);
        }
        if ($request->filled('max_selling_price')) {
            $query->where('selling_price', '<=', $request->max_selling_price);
        }
        if ($request->filled('flight_date_start')) {
            $query->whereDate('flight_date', '>=', $request->flight_date_start);
        }
        if ($request->filled('flight_date_end')) {
            $query->whereDate('flight_date', '<=', $request->flight_date_end);
        }
        if ($request->filled('sale_date_start')) {
            $query->whereHas('customerTransaction', function ($q) use ($request) {
                $q->whereDate('transaction_date', '>=', $request->sale_date_start);
            });
        }
        if ($request->filled('sale_date_end')) {
            $query->whereHas('customerTransaction', function ($q) use ($request) {
                $q->whereDate('transaction_date', '<=', $request->sale_date_end);
            });
        }
        if ($request->filled('customer_payment_status')) {
            $query->where('customer_payment_status', $request->customer_payment_status);
        }
        if ($request->filled('airline_payment_status')) {
            $query->where('airline_payment_status', $request->airline_payment_status);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('year_filter')) {
            $year = $request->year_filter;
            $query->whereYear('created_at', $year);
        }
        if ($request->filled('sort_by')) {
            $allowedSorts = ['flight_date', 'customer_name', 'selling_price', 'seller_id', 'trip_type', 'ticket_type'];
            if (in_array($request->sort_by, $allowedSorts)) {
                $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
                $query->orderBy($request->sort_by, $sortDir);
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $bookings = $query->get();
        $year = $request->get('year_filter', date('Y'));
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);


        for ($m = 1; $m <= 12; $m++) {

            $bookings = Booking::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->orderBy('created_at', 'asc')
                ->get();

            if ($bookings->isEmpty()) {
                continue;
            }

            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle("Tháng $m");

            // Draw sheet
            $sheet->setCellValue('A2', 'CÔNG TY CỔ PHẦN HỢP TÁC QUỐC TẾ KBTECH');
            $sheet->setCellValue('A3', 'Số 11 Huỳnh Thúc Kháng, Phường Trường Vinh, Nghệ An');
            $sheet->setCellValue('E2', 'Cộng Hoà Xã Hội Chủ Nghĩa Việt Nam');
            $sheet->setCellValue('E3', 'Độc Lập - Tự Do - Hạnh Phúc');

            // title
            $sheet->mergeCells('A5:J5');
            $sheet->setCellValue('A5', "BẢNG TỔNG HỢP VÉ PHÒNG VÉ KBTECH - THÁNG $m/$year");
            $sheet->getStyle('A5')->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Header bảng (Dòng 7)
            $headers = ['A7' => 'STT', 'B7' => 'TÊN KHÁCH', 'C7' => 'HÀNH TRÌNH', 'D7' => 'NGƯỜI BÁN', 'E7' => 'CHIỀU BAY', 'F7' => 'CHẶNG BAY', 'G7' => 'GIÁ NET', 'H7' => 'GIÁ BÁN', 'I7' => 'LÃI', 'J7' => 'GHI CHÚ'];
            foreach ($headers as $cell => $val) {
                $sheet->setCellValue($cell, $val);
            }
            $sheet->getStyle('A7:J7')->getFont()->setBold(true);
            $sheet->getStyle('A7:J7')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            // Đổ dữ liệu (Dòng 8 trở đi)
            $row = 8;
            if ($bookings->isEmpty()) {
                $sheet->setCellValue("A$row", "Không có dữ liệu trong tháng này");
                $sheet->mergeCells("A$row:J$row");
            } else {
                foreach ($bookings as $i => $b) {
                    $sheet->setCellValue("A{$row}", $i + 1);
                    $sheet->setCellValue("B{$row}", $b->formatted_customer_name);
                    $sheet->setCellValue("C{$row}", $b->itinerary);
                    $sheet->setCellValue("D{$row}", $b->seller->name ?? 'N/A');
                    $sheet->setCellValue("E{$row}", $b->trip_type == 2 ? 'Khứ hồi' : '1 chiều');
                    $sheet->setCellValue("F{$row}", $b->ticket_type == 'domestic' ? 'Nội địa' : 'Quốc tế');
                    $sheet->setCellValue("G{$row}", $b->net_price);
                    $sheet->setCellValue("H{$row}", $b->selling_price);
                    $sheet->setCellValue("I{$row}", $b->selling_price - $b->net_price);
                    $sheet->setCellValue("J{$row}", $b->note);

                    $sheet->getStyle("A{$row}:J{$row}")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row++;
                }
            }

            // Auto-size & Format tiền
            foreach (range('A', 'J') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            if ($row > 8) {
                $sheet->getStyle("G8:I" . ($row - 1))->getNumberFormat()->setFormatCode('#,##0');
            }
        }

        // 3. Xuất file
        $filename = "Tong_Hop_Ve_Nam_$year.xlsx";
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $airlines = Booking::airlineNames(); // Lấy map tên hãng từ Model
        return view('bookings.create', compact('airlines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pnr_code'      => 'nullable|string|max:20',
            'airline_code'  => 'required|in:' . implode(',', array_keys(Booking::airlineNames())),
            'quantity'      => 'required|integer|min:1',
            'customers'     => 'required|array|min:1',
            'customers.0.name' => 'required|string|max:255',
            'customers.*.name' => 'nullable|string|max:255',
            'customers.*.cccd' => 'nullable|string|max:50',
            'itinerary'     => 'required|string',
            'flight_date'   => 'required|date',
            'net_price'     => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'seller_id'     => 'nullable|exists:users,id',
            'trip_type'     => 'nullable|string|max:50',
            'note'          => 'nullable|string',
            'ticket_type'   => 'nullable|in:domestic,international',
            'ticket_fund_id' => 'nullable|exists:ticket_funds,id',
            'services'            => 'nullable|array',
            'services.*.name'     => 'nullable|string|max:255',
            'services.*.quantity' => 'nullable|integer|min:1',
            'services.*.price'    => 'nullable|numeric|min:0',
            'services.*.is_paid'  => 'nullable',
        ]);

        // Filter out customers that have empty names
        $customers = array_filter($validated['customers'], function($c) {
            return !empty(trim($c['name'] ?? ''));
        });
        $validated['customer_name'] = array_values($customers);
        unset($validated['customers']);

        // Process services array
        $services = [];
        if (!empty($validated['services']) && is_array($validated['services'])) {
            foreach ($validated['services'] as $svc) {
                $name = trim($svc['name'] ?? '');
                $qty = max(1, (int) ($svc['quantity'] ?? 1));
                $price = (float) ($svc['price'] ?? 0);
                $isPaid = !empty($svc['is_paid']);

                if ($name !== '' && $price > 0) {
                    $itemTotal = $qty * $price;
                    $services[] = [
                        'name'     => $name,
                        'quantity' => $qty,
                        'price'    => $price,
                        'total'    => $itemTotal,
                        'is_paid'  => $isPaid,
                    ];
                }
            }
        }
        $validated['services'] = $services;

        $booking = Booking::create($validated);

        return redirect()->route('admin.travel-ticket.index')->with('success', 'Thêm vé mới thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $airlines = Booking::airlineNames();
        return view('bookings.edit', compact('booking', 'airlines'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pnr_code'      => 'nullable|string|max:20',
            'airline_code'  => 'required|in:' . implode(',', array_keys(Booking::airlineNames())),
            'quantity'      => 'required|integer|min:1',
            'customers'     => 'required|array|min:1',
            'customers.0.name' => 'required|string|max:255',
            'customers.*.name' => 'nullable|string|max:255',
            'customers.*.cccd' => 'nullable|string|max:50',
            'itinerary'     => 'required|string',
            'flight_date'   => 'required|date',
            'net_price'     => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'seller_id'     => 'nullable|exists:users,id',
            'trip_type'     => 'nullable|string|max:50',
            'note'          => 'nullable|string',
            'ticket_type'   => 'nullable|in:domestic,international',
            'ticket_fund_id' => 'nullable|exists:ticket_funds,id',
            'change_fee'    => 'nullable|numeric|min:0',
            'fund_fee'      => 'nullable|numeric|min:0',
            'services'            => 'nullable|array',
            'services.*.name'     => 'nullable|string|max:255',
            'services.*.quantity' => 'nullable|integer|min:1',
            'services.*.price'    => 'nullable|numeric|min:0',
            'services.*.is_paid'  => 'nullable',
        ]);
        $booking = Booking::findOrFail($id);

        $oldChangeFee = (float) ($booking->change_fee ?? 0);
        $newChangeFee = isset($validated['change_fee']) ? (float) $validated['change_fee'] : 0;

        $oldFundFee = (float) ($booking->fund_fee ?? 0);
        $newFundFee = isset($validated['fund_fee']) ? (float) $validated['fund_fee'] : 0;

        // Filter out customers that have empty names
        $customers = array_filter($validated['customers'], function($c) {
            return !empty(trim($c['name'] ?? ''));
        });
        $validated['customer_name'] = array_values($customers);
        unset($validated['customers']);

        // Process services array
        $services = [];
        $newServicesAmount = 0;
        $newServiceNames = [];

        if (!empty($validated['services']) && is_array($validated['services'])) {
            foreach ($validated['services'] as $svc) {
                $name = trim($svc['name'] ?? '');
                $qty = max(1, (int) ($svc['quantity'] ?? 1));
                $price = (float) ($svc['price'] ?? 0);
                $isPaid = !empty($svc['is_paid']);

                if ($name !== '' && $price > 0) {
                    $itemTotal = $qty * $price;
                    $services[] = [
                        'name'     => $name,
                        'quantity' => $qty,
                        'price'    => $price,
                        'total'    => $itemTotal,
                        'is_paid'  => $isPaid,
                    ];

                    if (!$isPaid) {
                        $newServicesAmount += $itemTotal;
                        $newServiceNames[] = $name . ' (x' . $qty . ': ' . number_format($itemTotal) . 'đ)';
                    }
                }
            }
        }
        $validated['services'] = $services;

        $booking->update($validated);

        if ($booking->customer_payment_status === 'pending_approval') {
            $this->createBookingTransactionIfMissing($booking, 'income', 'pending');
        }

        $diffChange = $newChangeFee > $oldChangeFee ? $newChangeFee - $oldChangeFee : 0;
        $diffFund = $newFundFee > $oldFundFee ? $newFundFee - $oldFundFee : 0;

        $this->handleBookingSupplementTransactions($booking, $newServicesAmount, $newServiceNames, $diffChange, $diffFund);

        return redirect()->route('admin.travel-ticket.index')->with('success', 'Cập nhật vé thành công!');
    }

    /**
     * Update partial status for the specified resource.
     */
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'customer_payment_status' => 'sometimes|in:paid,unpaid,refunded',
            'refund_amount'           => [
                'sometimes',
                'nullable',
                'numeric',
                'min:1',
                function ($attribute, $value, $fail) use ($booking) {
                    if ($value > $booking->net_price) {
                        $fail('Số tiền hoàn không được lớn hơn giá net của vé (' . number_format($booking->net_price) . 'đ).');
                    }
                }
            ],
            'airline_payment_status'  => 'sometimes|in:paid,debt',
            'status'                  => 'sometimes|in:booked,issued,cancelled',
            'ticket_fund_id'          => 'sometimes|nullable|exists:ticket_funds,id',
            'pnr_code'                => 'sometimes|string|max:20',
            'fund_status'             => 'sometimes|in:chua_xuat,da_xuat',
        ]);

        DB::transaction(function () use ($request, $id, $validated) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($id);

            $previousCustomerPaymentStatus = (string) $booking->customer_payment_status;
            $previousAirlinePaymentStatus = (string) $booking->airline_payment_status;
            $previousTicketFundId = $booking->ticket_fund_id;

            if (
                array_key_exists('customer_payment_status', $validated)
                && $validated['customer_payment_status'] === 'refunded'
            ) {
                // Hoàn tiền -> tạo phiếu thu quỹ và chi khách hàng chờ duyệt
                $validated['customer_payment_status'] = 'pending_refund';
                if ($request->filled('refund_amount')) {
                    $validated['refund_amount'] = (float) $request->refund_amount;
                }
                $booking->update($validated);
                $this->createBookingRefundTransactions($booking);
            } elseif (
                array_key_exists('customer_payment_status', $validated)
                && $previousCustomerPaymentStatus !== 'paid'
                && $validated['customer_payment_status'] === 'paid'
            ) {
                // Đã thu -> tạo phiếu thu chờ duyệt
                $validated['customer_payment_status'] = 'pending_approval';
                $booking->update($validated);
                $this->createBookingTransactionIfMissing($booking, 'income', 'pending');
            } else {
                $booking->update($validated);
            }

            if (
                array_key_exists('customer_payment_status', $validated)
                && in_array($previousCustomerPaymentStatus, ['pending_refund', 'refunded'])
                && !in_array($validated['customer_payment_status'], ['pending_refund', 'refunded'])
            ) {
                Transaction::query()
                    ->whereIn('reference_type', ['booking_refund_fund_income', 'booking_refund_customer_expense'])
                    ->where('reference_id', (string) $booking->id)
                    ->delete();
                $booking->update(['refund_amount' => 0]);
            }

            if (array_key_exists('customer_payment_status', $validated) && $validated['customer_payment_status'] === 'unpaid') {
                Transaction::query()
                    ->whereIn('reference_type', ['booking_customer_paid', 'booking_service_income', 'booking_supplement_income'])
                    ->where('reference_id', (string) $booking->id)
                    ->where('status', 'pending')
                    ->delete();
            }

            if (array_key_exists('ticket_fund_id', $validated) && !empty($validated['ticket_fund_id'])) {
                // Chỉ trừ quỹ nếu vé chưa xuất quỹ (tránh trừ 2 lần)
                if ($booking->fund_status !== 'da_xuat') {
                    $fund = \App\Models\TicketFund::find($validated['ticket_fund_id']);
                    if ($fund) {
                        $totalNetPrice = (float) ($booking->net_price ?? 0);
                        $fund->exported_amount += $totalNetPrice;
                        $fund->balance -= $totalNetPrice;
                        $fund->save();
                    }
                    $booking->fund_status = 'da_xuat';
                    $booking->save();
                }
            }

            if (
                array_key_exists('customer_payment_status', $validated)
                && $previousCustomerPaymentStatus === 'paid'
                && $validated['customer_payment_status'] !== 'paid'
            ) {
                $this->deleteBookingTransactionIfExists($booking, 'income');
            }

            if (
                array_key_exists('customer_payment_status', $validated)
                && $previousCustomerPaymentStatus === 'pending_approval'
                && $validated['customer_payment_status'] !== 'pending_approval'
                && $validated['customer_payment_status'] !== 'paid'
            ) {
                $this->deleteBookingTransactionIfExists($booking, 'income');
            }

            if (
                array_key_exists('airline_payment_status', $validated)
                && $previousAirlinePaymentStatus !== 'paid'
                && $validated['airline_payment_status'] === 'paid'
            ) {
                $this->createBookingTransactionIfMissing($booking, 'expense');
            }

            if (
                array_key_exists('airline_payment_status', $validated)
                && $previousAirlinePaymentStatus === 'paid'
                && $validated['airline_payment_status'] !== 'paid'
            ) {
                $this->deleteBookingTransactionIfExists($booking, 'expense');
            }
        });

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id) // Nhận $id trực tiếp
    {
        try {
            $booking = \App\Models\Booking::findOrFail($id);

            $pnr = $booking->pnr_code;
            $booking->delete();

            return redirect()
                ->route('admin.travel-ticket.index')
                ->with('success', "Đã xóa thành công vé có mã PNR: $pnr");
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.travel-ticket.index')
                ->with('error', 'Không tìm thấy dữ liệu hoặc có lỗi xảy ra!');
        }
    }

    /**
     * Handle bulk import from JSON (Excel Mapper)
     */
    public function importJson(Request $request)
    {
        try {
            $bookings = $request->input('bookings', []);

            if (empty($bookings)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không có dữ liệu hợp lệ để import.'
                ]);
            }

            $validAirlines = array_keys(Booking::airlineNames());
            $rows = [];
            $errors = [];

            foreach ($bookings as $index => $data) {
                // Kiểm tra và dự phòng cho các trường bắt buộc
                $airlineCode = isset($data['airline_code']) && in_array($data['airline_code'], $validAirlines)
                    ? $data['airline_code']
                    : 'VN';

                $flightDate = now()->toDateString();
                if (!empty($data['flight_date'])) {
                    try {
                        $flightDate = Carbon::parse((string) $data['flight_date'])->toDateString();
                    } catch (\Throwable $e) {
                        $errors[] = 'Dòng ' . ($index + 1) . ': ngày bay không hợp lệ.';
                    }
                }

                // Chuẩn hóa pnr (xóa khoảng trắng), báo qua nếu trống
                $pnr = isset($data['pnr_code']) ? trim($data['pnr_code']) : '';
                if ($pnr === '') {
                    $errors[] = 'Dòng ' . ($index + 1) . ': thiếu mã PNR.';
                    continue;
                }

                $customerName = trim((string) ($data['customer_name'] ?? ''));
                if ($customerName === '') {
                    $errors[] = 'Dòng ' . ($index + 1) . ': thiếu tên khách hàng.';
                    continue;
                }

                $itinerary = trim((string) ($data['itinerary'] ?? ''));
                if ($itinerary === '') {
                    $errors[] = 'Dòng ' . ($index + 1) . ': thiếu hành trình.';
                    continue;
                }

                $netPrice = isset($data['net_price']) ? (float) $data['net_price'] : 0;
                $sellingPrice = isset($data['selling_price']) ? (float) $data['selling_price'] : 0;

                if ($netPrice < 0 || $sellingPrice < 0) {
                    $errors[] = 'Dòng ' . ($index + 1) . ': giá tiền không hợp lệ.';
                    continue;
                }

                $rows[] = [
                    'pnr_code'      => $pnr,
                    'airline_code'  => $airlineCode,
                    'customer_name' => json_encode([['name' => $customerName, 'cccd' => '']]),
                    'quantity'      => 1,
                    'itinerary'     => $itinerary,
                    'flight_date'   => $flightDate,
                    'net_price'     => $netPrice,
                    'selling_price' => $sellingPrice,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
            }

            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import thất bại do dữ liệu không hợp lệ.',
                    'errors' => array_slice($errors, 0, 30),
                ], 422);
            }

            if (!empty($rows)) {
                DB::transaction(function () use ($rows) {
                    Booking::query()->insert($rows);
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Đã import thành công ' . count($rows) . ' vé.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => "Không có dữ liệu hợp lệ nào được lưu."
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ], 500);
        }
    }

    public function tourSale(Request $request)
    {
        $this->authorize('view_travel');
        $search = $request->get('search');

        $toursQuery = \App\Models\Tour::with(['itineraries', 'tourCustomers', 'inCharge', 'consultant', 'transactions']);
        if ($search) {
            $toursQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('tour_code', 'like', "%{$search}%");
            });
        }
        $tours = $toursQuery->latest()->paginate(9);
        
        $users = User::all();


        return view('admin.travel-ticket.tour-sale', compact('tours', 'users'));
    }

    private function getWarehouseSizes(\App\Models\Warehouse $warehouse)
    {
        $allSizes = [];
        $sizesConfig = $warehouse->sizes_config ?? [];
        if (!is_array($sizesConfig)) {
            return $allSizes;
        }

        foreach ($sizesConfig as $groupKey => $group) {
            if (is_array($group)) {
                $groupName = $group['name'] ?? (string) $groupKey;
                $sizes = isset($group['sizes']) && is_array($group['sizes']) ? $group['sizes'] : [];
                if (empty($sizes)) {
                    $allSizes[] = [
                        'group' => $groupName,
                        'size' => '',
                        'key' => $groupName . '_default',
                        'label' => $groupName
                    ];
                } else {
                    foreach ($sizes as $size) {
                        $allSizes[] = [
                            'group' => $groupName,
                            'size' => $size,
                            'key' => $groupName . '_' . $size,
                            'label' => $groupName . " ($size)"
                        ];
                    }
                }
            } else {
                $allSizes[] = [
                    'group' => (string) $groupKey,
                    'size' => (string) $group,
                    'key' => (string) $groupKey . '_' . (string) $group,
                    'label' => (string) $groupKey . ': ' . (string) $group
                ];
            }
        }
        return $allSizes;
    }
}


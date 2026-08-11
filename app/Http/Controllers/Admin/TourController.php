<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class TourController extends Controller
{
    public function show(Request $request, $id)
    {
        $tour = Tour::with(['itineraries', 'tourCustomers', 'inCharge', 'consultant'])->findOrFail($id);

        $query = $tour->tourCustomers()->with('customerTours');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort_by') && $request->filled('sort_dir')) {
            $query->orderBy($request->sort_by, $request->sort_dir);
        } else {
            $query->latest();
        }

        $tourCustomers = $query->paginate(10)->withQueryString();

        return view('admin.tours.show', compact('tour', 'tourCustomers'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Clean formatted amounts
        foreach (['price', 'web_price', 'web_promotional_price'] as $field) {
            $val = $request->input($field);
            if ($val !== null && $val !== '') {
                $request->merge([$field => str_replace(',', '', (string) $val)]);
            } else {
                $request->merge([$field => 0]);
            }
        }

        $validated = $request->validate([
            'tour_code'        => 'required|string|max:50|unique:tours,tour_code',
            'type'             => 'required|in:' . Tour::TYPE_DOMESTIC . ',' . Tour::TYPE_OUTBOUND,
            'name'             => 'required|string|max:255',
            'departure_date'   => 'nullable|date',
            'duration'         => 'nullable|string|max:100',
            'price'            => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:0',
            'web_price'        => 'nullable|numeric|min:0',
            'web_promotional_price' => 'nullable|numeric|min:0',
            'destination'      => 'nullable|string|max:255',
            'price_includes' => 'nullable|string',
            'price_excludes' => 'nullable|string',
            'child_policy' => 'nullable|string',
            'children_price' => 'nullable|integer|min:0|max:100',
            'baby_price' => 'nullable|integer|min:0|max:100',
            'in_charge_id' => 'nullable|integer|exists:users,id',
            'consultant_id' => 'nullable|integer|exists:users,id',
            //itineraries
            'itineraries'      => 'nullable|array',
            'itineraries.*.title'       => 'nullable|string|max:255',
            'itineraries.*.description' => 'nullable|string',
        ]);

        $validated['status'] = Tour::STATUS_OPEN; // Mặc định mở mới
        $validated['deposit_amount'] = null;

        $tour = Tour::create($validated);

        if ($request->filled('itineraries')) {
            foreach ($request->itineraries as $item) {
                $title = $item['title'] ?? '';
                $description = $item['description'] ?? '';
                if (!empty($title) || !empty($description)) {
                    $tour->itineraries()->create([
                        'title'       => $title,
                        'description' => $description
                    ]);
                }
            }
        }

        return redirect()->back()
            ->with('success', 'Thêm tour mới thành công!');
    }

    public function update(Request $request, $id)
    {
        // Self-heal DB: check if migration has been run
        if (!\Illuminate\Support\Facades\Schema::hasColumn('tours', 'deposit_payments')) {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            } catch (\Exception $e) {
                // Log or ignore
            }
        }

        $tour = Tour::findOrFail($id);

        // Clean formatted amounts
        foreach (['price', 'web_price', 'web_promotional_price', 'refund_amount'] as $field) {
            $val = $request->input($field);
            if ($val !== null && $val !== '') {
                $request->merge([$field => str_replace(',', '', (string) $val)]);
            } else {
                if ($field === 'refund_amount') {
                    $request->merge([$field => null]);
                } else {
                    $request->merge([$field => 0]);
                }
            }
        }

        $validated = $request->validate([
            'tour_code'        => 'required|string|max:50|unique:tours,tour_code,' . $tour->id,
            'type'             => 'required|in:' . \App\Models\Tour::TYPE_DOMESTIC . ',' . \App\Models\Tour::TYPE_OUTBOUND,
            'name'             => 'required|string|max:255',
            'departure_date'   => 'nullable|date',
            'duration'         => 'nullable|string|max:100',
            'price'            => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:0',
            'web_price'        => 'nullable|numeric|min:0',
            'web_promotional_price' => 'nullable|numeric|min:0',
            'destination'      => 'nullable|string|max:255',
            'price_includes' => 'nullable|string',
            'price_excludes' => 'nullable|string',
            'child_policy' => 'nullable|string',
            'status'         => 'nullable|string',
            'deposit_amount' => 'nullable|numeric|min:0',
            'refund_amount'  => 'nullable|numeric|min:0',
            'children_price' => 'nullable|integer|min:0|max:100',
            'baby_price' => 'nullable|integer|min:0|max:100',
            'in_charge_id' => 'nullable|integer|exists:users,id',
            'consultant_id' => 'nullable|integer|exists:users,id',
            'itineraries'      => 'nullable|array',
            'itineraries.*.title'       => 'nullable|string|max:255',
            'itineraries.*.description' => 'nullable|string',
            
            'deposit_payments' => 'nullable|array',
            'deposit_payments.*.id' => 'nullable|string',
            'deposit_payments.*.amount' => 'nullable|numeric|min:0',
            'deposit_payments.*.date' => 'nullable|date',
            'deposit_payments.*.note' => 'nullable|string',
            'deposit_payments.*.transaction_id' => 'nullable|integer',

            'payment_payments' => 'nullable|array',
            'payment_payments.*.id' => 'nullable|string',
            'payment_payments.*.amount' => 'nullable|numeric|min:0',
            'payment_payments.*.date' => 'nullable|date',
            'payment_payments.*.note' => 'nullable|string',
            'payment_payments.*.transaction_id' => 'nullable|integer',
        ]);

        $oldStatus = $tour->status;

        // Calculate dynamically computed revenue based on request inputs (price, children_price, baby_price)
        $tourPrice = (float)($request->input('price') ?? $tour->price ?? 0);
        $childrenPrice = (float)($request->input('children_price') ?? $tour->children_price ?? 0);
        $babyPrice = (float)($request->input('baby_price') ?? $tour->baby_price ?? 0);
        $revenue = 0;
        foreach ($tour->tourCustomers as $customer) {
            $adultCost = $tourPrice * ($customer->adult_count ?? 0);
            $childCost = $tourPrice * ($customer->child_count ?? 0) * $childrenPrice / 100;
            $infantCost = $tourPrice * ($customer->infant_count ?? 0) * $babyPrice / 100;
            $revenue += $adultCost + $childCost + $infantCost;
        }

        // Validate refund_amount (khoản cọc phải đóng) against revenue
        $refundAmount = (float)($request->input('refund_amount') ?? $tour->refund_amount ?? 0);
        if ($refundAmount > $revenue) {
            $msg = 'Số tiền cọc phải đóng (' . number_format($refundAmount) . 'đ) không được vượt quá doanh thu (' . number_format($revenue) . 'đ)!';
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->withErrors(['refund_amount' => $msg])->withInput();
        }

        // Process dynamic payments and sync database transactions
        $depositPayments = $request->input('deposit_payments', []);
        $paymentPayments = $request->input('payment_payments', []);

        $processedDepositPayments = $this->syncPaymentsAndTransactions($tour, $depositPayments, 'deposit_payments', 'tour_deposit_part', 'Thu tiền cọc');
        $processedPaymentPayments = $this->syncPaymentsAndTransactions($tour, $paymentPayments, 'payment_payments', 'tour_payment_part', 'Thu tiền thanh toán');

        $totalDeposited = (float)array_sum(array_column($processedDepositPayments, 'amount'));
        $totalPaid = (float)array_sum(array_column($processedPaymentPayments, 'amount'));

        // Validate: số tiền thanh toán không được lớn hơn doanh thu - số tiền đã cọc
        if ($totalPaid > ($revenue - $totalDeposited)) {
            $maxAllowedPaid = max(0, $revenue - $totalDeposited);
            $msg = 'Tổng số tiền thanh toán (' . number_format($totalPaid) . 'đ) không được lớn hơn doanh thu trừ tiền cọc (' . number_format($maxAllowedPaid) . 'đ)!';
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->withErrors(['payment_payments' => $msg])->withInput();
        }

        // Auto state transition rules:
        // - khi tổng số tiền thanh toán + tổng số tiền cọc >= doanh thu: tự động chuyển sang trạng thái đã thanh toán
        // - hoặc nếu tổng thanh toán > 0: chuyển sang thanh toán chưa đủ
        // - khi tổng số tiền cọc >= số tiền phải cọc: tự động chuyển qua trạng thái đã cọc
        // - hoặc nếu tổng cọc > 0: chuyển sang cọc chưa đủ
        $newStatus = $request->input('status') ?? $tour->status;
        if ($revenue > 0 && ($totalPaid + $totalDeposited) >= $revenue) {
            $newStatus = Tour::STATUS_PAID;
        } elseif ($totalPaid > 0) {
            $newStatus = Tour::STATUS_PARTIALLY_PAID;
        } elseif ($refundAmount > 0 && $totalDeposited >= $refundAmount) {
            $newStatus = Tour::STATUS_DEPOSITED;
        } elseif ($totalDeposited > 0) {
            $newStatus = Tour::STATUS_PARTIALLY_DEPOSITED;
        }

        $validated['status'] = $newStatus;
        $validated['deposit_payments'] = $processedDepositPayments;
        $validated['payment_payments'] = $processedPaymentPayments;
        $validated['deposit_amount'] = $totalDeposited;

        $tour->update($validated);

        if (in_array($newStatus, [
            \App\Models\Tour::STATUS_LOCKED,
            \App\Models\Tour::STATUS_DEPOSITED,
            \App\Models\Tour::STATUS_PARTIALLY_DEPOSITED,
            \App\Models\Tour::STATUS_PAID,
            \App\Models\Tour::STATUS_PARTIALLY_PAID
        ])) {
            $tour->tourCustomers()
                ->whereIn('status', ['chưa liên hệ', 'không thanh toán', 'hủy', 'Đang chờ xử lý', 'Đã liên hệ', 'Tiềm năng'])
                ->update(['tour_id' => null]);
        }

        $tour->itineraries()->delete();
        if ($request->filled('itineraries')) {
            foreach ($request->itineraries as $item) {
                $title = $item['title'] ?? '';
                $description = $item['description'] ?? '';
                if (!empty($title) || !empty($description)) {
                    $tour->itineraries()->create([
                        'title'       => $title,
                        'description' => $description
                    ]);
                }
            }
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật tour thành công!']);
        }

        return redirect()->back()
            ->with('success', 'Cập nhật tour thành công!');
    }

    public function destroy($id)
    {
        $tour = Tour::findOrFail($id);
        $tour->delete();

        return redirect()->back()
            ->with('success', 'Đã xóa tour thành công!');
    }

    public function getCostsData($id)
    {
        $tour = Tour::with([
            'managementCosts',
            'serviceCosts',
            'materialCosts.warehouseRecord.warehouse',
            'tourCustomers'
        ])->findOrFail($id);

        $materialCosts = $tour->materialCosts->map(function ($mc) {
            return [
                'id' => $mc->id,
                'warehouse_record_id' => $mc->warehouse_record_id,
                'warehouse_id' => $mc->warehouseRecord->warehouse_id ?? null,
                'warehouse_name' => $mc->warehouseRecord->warehouse->name ?? 'N/A',
                'voucher_no' => $mc->warehouseRecord->voucher_no ?? '',
                'date' => $mc->warehouseRecord->date ? $mc->warehouseRecord->date->format('d/m/Y') : '',
                'content' => $mc->warehouseRecord->content ?? '',
                'exporter' => $mc->warehouseRecord->exporter ?? '',
                'batch_id' => $mc->warehouseRecord->batch_id ?? '',
                'out_data' => $mc->warehouseRecord->out_data ?? [],
                'prices_data' => $mc->prices_data ?? [],
                'total_price' => (float)$mc->total_price,
            ];
        });

        // Attach transaction_id to management costs
        $managementCosts = $tour->managementCosts->map(function ($mc) {
            $transactionId = \App\Models\Transaction::where('reference_type', 'tour_management_cost')
                ->where('reference_id', (string) $mc->id)
                ->value('id');
            $mc->transaction_id = $transactionId;
            return $mc;
        });

        // Attach transaction_id to service costs
        $serviceCosts = $tour->serviceCosts->map(function ($sc) {
            $transactionId = \App\Models\Transaction::where('reference_type', 'tour_service_cost')
                ->where('reference_id', (string) $sc->id)
                ->value('id');
            $sc->transaction_id = $transactionId;
            return $sc;
        });

        // Doanh thu = (price * adult_count) + (price * child_count * children_price / 100) + (price * infant_count * baby_price / 100)
        $revenue = 0;
        foreach ($tour->tourCustomers as $customer) {
            $adultCost = $tour->price * ($customer->adult_count ?? 0);
            $childCost = $tour->price * ($customer->child_count ?? 0) * ($tour->children_price ?? 0) / 100;
            $infantCost = $tour->price * ($customer->infant_count ?? 0) * ($tour->baby_price ?? 0) / 100;
            $revenue += $adultCost + $childCost + $infantCost;
        }

        return response()->json([
            'commission_percent' => (float)($tour->commission_percent ?? 0),
            'revenue' => $revenue,
            'management_costs' => $managementCosts,
            'service_costs' => $serviceCosts,
            'material_costs' => $materialCosts,
        ]);
    }

    public function saveCosts(Request $request, $id)
    {
        $tour = Tour::findOrFail($id);

        $validated = $request->validate([
            'commission_percent' => 'nullable|numeric|min:0|max:100',
            'management_costs' => 'nullable|array',
            'management_costs.*.id' => 'nullable|integer',
            'management_costs.*.name' => 'required|string|max:255',
            'management_costs.*.total_price' => 'required|numeric|min:0',

            'service_costs' => 'nullable|array',
            'service_costs.*.id' => 'nullable|integer',
            'service_costs.*.name' => 'required|string|max:255',
            'service_costs.*.supplier' => 'nullable|string|max:255',
            'service_costs.*.unit' => 'nullable|string|max:100',
            'service_costs.*.quantity' => 'required|integer|min:1',
            'service_costs.*.price' => 'required|numeric|min:0',

            'material_costs' => 'nullable|array',
            'material_costs.*.id' => 'required|integer',
            'material_costs.*.prices' => 'nullable|array',
        ]);

        DB::transaction(function () use ($tour, $validated) {
            $tour->update([
                'commission_percent' => $validated['commission_percent'] ?? 0,
            ]);
            // 1. Save Management Costs
            $mIds = [];
            if (!empty($validated['management_costs'])) {
                foreach ($validated['management_costs'] as $mc) {
                    if (!empty($mc['id'])) {
                        $record = $tour->managementCosts()->find($mc['id']);
                        if ($record) {
                            $record->update([
                                'name' => $mc['name'],
                                'total_price' => $mc['total_price'],
                            ]);
                            $mIds[] = $record->id;
                        }
                    } else {
                        $record = $tour->managementCosts()->create([
                            'name' => $mc['name'],
                            'total_price' => $mc['total_price'],
                        ]);
                        $mIds[] = $record->id;
                    }
                    // Sync Transaction ONLY IF IT ALREADY EXISTS
                    $existsTx = \App\Models\Transaction::where('reference_type', 'tour_management_cost')
                        ->where('reference_id', (string) $record->id)
                        ->exists();
                    if ($existsTx) {
                        $this->syncCostTransaction($tour, $record, 'tour_management_cost', (float)$mc['total_price'], $mc['name']);
                    }
                }
            }
            $tour->managementCosts()->whereNotIn('id', $mIds)->each(function($rm) {
                \App\Models\Transaction::where('reference_type', 'tour_management_cost')
                    ->where('reference_id', (string) $rm->id)
                    ->delete();
                $rm->delete();
            });

            // 2. Save Service Costs
            $sIds = [];
            if (!empty($validated['service_costs'])) {
                foreach ($validated['service_costs'] as $sc) {
                    $totalPrice = $sc['quantity'] * $sc['price'];
                    if (!empty($sc['id'])) {
                        $record = $tour->serviceCosts()->find($sc['id']);
                        if ($record) {
                            $record->update([
                                'name' => $sc['name'],
                                'supplier' => $sc['supplier'] ?? null,
                                'unit' => $sc['unit'] ?? null,
                                'quantity' => $sc['quantity'],
                                'price' => $sc['price'],
                                'total_price' => $totalPrice,
                            ]);
                            $sIds[] = $record->id;
                        }
                    } else {
                        $record = $tour->serviceCosts()->create([
                            'name' => $sc['name'],
                            'supplier' => $sc['supplier'] ?? null,
                            'unit' => $sc['unit'] ?? null,
                            'quantity' => $sc['quantity'],
                            'price' => $sc['price'],
                            'total_price' => $totalPrice,
                        ]);
                        $sIds[] = $record->id;
                    }
                    // Sync Transaction ONLY IF IT ALREADY EXISTS
                    $existsTx = \App\Models\Transaction::where('reference_type', 'tour_service_cost')
                        ->where('reference_id', (string) $record->id)
                        ->exists();
                    if ($existsTx) {
                        $desc = 'Chi phí dịch vụ: ' . $sc['name'] . ' - SL: ' . $sc['quantity'] . ' - Đơn giá: ' . number_format($sc['price']) . 'đ';
                        $this->syncCostTransaction($tour, $record, 'tour_service_cost', (float)$totalPrice, $sc['supplier'] ?? null, $desc);
                    }
                }
            }
            $tour->serviceCosts()->whereNotIn('id', $sIds)->each(function($rs) {
                \App\Models\Transaction::where('reference_type', 'tour_service_cost')
                    ->where('reference_id', (string) $rs->id)
                    ->delete();
                $rs->delete();
            });

            // 3. Save Material Costs
            $mcIds = [];
            if (!empty($validated['material_costs'])) {
                foreach ($validated['material_costs'] as $mc) {
                    $record = $tour->materialCosts()->find($mc['id']);
                    if ($record) {
                        $wr = $record->warehouseRecord;
                        $totalPrice = 0;
                        $prices = $mc['prices'] ?? [];

                        if ($wr) {
                            foreach ($wr->out_data ?? [] as $sizeKey => $qty) {
                                $unitPrice = (float)($prices[$sizeKey] ?? 0);
                                $totalPrice += $qty * $unitPrice;
                            }
                        }

                        $record->update([
                            'prices_data' => $prices,
                            'total_price' => $totalPrice,
                        ]);
                        $mcIds[] = $record->id;
                    }
                }
            }

            // Revert deleted material costs:
            $deletedMaterialCosts = $tour->materialCosts()->whereNotIn('id', $mcIds)->get();
            foreach ($deletedMaterialCosts as $dmc) {
                $wr = $dmc->warehouseRecord;
                if ($wr) {
                    $warehouse = $wr->warehouse;
                    $wr->delete();
                    if ($warehouse) {
                        $this->recalculateStock($warehouse);
                    }
                }
                $dmc->delete();
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Lưu chi phí thành công!',
        ]);
    }

    public function issueMaterials(Request $request, $id)
    {
        $tour = Tour::findOrFail($id);

        $validated = $request->validate([
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'array',
            'content' => 'nullable|string|max:255',
        ]);

        $warehousesInput = $validated['warehouses'] ?? [];
        $content = $validated['content'] ?? null;

        $totalIssued = 0;
        $batchId = (string) \Illuminate\Support\Str::uuid();

        DB::transaction(function () use ($tour, $warehousesInput, $content, $batchId, &$totalIssued) {
            foreach ($warehousesInput as $warehouseId => $quantities) {
                $warehouse = \App\Models\Warehouse::find($warehouseId);
                if (!$warehouse) continue;

                $outData = [];

                foreach ($quantities as $key => $qty) {
                    $qty = (int)$qty;
                    if ($qty > 0) {
                        $outData[$key] = $qty;
                    }
                }
                if (empty($outData)) continue;

                $lastVoucher = \App\Models\WarehouseRecord::where('warehouse_id', $warehouse->id)
                    ->orderBy('id', 'desc')->value('voucher_no');
                $nextVoucher = $this->generateNextVoucher($lastVoucher);

                $warehouseRecord = \App\Models\WarehouseRecord::create([
                    'warehouse_id'       => $warehouse->id,
                    'student_profile_id' => null,
                    'batch_id'           => $batchId,
                    'voucher_no'         => $nextVoucher,
                    'date'               => now(),
                    'content'            => $content ?? "Phát vật tư cho tour: {$tour->name}",
                    'target_name'        => "Tour: {$tour->name}",
                    'target_detail'      => $tour->tour_code,
                    'program'            => null,
                    'exporter'           => auth()->user()->name,
                    'receiver'           => "Tour: {$tour->name}",
                    'in_data'            => [],
                    'out_data'           => $outData,
                    'stock_data'         => [],
                ]);

                $this->recalculateStock($warehouse);

                // Create TourMaterialCost
                \App\Models\TourMaterialCost::create([
                    'tour_id' => $tour->id,
                    'warehouse_record_id' => $warehouseRecord->id,
                    'total_price' => 0,
                ]);

                $totalIssued++;
            }
        });

        if ($totalIssued === 0) {
            return redirect()->back()->withErrors(['warehouses' => 'Vui lòng chọn ít nhất một kho và nhập số lượng lớn hơn 0.']);
        }

        return redirect()->back()->with('success', "Đã phát vật tư từ {$totalIssued} kho và trừ tồn kho thành công.");
    }

    private function generateNextVoucher($lastVoucher)
    {
        if (!$lastVoucher) return 'P001';
        preg_match('/^([^\d]*)(\d+)/', $lastVoucher, $matches);
        if (count($matches) == 3) {
            $prefix = $matches[1];
            $number = (int)$matches[2] + 1;
            $width = strlen($matches[2]);
            return $prefix . str_pad($number, $width, '0', STR_PAD_LEFT);
        }
        return $lastVoucher . '-1';
    }

    private function recalculateStock(\App\Models\Warehouse $warehouse)
    {
        $records = $warehouse->records()->orderBy('date', 'asc')->orderBy('id', 'asc')->get();
        $prevStock = [];
        $allSizes = $this->getWarehouseSizes($warehouse);

        foreach ($records as $record) {
            $stockData = [];
            foreach ($allSizes as $s) {
                $inVal = (int)($record->in_data[$s['key']] ?? 0);
                $outVal = (int)($record->out_data[$s['key']] ?? 0);
                $prevVal = (int)($prevStock[$s['key']] ?? 0);
                $stockData[$s['key']] = $prevVal + $inVal - $outVal;
            }
            $record->update(['stock_data' => $stockData]);
            $prevStock = $stockData;
        }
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

    public function printSupplyBatch($tourId, string $batchId)
    {
        $tour = Tour::findOrFail($tourId);

        $records = \App\Models\WarehouseRecord::with('warehouse')
            ->where('batch_id', $batchId)
            ->orderBy('id')
            ->get();

        if ($records->isEmpty()) {
            abort(404);
        }

        // Combine all items from all warehouses into a single list
        $items = [];
        foreach ($records as $record) {
            if (!$record->warehouse) continue;
            $itemName = $record->warehouse->item_name ?? '';
            $allSizes = $this->getWarehouseSizes($record->warehouse);
            foreach ($allSizes as $s) {
                $qty = $record->out_data[$s['key']] ?? 0;
                if ($qty > 0) {
                    $items[] = [
                        'item_name' => $itemName,
                        'group'     => $s['group'],
                        'size'      => $s['size'],
                        'label'     => $s['label'],
                        'qty'       => $qty,
                    ];
                }
            }
        }

        // Use first record's metadata for header info
        $firstRecord = $records->first();

        return view('admin.tours.print-supply-voucher', [
            'tour' => $tour,
            'record'  => $firstRecord,
            'items'   => $items,
        ]);
    }

    /**
     * Xuất file Excel quyết toán tour
     */
    public function exportSettlement($id)
    {
        $tour = Tour::with([
            'tourCustomers',
            'managementCosts',
            'serviceCosts',
            'materialCosts.warehouseRecord.warehouse',
            'inCharge',
            'consultant',
        ])->findOrFail($id);

        // === Tính toán dữ liệu ===
        $revenue = 0;
        foreach ($tour->tourCustomers as $customer) {
            $adultCost = $tour->price * ($customer->adult_count ?? 0);
            $childCost = $tour->price * ($customer->child_count ?? 0) * ($tour->children_price ?? 0) / 100;
            $infantCost = $tour->price * ($customer->infant_count ?? 0) * ($tour->baby_price ?? 0) / 100;
            $revenue += $adultCost + $childCost + $infantCost;
        }

        $totalManagement = $tour->managementCosts->sum('total_price');
        $totalService = $tour->serviceCosts->sum('total_price');
        $totalMaterial = $tour->materialCosts->sum('total_price');
        $commissionPercent = (float)($tour->commission_percent ?? 0);
        $totalCommission = $revenue * $commissionPercent / 100;
        $totalCost = $totalManagement + $totalService + $totalMaterial + $totalCommission;
        $profit = $revenue - $totalCost;

        // === Tạo Spreadsheet ===
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Quyết Toán Tour');

        // Styles
        $titleStyle = [
            'font' => ['bold' => true, 'size' => 16, 'color' => ['argb' => 'FF1A5276']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $subtitleStyle = [
            'font' => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FF2C3E50']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ];
        $sectionHeaderStyle = [
            'font' => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2C3E50']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $tableHeaderStyle = [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF34495E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $cellStyle = [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ];
        $currencyFormat = '#,##0"đ"';
        $percentFormat = '0.0"%"';

        $row = 1;

        // === PHẦN 1: TIÊU ĐỀ ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", 'QUYẾT TOÁN TOUR');
        $sheet->getStyle("A{$row}")->applyFromArray($titleStyle);
        $sheet->getRowDimension($row)->setRowHeight(35);
        $row++;

        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", $tour->name . ' - ' . $tour->tour_code);
        $sheet->getStyle("A{$row}")->applyFromArray($subtitleStyle);
        $sheet->getRowDimension($row)->setRowHeight(22);
        $row += 2;

        // === PHẦN 2: THÔNG TIN TOUR ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", '  I. THÔNG TIN TOUR');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($sectionHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(25);
        $row++;

        $infoData = [
            ['Tên Tour', $tour->name],
            ['Mã Tour', $tour->tour_code],
            ['Ngày khởi hành', $tour->departure_date ? $tour->departure_date->format('d/m/Y') : 'N/A'],
            ['Thời gian', $tour->duration ?? 'N/A'],
            ['Giá tour/khách', number_format((float)$tour->price, 0, ',', '.') . 'đ'],
            ['Trẻ em (%)', ($tour->children_price ?? 0) . '%'],
            ['Em bé (%)', ($tour->baby_price ?? 0) . '%'],
            ['Nhân viên phụ trách', $tour->inCharge->name ?? 'N/A'],
            ['Nhân viên tư vấn', $tour->consultant->name ?? 'N/A'],
        ];

        $infoBgLight = ['fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF8F9FA']]];
        $infoBgWhite = ['fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFFFFF']]];

        foreach ($infoData as $idx => $info) {
            $sheet->mergeCells("A{$row}:C{$row}");
            $sheet->mergeCells("D{$row}:G{$row}");
            $sheet->setCellValue("A{$row}", '  ' . $info[0]);
            $sheet->setCellValue("D{$row}", $info[1]);
            $sheet->getStyle("A{$row}:C{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("D{$row}:G{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("A{$row}:C{$row}")->getFont()->setBold(true);
            $bg = $idx % 2 === 0 ? $infoBgLight : $infoBgWhite;
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($bg);
            $row++;
        }
        $row++;

        // === PHẦN 3: DANH SÁCH KHÁCH HÀNG ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", '  II. DANH SÁCH KHÁCH HÀNG');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($sectionHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(25);
        $row++;

        // Table Header
        $customerHeaders = ['STT', 'Tên khách hàng', 'SĐT', 'Người lớn', 'Trẻ em', 'Em bé', 'Doanh thu'];
        foreach ($customerHeaders as $col => $header) {
            $colLetter = chr(65 + $col); // A, B, C...
            $sheet->setCellValue("{$colLetter}{$row}", $header);
        }
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($tableHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(22);
        $row++;

        // Customer data
        $totalAdult = 0;
        $totalChild = 0;
        $totalInfant = 0;

        if ($tour->tourCustomers->isEmpty()) {
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->setCellValue("A{$row}", 'Chưa có khách hàng');
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        } else {
            foreach ($tour->tourCustomers as $idx => $customer) {
                $adultCount = (int)($customer->adult_count ?? 0);
                $childCount = (int)($customer->child_count ?? 0);
                $infantCount = (int)($customer->infant_count ?? 0);
                $totalAdult += $adultCount;
                $totalChild += $childCount;
                $totalInfant += $infantCount;

                $custRevenue = $tour->price * $adultCount
                    + $tour->price * $childCount * ($tour->children_price ?? 0) / 100
                    + $tour->price * $infantCount * ($tour->baby_price ?? 0) / 100;

                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->setCellValue("B{$row}", $customer->name ?? '');
                $sheet->setCellValue("C{$row}", $customer->phone ?? '');
                $sheet->setCellValue("D{$row}", $adultCount);
                $sheet->setCellValue("E{$row}", $childCount);
                $sheet->setCellValue("F{$row}", $infantCount);
                $sheet->setCellValue("G{$row}", $custRevenue);

                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($currencyFormat);

                // Alternate row colors
                if ($idx % 2 === 0) {
                    $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($infoBgLight);
                }
                $row++;
            }
        }

        // Customer Total row
        $sheet->mergeCells("A{$row}:B{$row}");
        $sheet->setCellValue("A{$row}", '  TỔNG CỘNG');
        $sheet->setCellValue("C{$row}", $tour->tourCustomers->count() . ' khách');
        $sheet->setCellValue("D{$row}", $totalAdult);
        $sheet->setCellValue("E{$row}", $totalChild);
        $sheet->setCellValue("F{$row}", $totalInfant);
        $sheet->setCellValue("G{$row}", $revenue);
        $totalRowStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE8F5E9']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($totalRowStyle);
        $sheet->getStyle("D{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
        $row += 2;

        // === PHẦN 4: CHI PHÍ QUẢN LÝ ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", '  III. CHI PHÍ QUẢN LÝ');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($sectionHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(25);
        $row++;

        $sheet->setCellValue("A{$row}", 'STT');
        $sheet->mergeCells("B{$row}:E{$row}");
        $sheet->setCellValue("B{$row}", 'Nội dung');
        $sheet->mergeCells("F{$row}:G{$row}");
        $sheet->setCellValue("F{$row}", 'Thành tiền');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($tableHeaderStyle);
        $row++;

        if ($tour->managementCosts->isEmpty()) {
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->setCellValue("A{$row}", 'Không có chi phí quản lý');
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        } else {
            foreach ($tour->managementCosts as $idx => $mc) {
                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->mergeCells("B{$row}:E{$row}");
                $sheet->setCellValue("B{$row}", $mc->name);
                $sheet->mergeCells("F{$row}:G{$row}");
                $sheet->setCellValue("F{$row}", (float)$mc->total_price);
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
                if ($idx % 2 === 0) {
                    $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($infoBgLight);
                }
                $row++;
            }
        }

        // Management Total
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->setCellValue("A{$row}", '  TỔNG CHI PHÍ QUẢN LÝ');
        $sheet->mergeCells("F{$row}:G{$row}");
        $sheet->setCellValue("F{$row}", $totalManagement);
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($totalRowStyle);
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
        $row += 2;

        // === PHẦN 5: CHI PHÍ DỊCH VỤ ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", '  IV. CHI PHÍ DỊCH VỤ');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($sectionHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(25);
        $row++;

        $svcHeaders = ['STT', 'Tên dịch vụ', 'Nhà cung cấp', 'ĐVT', 'SL', 'Đơn giá', 'Thành tiền'];
        foreach ($svcHeaders as $col => $header) {
            $colLetter = chr(65 + $col);
            $sheet->setCellValue("{$colLetter}{$row}", $header);
        }
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($tableHeaderStyle);
        $row++;

        if ($tour->serviceCosts->isEmpty()) {
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->setCellValue("A{$row}", 'Không có chi phí dịch vụ');
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        } else {
            foreach ($tour->serviceCosts as $idx => $sc) {
                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->setCellValue("B{$row}", $sc->name);
                $sheet->setCellValue("C{$row}", $sc->supplier);
                $sheet->setCellValue("D{$row}", $sc->unit ?? '');
                $sheet->setCellValue("E{$row}", (int)$sc->quantity);
                $sheet->setCellValue("F{$row}", (float)$sc->price);
                $sheet->setCellValue("G{$row}", (float)$sc->total_price);
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}:G{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
                if ($idx % 2 === 0) {
                    $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($infoBgLight);
                }
                $row++;
            }
        }

        // Service Total
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", '  TỔNG CHI PHÍ DỊCH VỤ');
        $sheet->setCellValue("G{$row}", $totalService);
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($totalRowStyle);
        $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
        $row += 2;

        // === PHẦN 6: CHI PHÍ VẬT TƯ ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", '  V. CHI PHÍ VẬT TƯ (ĐÃ XUẤT)');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($sectionHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(25);
        $row++;

        $matHeaders = ['STT', 'Kho xuất', 'Phiếu xuất', 'Chi tiết vật tư', '', '', 'Thành tiền'];
        foreach ($matHeaders as $col => $header) {
            $colLetter = chr(65 + $col);
            $sheet->setCellValue("{$colLetter}{$row}", $header);
        }
        $sheet->mergeCells("D{$row}:F{$row}");
        $sheet->setCellValue("D{$row}", 'Chi tiết vật tư');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($tableHeaderStyle);
        $row++;

        if ($tour->materialCosts->isEmpty()) {
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->setCellValue("A{$row}", 'Không có vật tư cấp phát');
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        } else {
            foreach ($tour->materialCosts as $idx => $mc) {
                $wr = $mc->warehouseRecord;
                $warehouseName = $wr && $wr->warehouse ? $wr->warehouse->name : 'N/A';
                $voucherNo = $wr ? ($wr->voucher_no ?? '') : '';

                // Build material detail string
                $details = [];
                $outData = $wr ? ($wr->out_data ?? []) : [];
                $pricesData = $mc->prices_data ?? [];
                foreach ($outData as $sizeKey => $qty) {
                    if ((int)$qty > 0) {
                        $label = $sizeKey;
                        if (str_ends_with($label, '_default')) {
                            $label = substr($label, 0, -8);
                        } elseif (str_contains($label, '_')) {
                            $parts = explode('_', $label, 2);
                            $label = $parts[0] . ' (' . $parts[1] . ')';
                        }
                        $unitPrice = (float)($pricesData[$sizeKey] ?? 0);
                        $subTotal = $qty * $unitPrice;
                        $details[] = "{$label}: {$qty} x " . number_format($unitPrice, 0, ',', '.') . 'đ = ' . number_format($subTotal, 0, ',', '.') . 'đ';
                    }
                }

                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->setCellValue("B{$row}", $warehouseName);
                $sheet->setCellValue("C{$row}", $voucherNo);
                $sheet->mergeCells("D{$row}:F{$row}");
                $sheet->setCellValue("D{$row}", implode("\n", $details));
                $sheet->setCellValue("G{$row}", (float)$mc->total_price);
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
                if (count($details) > 1) {
                    $sheet->getRowDimension($row)->setRowHeight(count($details) * 16);
                }
                if ($idx % 2 === 0) {
                    $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($infoBgLight);
                }
                $row++;
            }
        }

        // Material Total
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", '  TỔNG CHI PHÍ VẬT TƯ');
        $sheet->setCellValue("G{$row}", $totalMaterial);
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($totalRowStyle);
        $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($currencyFormat);
        $row += 2;

        // === PHẦN 7: TỔNG HỢP - QUYẾT TOÁN ===
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->setCellValue("A{$row}", '  VI. TỔNG HỢP QUYẾT TOÁN');
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($sectionHeaderStyle);
        $sheet->getRowDimension($row)->setRowHeight(25);
        $row++;

        $summaryData = [
            ['TỔNG DOANH THU', $revenue, 'FF2196F3'],
            ['Chi phí quản lý', $totalManagement, null],
            ['Chi phí dịch vụ', $totalService, null],
            ['Chi phí vật tư', $totalMaterial, null],
            ['Hoa hồng (' . $commissionPercent . '%)', $totalCommission, null],
            ['TỔNG CHI PHÍ', $totalCost, 'FFE53935'],
            ['LỢI NHUẬN', $profit, $profit >= 0 ? 'FF43A047' : 'FFE53935'],
        ];

        foreach ($summaryData as $idx => $item) {
            $sheet->mergeCells("A{$row}:E{$row}");
            $sheet->setCellValue("A{$row}", '  ' . $item[0]);
            $sheet->mergeCells("F{$row}:G{$row}");
            $sheet->setCellValue("F{$row}", $item[1]);
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($cellStyle);
            $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode($currencyFormat);

            if ($idx === 0 || $idx >= 5) {
                $sheet->getStyle("A{$row}:G{$row}")->getFont()->setBold(true)->setSize(11);
            }
            if ($item[2]) {
                $sheet->getStyle("F{$row}:G{$row}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($item[2]));
            }
            if ($idx === 0) {
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE3F2FD']],
                ]);
            } elseif ($idx === count($summaryData) - 1) {
                $bgColor = $profit >= 0 ? 'FFE8F5E9' : 'FFFFEBEE';
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                ]);
                $sheet->getStyle("A{$row}:G{$row}")->getFont()->setSize(12);
            } elseif ($idx === count($summaryData) - 2) {
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFEBEE']],
                ]);
            } else {
                if ($idx % 2 === 1) {
                    $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($infoBgLight);
                }
            }
            $row++;
        }
        $row += 2;

        // === PHẦN 8: CHỮ KÝ ===
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("A{$row}", 'Người lập');
        $sheet->getStyle("A{$row}:C{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("E{$row}:G{$row}");
        $sheet->setCellValue("E{$row}", 'Giám đốc');
        $sheet->getStyle("E{$row}:G{$row}")->getFont()->setBold(true);
        $sheet->getStyle("E{$row}:G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("A{$row}", '(Ký, ghi rõ họ tên)');
        $sheet->getStyle("A{$row}:C{$row}")->getFont()->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF999999'));
        $sheet->getStyle("A{$row}:C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("E{$row}:G{$row}");
        $sheet->setCellValue("E{$row}", '(Ký, ghi rõ họ tên)');
        $sheet->getStyle("E{$row}:G{$row}")->getFont()->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF999999'));
        $sheet->getStyle("E{$row}:G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // === Column widths ===
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(22);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(18);
        $sheet->getColumnDimension('E')->setWidth(14);
        $sheet->getColumnDimension('F')->setWidth(16);
        $sheet->getColumnDimension('G')->setWidth(18);

        // === Page setup ===
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
        $sheet->getPageMargins()->setTop(0.5)->setBottom(0.5)->setLeft(0.5)->setRight(0.5);

        // === Output ===
        $safeName = preg_replace('/[^a-zA-Z0-9_\-\p{L}]/u', '_', $tour->name);
        $filename = 'Quyet_Toan_Tour_' . $safeName . '_' . date('Ymd') . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function updateStatus(Request $request, $id)
    {
        // Self-heal DB: check if migration has been run
        if (!\Illuminate\Support\Facades\Schema::hasColumn('tours', 'deposit_payments')) {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            } catch (\Exception $e) {
                // Log or ignore
            }
        }

        $tour = Tour::findOrFail($id);
        
        // Clean formatted amounts
        foreach (['deposit_amount', 'refund_amount', 'payment_amount'] as $field) {
            $val = $request->input($field);
            if ($val !== null && $val !== '') {
                $request->merge([$field => str_replace(',', '', (string) $val)]);
            } else {
                $request->merge([$field => null]);
            }
        }

        $validated = $request->validate([
            'status' => 'required|string',
            'deposit_amount' => 'nullable|numeric|min:0',
            'refund_amount' => 'nullable|numeric|min:0',
            'payment_amount' => 'nullable|numeric|min:0',
        ]);
        
        $oldStatus = $tour->status;
        $newStatus = $validated['status'];
        
        $revenue = $tour->revenue;
        
        $depositAmount = (float) ($validated['deposit_amount'] ?? 0);
        $paymentAmount = (float) ($validated['payment_amount'] ?? 0);
        $refundAmount = isset($validated['refund_amount']) ? (float)$validated['refund_amount'] : (float)($tour->refund_amount ?? 0);

        $currentDeposits = $tour->deposit_payments ?: [];
        $currentPayments = $tour->payment_payments ?: [];
        
        $newTotalDeposited = array_sum(array_column($currentDeposits, 'amount')) + $depositAmount;
        $newTotalPaid = array_sum(array_column($currentPayments, 'amount')) + $paymentAmount;

        // 1. Validate refund_amount against revenue
        if ($refundAmount > $revenue) {
            return redirect()->back()->withErrors(['refund_amount' => 'Số tiền cọc phải đóng (' . number_format($refundAmount) . 'đ) không được vượt quá doanh thu (' . number_format($revenue) . 'đ)!']);
        }

        // 2. Validate payment_amount against revenue - total_deposited
        if ($newTotalPaid > ($revenue - $newTotalDeposited)) {
            $maxAllowedPaid = max(0, $revenue - $newTotalDeposited);
            return redirect()->back()->withErrors(['payment_amount' => 'Tổng số tiền thanh toán (' . number_format($newTotalPaid) . 'đ) không được lớn hơn doanh thu trừ tiền cọc (' . number_format($maxAllowedPaid) . 'đ)!']);
        }

        // 3. Auto transition status for payment statuses
        if (in_array($newStatus, [Tour::STATUS_DEPOSITED, Tour::STATUS_PARTIALLY_DEPOSITED, Tour::STATUS_PAID, Tour::STATUS_PARTIALLY_PAID])) {
            if ($revenue > 0 && ($newTotalPaid + $newTotalDeposited) >= $revenue) {
                $newStatus = Tour::STATUS_PAID;
            } elseif ($newTotalPaid > 0) {
                $newStatus = Tour::STATUS_PARTIALLY_PAID;
            } elseif ($refundAmount > 0 && $newTotalDeposited >= $refundAmount) {
                $newStatus = Tour::STATUS_DEPOSITED;
            } elseif ($newTotalDeposited > 0) {
                $newStatus = Tour::STATUS_PARTIALLY_DEPOSITED;
            }
        }
        
        DB::transaction(function() use ($tour, $oldStatus, $newStatus, $validated, $revenue, $request, $depositAmount, $paymentAmount, $refundAmount, $currentDeposits, $currentPayments) {
            $tour->status = $newStatus;
            $tour->refund_amount = $refundAmount;
            
            if (in_array($newStatus, [Tour::STATUS_DEPOSITED, Tour::STATUS_PARTIALLY_DEPOSITED])) {
                if ($depositAmount > 0) {
                    // Create a pending transaction
                    $tx = \App\Models\Transaction::create([
                        'code' => $this->generateTransactionCode('income'),
                        'customer_name' => (string) ($tour->tourCustomers->first()?->name ?? 'Khách hàng Tour'),
                        'type' => 'income',
                        'amount' => $depositAmount,
                        'currency' => 'VND',
                        'payment_method' => 'transfer',
                        'status' => 'pending',
                        'description' => 'Thu tiền cọc Tour ' . $tour->name . ' - Mã ' . $tour->tour_code,
                        'reference_id' => (string) $tour->id,
                        'reference_type' => 'tour_deposit_part',
                        'user_id' => auth()->id(),
                        'transaction_date' => now(),
                    ]);

                    $currentDeposits[] = [
                        'id' => 'dp_' . time() . '_' . uniqid(),
                        'amount' => $depositAmount,
                        'date' => now()->toDateString(),
                        'transaction_id' => $tx->id,
                    ];
                    
                    $tour->deposit_payments = $currentDeposits;
                    $tour->deposit_amount = array_sum(array_column($currentDeposits, 'amount'));
                }
            } 
            elseif (in_array($newStatus, [Tour::STATUS_PAID, Tour::STATUS_PARTIALLY_PAID])) {
                if ($paymentAmount > 0) {
                    // Create a pending transaction
                    $tx = \App\Models\Transaction::create([
                        'code' => $this->generateTransactionCode('income'),
                        'customer_name' => (string) ($tour->tourCustomers->first()?->name ?? 'Khách hàng Tour'),
                        'type' => 'income',
                        'amount' => $paymentAmount,
                        'currency' => 'VND',
                        'payment_method' => 'transfer',
                        'status' => 'pending',
                        'description' => 'Thu tiền thanh toán Tour ' . $tour->name . ' - Mã ' . $tour->tour_code,
                        'reference_id' => (string) $tour->id,
                        'reference_type' => 'tour_payment_part',
                        'user_id' => auth()->id(),
                        'transaction_date' => now(),
                    ]);

                    $currentPayments[] = [
                        'id' => 'pm_' . time() . '_' . uniqid(),
                        'amount' => $paymentAmount,
                        'date' => now()->toDateString(),
                        'transaction_id' => $tx->id,
                    ];
                    
                    $tour->payment_payments = $currentPayments;
                }
            }
            
            $tour->save();

            // Additional logic from original update:
            if (in_array($newStatus, [
                Tour::STATUS_LOCKED,
                Tour::STATUS_DEPOSITED,
                Tour::STATUS_PARTIALLY_DEPOSITED,
                Tour::STATUS_PAID,
                Tour::STATUS_PARTIALLY_PAID
            ])) {
                $tour->tourCustomers()
                    ->whereIn('status', ['chưa liên hệ', 'không thanh toán', 'hủy', 'Đang chờ xử lý', 'Đã liên hệ', 'Tiềm năng'])
                    ->update(['tour_id' => null]);
            }
        });
        
        return redirect()->back()->with('success', 'Cập nhật trạng thái tour thành công!');
    }

    private function syncPaymentsAndTransactions(Tour $tour, array $newPayments, string $paymentType, string $referenceType, string $descPrefix): array
    {
        $oldPayments = $tour->$paymentType ?: [];
        $processedPayments = [];
        
        // Map old payments by ID for quick lookup
        $oldMap = [];
        foreach ($oldPayments as $oldItem) {
            if (isset($oldItem['id'])) {
                $oldMap[$oldItem['id']] = $oldItem;
            }
        }
        
        foreach ($newPayments as $item) {
            $id = $item['id'] ?? null;
            if (!$id) {
                $id = 'pay_' . time() . '_' . uniqid();
            }
            
            $amount = (float)($item['amount'] ?? 0);
            $date = $item['date'] ?? now()->toDateString();
            $note = $item['note'] ?? '';
            $txId = $item['transaction_id'] ?? null;
            
            $isNew = !isset($oldMap[$id]);
            
            if ($isNew) {
                if ($amount > 0) {
                    // Create a new transaction
                    $tx = \App\Models\Transaction::create([
                        'code' => $this->generateTransactionCode('income'),
                        'customer_name' => (string) ($tour->tourCustomers->first()?->name ?? 'Khách hàng Tour'),
                        'type' => 'income',
                        'amount' => $amount,
                        'currency' => 'VND',
                        'payment_method' => 'transfer',
                        'status' => 'pending',
                        'description' => $descPrefix . ' Tour ' . $tour->name . ' - Mã ' . $tour->tour_code . ($note ? ' (' . $note . ')' : ''),
                        'reference_id' => (string) $tour->id,
                        'reference_type' => $referenceType,
                        'user_id' => auth()->id(),
                        'transaction_date' => $date,
                    ]);
                    $txId = $tx->id;
                }
            } else {
                // Update transaction if it exists
                $oldItem = $oldMap[$id];
                $txId = $oldItem['transaction_id'] ?? null;
                if ($txId) {
                    $tx = \App\Models\Transaction::find($txId);
                    if ($tx) {
                        $tx->update([
                            'amount' => $amount,
                            'transaction_date' => $date,
                            'description' => $descPrefix . ' Tour ' . $tour->name . ' - Mã ' . $tour->tour_code . ($note ? ' (' . $note . ')' : ''),
                        ]);
                    }
                }
            }
            
            $processedPayments[] = [
                'id' => $id,
                'amount' => $amount,
                'date' => $date,
                'note' => $note,
                'transaction_id' => $txId,
            ];
        }
        
        // Find deleted payments and remove their transactions
        $newIds = array_filter(array_column($newPayments, 'id'));
        foreach ($oldPayments as $oldItem) {
            if (isset($oldItem['id']) && !in_array($oldItem['id'], $newIds)) {
                $txId = $oldItem['transaction_id'] ?? null;
                if ($txId) {
                    \App\Models\Transaction::destroy($txId);
                }
            }
        }
        
        return $processedPayments;
    }

    private function createTourReceiptTransaction(Tour $tour, string $referenceType, float $amount, string $description): void
    {
        // Delete pending transactions of the same reference_type for this tour (to prevent duplicates)
        \App\Models\Transaction::query()
            ->where('reference_type', $referenceType)
            ->where('reference_id', (string) $tour->id)
            ->where('status', 'pending')
            ->delete();

        // Create transaction
        \App\Models\Transaction::create([
            'code' => $this->generateTransactionCode('income'),
            'customer_name' => (string) ($tour->tourCustomers->first()?->name ?? 'Khách hàng Tour'),
            'type' => 'income',
            'amount' => $amount,
            'currency' => 'VND',
            'payment_method' => 'transfer',
            'status' => 'pending',
            'description' => $description,
            'reference_id' => (string) $tour->id,
            'reference_type' => $referenceType,
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);
    }

    private function syncCostTransaction(Tour $tour, $costRecord, string $referenceType, float $amount, ?string $customerName, ?string $description = null): void
    {
        if ($amount <= 0) {
            // Delete transaction if amount is 0
            \App\Models\Transaction::where('reference_type', $referenceType)
                ->where('reference_id', (string) $costRecord->id)
                ->delete();
            return;
        }

        $transaction = \App\Models\Transaction::where('reference_type', $referenceType)
            ->where('reference_id', (string) $costRecord->id)
            ->first();

        $defaultDesc = $referenceType === 'tour_management_cost'
            ? 'Chi phí quản lý: ' . $costRecord->name . ' - Tour ' . $tour->name . ' - Mã ' . $tour->tour_code
            : 'Chi phí dịch vụ: ' . $costRecord->name . ' - Tour ' . $tour->name . ' - Mã ' . $tour->tour_code;

        if ($transaction) {
            $transaction->update([
                'amount' => $amount,
                'customer_name' => $customerName,
                'description' => $description ?: $defaultDesc,
            ]);
        } else {
            \App\Models\Transaction::create([
                'code' => $this->generateTransactionCode('expense'),
                'customer_name' => $customerName,
                'type' => 'expense',
                'amount' => $amount,
                'currency' => 'VND',
                'payment_method' => 'transfer',
                'status' => 'pending',
                'description' => $description ?: $defaultDesc,
                'reference_id' => (string) $costRecord->id,
                'reference_type' => $referenceType,
                'user_id' => auth()->id(),
                'transaction_date' => now(),
            ]);
        }
    }

    private function createTourPaymentTransaction(Tour $tour, string $referenceType, float $amount, string $description): void
    {
        // Delete pending transactions of the same reference_type for this tour (to prevent duplicates)
        \App\Models\Transaction::query()
            ->where('reference_type', $referenceType)
            ->where('reference_id', (string) $tour->id)
            ->where('status', 'pending')
            ->delete();

        // Create transaction
        \App\Models\Transaction::create([
            'code' => $this->generateTransactionCode('expense'),
            'customer_name' => (string) ($tour->tourCustomers->first()?->name ?? 'Khách hàng Tour'),
            'type' => 'expense',
            'amount' => $amount,
            'currency' => 'VND',
            'payment_method' => 'transfer',
            'status' => 'pending',
            'description' => $description,
            'reference_id' => (string) $tour->id,
            'reference_type' => $referenceType,
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);
    }

    private function generateTransactionCode(string $type): string
    {
        $prefix = $type === 'income' ? 'PT' : 'PC';
        $datePart = now()->format('Ymd');
        $lastCode = \App\Models\Transaction::query()
            ->where('code', 'like', $prefix . '-' . $datePart . '-%')
            ->orderBy('code', 'desc')
            ->value('code');

        $nextIndex = $lastCode ? ((int) substr((string) $lastCode, -4)) + 1 : 1;

        return $prefix . '-' . $datePart . '-' . str_pad((string) $nextIndex, 4, '0', STR_PAD_LEFT);
    }

    public function createCostTransaction($costId, $type)
    {
        $costRecord = null;
        $referenceType = '';
        $amount = 0;
        $customerName = '';
        $description = '';
        $tour = null;

        if ($type === 'management') {
            $costRecord = \App\Models\TourManagementCost::findOrFail($costId);
            $referenceType = 'tour_management_cost';
            $amount = (float) $costRecord->total_price;
            $customerName = 'Chi phí quản lý - Tour ' . ($costRecord->tour->name ?? '');
            $description = 'Chi phí quản lý: ' . $costRecord->name . ' - Tour ' . ($costRecord->tour->name ?? '') . ' - Mã ' . ($costRecord->tour->tour_code ?? '');
            $tour = $costRecord->tour;
        } elseif ($type === 'service') {
            $costRecord = \App\Models\TourServiceCost::findOrFail($costId);
            $referenceType = 'tour_service_cost';
            $amount = (float) $costRecord->total_price;
            $customerName = $costRecord->supplier;
            $description = 'Chi phí dịch vụ: ' . $costRecord->name . ' - SL: ' . $costRecord->quantity . ' - Đơn giá: ' . number_format($costRecord->price) . 'đ - Tour ' . ($costRecord->tour->name ?? '') . ' - Mã ' . ($costRecord->tour->tour_code ?? '');
            $tour = $costRecord->tour;
        } else {
            return response()->json(['success' => false, 'message' => 'Loại chi phí không hợp lệ.'], 400);
        }

        if ($amount <= 0) {
            return response()->json(['success' => false, 'message' => 'Số tiền chi phí phải lớn hơn 0 để tạo phiếu chi.'], 400);
        }

        // Check if transaction already exists
        $exists = \App\Models\Transaction::where('reference_type', $referenceType)
            ->where('reference_id', (string) $costRecord->id)
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Phiếu chi cho chi phí này đã tồn tại.'], 400);
        }

        // Create transaction
        $transaction = \App\Models\Transaction::create([
            'code' => $this->generateTransactionCode('expense'),
            'customer_name' => $customerName,
            'type' => 'expense',
            'amount' => $amount,
            'currency' => 'VND',
            'payment_method' => 'transfer',
            'status' => 'pending',
            'description' => $description,
            'reference_id' => (string) $costRecord->id,
            'reference_type' => $referenceType,
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tạo phiếu chi thành công!',
            'transaction_id' => $transaction->id
        ]);
    }
}

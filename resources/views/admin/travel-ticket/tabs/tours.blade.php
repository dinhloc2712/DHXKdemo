<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-solid fa-warehouse me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
            </h6>

            <form method="GET" action="{{ route('admin.travel-ticket.index') }}"
                class="d-flex align-items-center flex-wrap gap-2">
                <input type="hidden" name="tab" value="tours">

                {{-- Search --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                            style="z-index: 5;"></i>
                        <input type="text" name="search"
                            class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                            placeholder="Tìm tour, mã..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Filter Button --}}
                <button type="button"
                    class="btn btn-light border rounded-pill px-3 shadow-sm d-flex align-items-center fw-bold text-muted">
                    <i class="fas fa-filter me-2"></i> Bộ lọc
                </button>


            </form>
        </div>
    </div>

    {{-- Table List Layout for Tours --}}
    <div class="table-responsive m-2 rounded-3 border bg-white shadow-sm">
        <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 0.9rem;">
            <thead class="table-light text-secondary text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                <tr>
                    <th class="ps-4 py-3">#</th>
                    <th class="py-3">Tên Tour</th>
                    <th class="py-3">Thời lượng</th>
                    <th class="py-3">Ngày khởi hành</th>
                    <th class="py-3 text-center">Số lượng khách</th>
                    <th class="py-3" style="min-width: 200px; white-space: normal;">Người đặt</th>
                    <th class="py-3 text-end">Doanh thu</th>
                    <th class="py-3 text-end">CP Vật tư</th>
                    <th class="py-3 text-end">CP Dịch vụ</th>
                    <th class="py-3 text-end">CP Quản lý</th>
                    <th class="py-3 text-end">CP Hoa hồng</th>
                    <th class="py-3 text-end">Lợi nhuận</th>
                    <th class="py-3 text-center">Trạng thái</th>
                    <th class="pe-4 py-3 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours ?? [] as $index => $tour)
                    @php
                        // 1. Số lượng khách
                        $totalGuests = $tour->total_participants;

                        // 2. Người đặt (tất cả name trong bảng tour_customers)
                        $bookerNames = $tour->tourCustomers->pluck('name')->filter()->unique()->implode(', ');

                        // 3. Doanh thu:
                        // doanh thu = (price * adult_count) + (price * child_count * children_price / 100) + (price * infant_count * baby_price / 100)
                        $revenue = 0;
                        foreach ($tour->tourCustomers as $customer) {
                            $adultCost = $tour->price * ($customer->adult_count ?? 0);
                            $childCost = $tour->price * ($customer->child_count ?? 0) * ($tour->children_price ?? 0) / 100;
                            $infantCost = $tour->price * ($customer->infant_count ?? 0) * ($tour->baby_price ?? 0) / 100;
                            $revenue += $adultCost + $childCost + $infantCost;
                        }

                        // 4. Chi phí vật tư: tổng total_price trong tour_material_costs
                        $materialCost = $tour->materialCosts->sum('total_price');

                        // 5. Chi phí dịch vụ: tổng total_price trong tour_service_costs
                        $serviceCost = $tour->serviceCosts->sum('total_price');

                        // 6. Chi phí quản lý: tổng total_price trong tour_management_costs
                        $managementCost = $tour->managementCosts->sum('total_price');

                        // 6.5. Chi phí hoa hồng: doanh thu * commission_percent / 100
                        $commissionCost = $revenue * ($tour->commission_percent ?? 0) / 100;

                        // 7. Lợi nhuận: doanh thu - 4 chi phí
                        $profit = $revenue - ($materialCost + $serviceCost + $managementCost + $commissionCost);
                    @endphp
                    <tr style="cursor: pointer;" class="tour-row"
                        data-tour-b64="{{ base64_encode(json_encode($tour)) }}"
                        title="Kích đúp để xem chi tiết">
                        <td class="ps-4 fw-medium text-secondary">{{ ($tours->currentPage() - 1) * $tours->perPage() + $index + 1 }}</td>
                        <td>
                            <div class="d-flex flex-column">
                                <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $tour->name }}</div>
                                <div class="text-muted small d-flex align-items-center gap-2 flex-wrap">
                                    <span>#{{ $tour->tour_code }}</span>
                                    @if($tour->inCharge)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-0.5" style="font-size: 10px;">
                                            <i class="fas fa-user-tie me-1"></i>{{ $tour->inCharge->name }}
                                        </span>
                                    @endif
                                    @if($tour->consultant)
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2 py-0.5" style="font-size: 10px;">
                                            <i class="fas fa-user me-1"></i>{{ $tour->consultant->name }} (Tư vấn)
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1 small">{{ $tour->duration }}</span>
                        </td>
                        <td>
                            <div class="text-secondary fw-medium">
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ \Carbon\Carbon::parse($tour->departure_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="text-center fw-bold text-primary">{{ number_format($totalGuests) }} khách</td>
                        <td style="min-width: 200px; white-space: normal;">
                            @if ($bookerNames)
                                <span class="text-muted small">{{ $bookerNames }}</span>
                            @else
                                <span class="text-muted small text-decoration-none text-muted" style="font-style: italic;">Chưa có người đặt</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex flex-column align-items-end">
                                <span class="fw-bold text-dark">{{ number_format($revenue) }}đ</span>
                                @php
                                    $totalDeposit = $tour->deposit_amount ?: 0;
                                    $totalPaid = collect($tour->payment_payments ?? [])->sum('amount');
                                    $remaining = $revenue - ($totalDeposit + $totalPaid);
                                @endphp
                                @if ($totalDeposit > 0)
                                    <small class="text-info mt-1" style="font-size: 11px; font-weight: normal;">Cọc: {{ number_format($totalDeposit) }}đ</small>
                                @endif
                                @if ($totalPaid > 0)
                                    <small class="text-success mt-0.5" style="font-size: 11px; font-weight: normal;">Đá trả: {{ number_format($totalPaid) }}đ</small>
                                @endif
                                @if ($remaining > 0 && ($totalDeposit > 0 || $totalPaid > 0))
                                    <small class="text-danger mt-0.5" style="font-size: 11px; font-weight: bold;">Còn lại: {{ number_format($remaining) }}đ</small>
                                @endif
                            </div>
                        </td>
                        <td class="text-end text-danger">{{ number_format($materialCost) }}đ</td>
                        <td class="text-end text-danger">{{ number_format($serviceCost) }}đ</td>
                        <td class="text-end text-danger">{{ number_format($managementCost) }}đ</td>
                        <td class="text-end text-danger">{{ number_format($commissionCost) }}đ</td>
                        <td class="text-end fw-bold {{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $profit >= 0 ? '+' : '' }}{{ number_format($profit) }}đ
                        </td>
                        <td class="text-center align-middle">
                            <select class="form-select form-select-sm rounded-pill px-2 py-1 fw-bold text-center border shadow-none"
                                    style="font-size: 0.85rem; cursor: pointer; display: inline-block; background-position: right 0.5rem center; width: 145px;
                                    {{ $tour->status === 'open' ? 'background-color: #dcfce7; color: #15803d; border-color: #dcfce7;' : '' }}
                                    {{ $tour->status === 'operating' ? 'background-color: #dbeafe; color: #1d4ed8; border-color: #dbeafe;' : '' }}
                                    {{ $tour->status === 'locked' ? 'background-color: #fef9c3; color: #a16207; border-color: #fef9c3;' : '' }}
                                    {{ $tour->status === 'cọc chưa đủ' ? 'background-color: #ffedd5; color: #c2410c; border-color: #ffedd5;' : '' }}
                                    {{ $tour->status === 'đã cọc' ? 'background-color: #e0f2fe; color: #0369a1; border-color: #e0f2fe;' : '' }}
                                    {{ $tour->status === 'thanh toán chưa đủ' ? 'background-color: #fef3c7; color: #d97706; border-color: #fef3c7;' : '' }}
                                    {{ $tour->status === 'đã thanh toán' ? 'background-color: #dcfce7; color: #15803d; border-color: #dcfce7;' : '' }}
                                    {{ $tour->status === 'end' ? 'background-color: #f3f4f6; color: #374151; border-color: #f3f4f6;' : '' }}
                                    {{ $tour->status === 'closed' ? 'background-color: #fee2e2; color: #b91c1c; border-color: #fee2e2;' : '' }}
                                    {{ $tour->status === 'hủy' ? 'background-color: #fee2e2; color: #dc3545; border-color: #fee2e2;' : '' }}"
                                    onchange="handleTourStatusChange(this, {{ $tour->id }}, '{{ $tour->status }}', {{ $revenue }}, {{ $tour->deposit_amount ?: 0 }}, {{ collect($tour->payment_payments ?? [])->sum('amount') }}, {{ $tour->refund_amount ?: 0 }})">
                                @if(in_array($tour->status, ['hủy', 'end', 'closed']))
                                    <option value="{{ $tour->status }}" selected>
                                        {{ $tour->status === 'hủy' ? 'Đã hủy' : ($tour->status === 'end' ? 'Kết thúc' : 'Đã đóng') }}
                                    </option>
                                @else
                                    <option value="open" style="background: #fff; color: #15803d;" {{ $tour->status === 'open' ? 'selected' : '' }}>Đang nhận khách</option>
                                    <option value="operating" style="background: #fff; color: #1d4ed8;" {{ $tour->status === 'operating' ? 'selected' : '' }}>Đang khởi hành</option>
                                    @if($tour->status !== 'đã cọc' && $tour->status !== 'đã thanh toán' && $tour->status !== 'cọc chưa đủ' && $tour->status !== 'thanh toán chưa đủ')
                                        <option value="locked" style="background: #fff; color: #a16207;" {{ $tour->status === 'locked' ? 'selected' : '' }}>Đã chốt</option>
                                    @endif
                                    <option value="cọc chưa đủ" style="background: #fff; color: #c2410c;" {{ $tour->status === 'cọc chưa đủ' ? 'selected' : '' }}>Cọc chưa đủ</option>
                                    <option value="đã cọc" style="background: #fff; color: #0369a1;" {{ $tour->status === 'đã cọc' ? 'selected' : '' }}>Đã cọc</option>
                                    <option value="thanh toán chưa đủ" style="background: #fff; color: #d97706;" {{ $tour->status === 'thanh toán chưa đủ' ? 'selected' : '' }}>Thanh toán chưa đủ</option>
                                    <option value="đã thanh toán" style="background: #fff; color: #15803d;" {{ $tour->status === 'đã thanh toán' ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="end" style="background: #fff; color: #374151;" {{ $tour->status === 'end' ? 'selected' : '' }}>Kết thúc</option>
                                    <option value="closed" style="background: #fff; color: #b91c1c;" {{ $tour->status === 'closed' ? 'selected' : '' }}>Đã đóng</option>
                                    <option value="hủy" style="background: #fff; color: #dc3545;" {{ $tour->status === 'hủy' ? 'selected' : '' }}>Đã hủy</option>
                                @endif
                            </select>
                            @if (in_array($tour->status, ['đã cọc', 'cọc chưa đủ']))
                                <div class="mt-1"><small class="text-muted" style="font-size: 11px;">Đã cọc: {{ number_format($tour->deposit_amount ?: 0) }}đ</small></div>
                                @if ($tour->refund_amount)
                                    <div class="mt-0.5"><small class="text-secondary" style="font-size: 10px;">Yêu cầu: {{ number_format($tour->refund_amount) }}đ</small></div>
                                @endif
                            @elseif (in_array($tour->status, ['đã thanh toán', 'thanh toán chưa đủ']))
                                @php
                                    $paidSum = collect($tour->payment_payments ?? [])->sum('amount') + ($tour->deposit_amount ?: 0);
                                @endphp
                                <div class="mt-1"><small class="text-success" style="font-size: 11px;">Đã trả: {{ number_format($paidSum) }}đ</small></div>
                            @endif
                        </td>
                        <td class="pe-4 text-center">
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1"
                                    type="button" style="font-size: 0.75rem;"
                                    onclick="window.location.href='{{ route('admin.tours.show', $tour->id) }}'">
                                    <i class="fas fa-users me-1"></i> Đoàn khách
                                </button>
                                
                                <button class="btn btn-sm btn-outline-warning rounded-pill px-2 py-1"
                                    type="button" style="font-size: 0.75rem;"
                                    onclick="openTourCostsModal({{ $tour->id }}, '{{ addslashes($tour->name) }}')">
                                    <i class="fas fa-coins me-1"></i> Chi phí
                                </button>
                                
                                <button class="btn btn-sm btn-outline-success rounded-pill px-2 py-1"
                                    type="button" style="font-size: 0.75rem;"
                                    onclick="openTourMaterialsModal({{ $tour->id }}, '{{ addslashes($tour->name) }}')">
                                    <i class="fas fa-boxes me-1"></i> Vật tư
                                </button>
                                
                                <a href="{{ route('admin.tours.export-settlement', $tour->id) }}" 
                                   class="btn btn-sm btn-outline-info rounded-pill px-2 py-1"
                                   style="font-size: 0.75rem;">
                                    <i class="fas fa-file-excel me-1"></i> Quyết toán
                                </a>

                                <div class="d-flex gap-1 ms-2 border-start ps-2">
                                    <button type="button"
                                        class="btn btn-sm bg-white rounded-circle d-flex align-items-center justify-content-center btn-edit-tour"
                                        style="width: 28px; height: 28px; border: 1.2px solid #3b82f6; color: #3b82f6; transition: all 0.2s;"
                                        data-bs-toggle="modal" data-bs-target="#editTourModal"
                                        data-tour-b64="{{ base64_encode(json_encode($tour)) }}"
                                        data-url="{{ route('admin.tours.update', $tour->id ?? 0) }}">
                                        <i class="fas fa-pencil-alt" style="font-size: 0.7rem;"></i>
                                    </button>
                                    <form action="{{ route('admin.tours.destroy', $tour->id ?? 0) }}" method="POST"
                                        class="d-inline delete-tour-form"> @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteTour(this)"
                                            class="btn btn-sm bg-white rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 28px; height: 28px; border: 1.2px solid #ef4444; color: #ef4444; transition: all 0.2s;">
                                            <i class="fas fa-trash-alt" style="font-size: 0.7rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="py-5 text-center text-muted">
                            <i class="fas fa-box-open fa-3x mb-3 text-secondary opacity-50"></i>
                            <h6 class="fw-bold">Chưa có dữ liệu tour</h6>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($tours) && method_exists($tours, 'links'))
        <div class="px-4 py-3 border-top bg-light text-end rounded-bottom-4 mt-3">
            {{ $tours->appends(['tab' => 'tours', 'search' => request('search')])->links() }}
        </div>
    @endif
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        transform: translateY(-2px);
    }

    .bg-purple {
        background-color: #6f42c1;
    }

    .text-purple {
        color: #6f42c1;
    }

    .border-purple {
        border-color: #6f42c1;
    }
</style>



<!-- Modal Sửa Tour -->
<div class="modal fade" id="editTourModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 600px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background-color: #3b82f6;">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fas fa-edit"></i>
                    Sửa Tour
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form action="#" method="POST" id="editTourForm" x-data="editTourForm()">
                    @csrf
                    @method('PUT')
                    <!-- Row 1 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">MÃ TOUR <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="tour_code" id="edit_tour_code"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: JP-2405" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">LOẠI TOUR <span
                                    class="text-danger">*</span></label>
                            <select name="type" id="edit_type" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;" required>
                                <option value="{{ \App\Models\Tour::TYPE_DOMESTIC }}">Trong nước</option>
                                <option value="{{ \App\Models\Tour::TYPE_OUTBOUND }}">Nước ngoài</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                            style="font-size: 0.8rem; color: #64748b !important;">TÊN TOUR <span
                                class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" required
                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Hàn Quốc Mùa Thu"
                            required style="border: 1px solid #e2e8f0;">
                    </div>

                    <!-- Row 3 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NGÀY KHỞI HÀNH <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="departure_date" id="edit_departure_date" required
                                class="form-control rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">THỜI LƯỢNG <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="duration" id="edit_duration"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: 5N4Đ" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">ĐIỂM ĐẾN <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="destination" id="edit_destination"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Seoul" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ CHỖ TỐI ĐA <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="max_participants" id="edit_max_participants"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="Vd: 30" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">TRẠNG THÁI <span
                                    class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;" required>
                                @foreach(\App\Models\Tour::getStatuses() as $val => $lbl)
                                    <option value="{{ $val }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row 3.5 (Deposits & Required Deposit) -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <!-- Required Deposit Amount (refund_amount) Container for Edit Tour -->
                            <div id="edit_tour_refund_container">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">KHOẢN CỌC PHẢI ĐÓNG</label>
                                <div class="input-group">
                                    <input type="text" id="edit_tour_refund_amount_display"
                                        class="form-control rounded-3 py-2 px-3 fw-bold text-dark" placeholder="VD: 1,000,000"
                                        style="border: 1px solid #e2e8f0;">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="refund_amount" id="edit_tour_refund_amount" value="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Deposit Amount (deposit_amount) Container for Edit Tour -->
                            <div>
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">TỔNG CỌC ĐÃ ĐÓNG (TỰ ĐỘNG TÍNH)</label>
                                <div class="input-group">
                                    <input type="text" id="edit_tour_deposit_amount_display"
                                        class="form-control rounded-3 py-2 px-3 fw-bold text-secondary bg-light" readonly
                                        placeholder="0" style="border: 1px solid #e2e8f0;">
                                    <span class="input-group-text fw-bold text-muted bg-light">VNĐ</span>
                                </div>
                                <input type="hidden" name="deposit_amount" id="edit_tour_deposit_amount" value="">
                            </div>
                        </div>
                    </div>


                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">CÁN BỘ PHỤ TRÁCH</label>
                            <select name="in_charge_id" id="edit_in_charge_id" class="form-select rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                                <option value="">-- Chọn cán bộ phụ trách --</option>
                                @foreach($users ?? [] as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code ?? 'Chưa có mã' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NHÂN VIÊN TƯ VẤN</label>
                            <select name="consultant_id" id="edit_consultant_id" class="form-select rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                                <option value="">-- Chọn nhân viên tư vấn --</option>
                                @foreach($users ?? [] as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code ?? 'Chưa có mã' }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row 4 (Tour Box) -->
                    <div class="border rounded-4 p-4 mb-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ TOUR <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="price"
                                        @input="formatInputAmount($event, 'price')" placeholder="Vd: 3,000,000"
                                        required>
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="price" :value="raw_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ TRÊN WEBSITE <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="web_price"
                                        @input="formatInputAmount($event, 'web_price')" placeholder="Vd: 3,000,000"
                                        required>
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="web_price" :value="raw_web_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ KHUYẾN MÃI TRÊN
                                    WEBSITE <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="web_promotional_price"
                                        @input="formatInputAmount($event, 'web_promotional_price')"
                                        placeholder="Vd: 2,500,000" required>
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="web_promotional_price" :value="raw_web_promotional_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ TRẺ EM (%)</label>
                                <div class="input-group">
                                    <input type="number" name="children_price" id="edit_children_price" class="form-control"
                                        min="0" max="100" placeholder="Vd: 75">
                                    <span class="input-group-text fw-bold text-muted">%</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ EM BÉ (%)</label>
                                <div class="input-group">
                                    <input type="number" name="baby_price" id="edit_baby_price" class="form-control"
                                        min="0" max="100" placeholder="Vd: 30">
                                    <span class="input-group-text fw-bold text-muted">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">GIÁ BAO GỒM</label>
                            <textarea name="price_includes" id="edit_price_includes" class="form-control rounded-3 py-2 px-3 fw-medium"
                                rows="4" placeholder="Nhập các chi phí đã bao gồm trong tour..."
                                style="border: 1px solid #e2e8f0; resize: none;"></textarea>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">GIÁ KHÔNG BAO GỒM</label>
                            <textarea name="price_excludes" id="edit_price_excludes" class="form-control rounded-3 py-2 px-3 fw-medium"
                                rows="4" placeholder="Nhập các chi phí tự túc, không bao gồm..."
                                style="border: 1px solid #e2e8f0; resize: none;"></textarea>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">CHÍNH SÁCH TRẺ EM</label>
                            <textarea name="child_policy" id="edit_child_policy" class="form-control rounded-3 py-2 px-3 fw-medium"
                                rows="4" placeholder="Nhập quy định về độ tuổi và giá vé cho trẻ em..."
                                style="border: 1px solid #e2e8f0; resize: none;"></textarea>
                        </div>
                    </div>

                    <div class="mt-4 border-top pt-3">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-map-marked-alt me-1"></i> LỘ TRÌNH TOUR
                        </label>

                        <div id="edit-itinerary-wrapper">
                            <!-- Dynamic itinerary injected here -->
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-sm mt-2 w-100"
                            id="edit-add-itinerary">
                            <i class="fas fa-plus-circle me-1"></i> Thêm mục lộ trình
                        </button>
                    </div>

                    <!-- Lịch sử cọc (Cọc đã đóng) -->
                    <div class="mt-4 border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-info mb-0">
                                <i class="fas fa-wallet me-1"></i> DANH SÁCH LẦN CỌC (CỌC ĐÃ ĐÓNG)
                            </label>
                            <div id="edit_tour_remaining_deposit_wrapper" style="display: none;">
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-3 px-3 py-1.5" style="font-size: 0.85rem;">
                                    Còn phải cọc: <strong id="edit_tour_remaining_deposit_val">0đ</strong>
                                </span>
                            </div>
                        </div>
                        <div id="edit-deposit-wrapper">
                            <!-- Dynamic deposit items injected here -->
                        </div>
                        <button type="button" class="btn btn-outline-info btn-sm mt-2 w-100" id="edit-add-deposit">
                            <i class="fas fa-plus-circle me-1"></i> Thêm lần cọc
                        </button>
                    </div>

                    <!-- Lịch sử thanh toán (Đã thanh toán) -->
                    <div class="mt-4 border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-success mb-0">
                                <i class="fas fa-money-bill-wave me-1"></i> DANH SÁCH LẦN THANH TOÁN (ĐÃ THANH TOÁN)
                            </label>
                            <div id="edit_tour_remaining_payment_wrapper" style="display: none;">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-3 px-3 py-1.5" style="font-size: 0.85rem;">
                                    Còn phải thanh toán: <strong id="edit_tour_remaining_payment_val">0đ</strong>
                                </span>
                            </div>
                        </div>
                        <div id="edit-payment-wrapper">
                            <!-- Dynamic payment items injected here -->
                        </div>
                        <button type="button" class="btn btn-outline-success btn-sm mt-2 w-100" id="edit-add-payment">
                            <i class="fas fa-plus-circle me-1"></i> Thêm lần thanh toán
                        </button>
                    </div>

                    <!-- Footer -->
                    <div class="d-flex justify-content-end gap-3 pt-3 border-top mt-5">
                        <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal"
                            style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                        <button type="button" onclick="submitEditTourForm()" class="btn text-white fw-bold rounded-3 px-4 py-2 shadow-none"
                            style="background-color: #3b82f6; font-size: 0.95rem;">Cập Nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- tour_customer modal --}}
<div class="modal fade" id="tourCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 600px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background-color: #3b82f6;">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fas fa-users"></i>
                    Thông Tin Đoàn Khách
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                <form id="tourCustomerForm" action="{{ route('admin.tour-customers.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tour_id" id="modal_tour_id">

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">TÊN NGƯỜI ĐẶT <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="modal_name"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Nguyễn Văn A"
                                required style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ ĐIỆN THOẠI <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="phone" id="modal_phone"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="0905xxxxxx" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">TRẠNG THÁI <span
                                    class="text-danger">*</span></label>
                            <select name="status" id="modal_status" class="form-select rounded-3 py-2 px-3 fw-medium" required style="border: 1px solid #e2e8f0;">
                                <option value="chưa liên hệ">Chưa liên hệ</option>
                                <option value="chưa thanh toán">Chưa thanh toán</option>
                                <option value="đã cọc">Đã cọc</option>
                                <option value="đã thanh toán">Đã thanh toán</option>
                                <option value="không thanh toán">Không thanh toán</option>
                                <option value="hủy">Hủy</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ CCCD (NẾU CÓ)</label>
                            <input type="text" name="id_card" id="modal_id_card"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="Nhập số căn cước công dân"
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="mb-4" id="modal_deposit_amount_container" style="display: none;">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                            style="font-size: 0.8rem; color: #64748b !important;">SỐ TIỀN CỌC <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" id="modal_deposit_amount_display"
                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" placeholder="VD: 1,000,000"
                                style="border: 1px solid #e2e8f0;">
                            <span class="input-group-text fw-bold text-muted">VNĐ</span>
                        </div>
                        <input type="hidden" name="deposit_amount" id="modal_deposit_amount" value="">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                            style="font-size: 0.8rem;">
                            ĐIỂM ĐÓN / ĐỊA CHỈ <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="pickup_location" id="modal_pickup_location"
                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: sân bay Tân Sơn Nhất"
                            required style="border: 1px solid #e2e8f0;">
                    </div>


                    <div class="border rounded-4 p-4 mb-2"
                        style="background-color: #f8fafc; border-style: dashed !important;">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">NGƯỜI LỚN <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="adult_count" id="modal_adult_count"
                                    class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="1"
                                    value="1" required style="border: 1px solid #e2e8f0;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">TRẺ EM</label>
                                <input type="number" name="child_count" id="modal_child_count"
                                    class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="0"
                                    value="0" style="border: 1px solid #e2e8f0;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">TRẺ EM DƯỚI 5 TUỔI</label>
                                <input type="number" name="infant_count" id="modal_infant_count"
                                    class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="0"
                                    value="0" style="border: 1px solid #e2e8f0;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 pt-3 border-top mt-4">
                        <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal"
                            style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                        <button type="submit" class="btn text-white fw-bold rounded-3 px-4 py-2 shadow-none"
                            style="background-color: #3b82f6; font-size: 0.95rem;">Lưu Thông Tin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- tour_costs modal --}}
<div class="modal fade" id="tourCostsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fas fa-coins"></i>
                    Quản Lý Chi Phí Tour: <span id="costs_modal_tour_name" class="fw-normal"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                <form id="tourCostsForm" action="" method="POST">
                    @csrf
                    <input type="hidden" name="tour_id" id="costs_modal_tour_id">

                    <!-- Tour Commission Settings (Added) -->
                    <div class="row mb-4 align-items-center bg-light p-3 rounded-3 border">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-0" style="font-size: 0.85rem;">Hoa hồng của Tour (%)</label>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" name="commission_percent" id="costs_modal_commission_percent" class="form-control fw-bold text-primary" min="0" max="100" placeholder="Vd: 5.00" onkeyup="updateGrandTotalCosts()" onchange="updateGrandTotalCosts()">
                                <span class="input-group-text fw-bold text-muted">%</span>
                            </div>
                        </div>
                        <div class="col-md-5 text-end small text-muted">
                            Tính trên Doanh thu Tour: <span id="costs_modal_revenue_display" class="fw-bold text-dark">0đ</span>
                        </div>
                    </div>

                    <!-- Custom Tab navigation -->
                    <ul class="nav nav-tabs mb-4" id="costTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold text-dark border-0 border-bottom border-primary border-2 px-4 py-2" id="mgmt-tab" data-bs-toggle="tab" data-bs-target="#mgmt-pane" type="button" role="tab" aria-selected="true" style="background: transparent;">
                                <i class="fas fa-tasks me-2 text-primary"></i> Chi phí quản lý
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold text-dark border-0 px-4 py-2" id="service-tab" data-bs-toggle="tab" data-bs-target="#service-pane" type="button" role="tab" aria-selected="false" style="background: transparent;">
                                <i class="fas fa-hand-holding-usd me-2 text-success"></i> Chi phí dịch vụ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold text-dark border-0 px-4 py-2" id="material-tab" data-bs-toggle="tab" data-bs-target="#material-pane" type="button" role="tab" aria-selected="false" style="background: transparent;">
                                <i class="fas fa-boxes me-2 text-warning"></i> Chi phí vật tư (Đã xuất)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="costTabsContent">
                        <!-- Management Costs Pane -->
                        <div class="tab-pane fade show active" id="mgmt-pane" role="tabpanel" aria-labelledby="mgmt-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-secondary">Danh sách chi phí quản lý</h6>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-none border-0" style="background-color: #3b82f6;" onclick="addManagementCostRow()">
                                    <i class="fas fa-plus me-1"></i> Thêm dòng
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="mgmt-costs-table">
                                    <thead class="table-light text-secondary text-uppercase fw-bold" style="font-size: 0.8rem;">
                                        <tr>
                                            <th>Tên chi phí <span class="text-danger">*</span></th>
                                            <th style="width: 130px;">% Doanh thu</th>
                                            <th style="width: 200px;">Số tiền (đ) <span class="text-danger">*</span></th>
                                            <th style="width: 80px;" class="text-center">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="mgmt-costs-tbody">
                                        <!-- Dynamic Rows -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Service Costs Pane -->
                        <div class="tab-pane fade" id="service-pane" role="tabpanel" aria-labelledby="service-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-secondary">Danh sách chi phí dịch vụ</h6>
                                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 shadow-none border-0" style="background-color: #10b981;" onclick="addServiceCostRow()">
                                    <i class="fas fa-plus me-1"></i> Thêm dòng
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="service-costs-table">
                                    <thead class="table-light text-secondary text-uppercase fw-bold" style="font-size: 0.8rem;">
                                        <tr>
                                            <th>Tên dịch vụ <span class="text-danger">*</span></th>
                                            <th>Nhà cung cấp</th>
                                            <th style="width: 100px;">ĐVT</th>
                                            <th style="width: 100px;">Số lượng <span class="text-danger">*</span></th>
                                            <th style="width: 150px;">Đơn giá (đ) <span class="text-danger">*</span></th>
                                            <th style="width: 180px;">Thành tiền (đ)</th>
                                            <th style="width: 80px;" class="text-center">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="service-costs-tbody">
                                        <!-- Dynamic Rows -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Material Costs Pane -->
                        <div class="tab-pane fade" id="material-pane" role="tabpanel" aria-labelledby="material-tab">
                            <h6 class="fw-bold mb-3 text-secondary">Danh sách vật tư đã cấp phát cho Tour này</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="material-costs-table">
                                    <thead class="table-light text-secondary text-uppercase fw-bold text-center" style="font-size: 0.8rem;">
                                        <tr>
                                            <th>Tên vật tư</th>
                                            <th style="width: 100px;">Số lượng</th>
                                            <th style="width: 200px;">Đơn giá (đ)</th>
                                            <th style="width: 200px;">Thành tiền (đ)</th>
                                            <th style="width: 100px;">Thu hồi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="material-costs-tbody">
                                        <!-- Loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4 flex-wrap gap-3">
                        <div class="text-start">
                            <div class="d-flex gap-4 mb-2 flex-wrap text-muted small fw-semibold">
                                <div>CP Quản lý: <span id="mgmt_subtotal_display" class="text-dark">0đ</span></div>
                                <div>CP Dịch vụ: <span id="service_subtotal_display" class="text-dark">0đ</span></div>
                                <div>CP Vật tư: <span id="material_subtotal_display" class="text-dark">0đ</span></div>
                                <div>CP Hoa hồng: <span id="commission_subtotal_display" class="text-dark">0đ</span></div>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">TỔNG CỘNG CHI PHÍ TOUR: <span id="grand_total_costs_display" class="text-danger fw-bold ms-1" style="font-size: 1.25rem;">0đ</span></h5>
                        </div>
                        <div class="d-flex gap-3">
                            <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal" style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                            <button type="button" class="btn text-white fw-bold rounded-3 px-4 py-2" style="background-color: #d97706;" onclick="submitTourCostsForm()">Lưu thay đổi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- tour_materials modal --}}
<div class="modal fade" id="tourMaterialsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fas fa-boxes"></i>
                    Cấp Phát Vật Tư Cho Tour: <span id="materials_modal_tour_name" class="fw-normal"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                <form id="tourMaterialsForm" action="" method="POST">
                    @csrf
                    
                    {{-- Warehouse checkboxes + inline item panels --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.85rem;">Chọn kho (có thể chọn nhiều)</label>
                    </div>

                    @if(isset($warehouseDetails) && count($warehouseDetails) > 0)
                        @foreach($warehouseDetails as $wd)
                        <div class="supply-warehouse-block mb-3 border rounded-3 bg-white shadow-sm overflow-hidden">
                            {{-- Warehouse toggle header --}}
                            <div class="p-3 d-flex align-items-center gap-3" style="cursor:pointer; background-color: #f8fafc;"
                                onclick="toggleTourWarehouse({{ $wd['id'] }})">
                                <div class="form-check mb-0">
                                    <input class="form-check-input supply-warehouse-cb" type="checkbox"
                                        id="tour-wh-cb-{{ $wd['id'] }}"
                                        onchange="toggleTourWarehouse({{ $wd['id'] }})"
                                        onclick="event.stopPropagation()">
                                </div>
                                <label class="form-check-label fw-bold mb-0 flex-grow-1" for="tour-wh-cb-{{ $wd['id'] }}" style="cursor:pointer">
                                    <i class="fas fa-warehouse me-2 text-primary"></i>
                                    {{ $wd['name'] }}
                                    @if($wd['item_name'])
                                        <span class="text-muted fw-normal small ms-1">({{ $wd['item_name'] }})</span>
                                    @endif
                                </label>
                            </div>

                            {{-- Items panel (hidden until checked) --}}
                            <div class="supply-items-panel d-none border-top" id="tour-supply-panel-{{ $wd['id'] }}">
                                @if(count($wd['items']) > 0)
                                <div class="p-3">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Vật tư</th>
                                                    <th style="width:100px" class="text-center">Tồn kho</th>
                                                    <th style="width:130px" class="text-center">Số lượng phát</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($wd['items'] as $item)
                                                <tr>
                                                    <td class="fw-semibold">{{ $item['label'] }}</td>
                                                    <td class="text-center">
                                                        <span class="badge {{ $item['stock'] > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                                            {{ $item['stock'] }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input type="number"
                                                            name="warehouses[{{ $wd['id'] }}][{{ $item['key'] }}]"
                                                            class="form-control form-control-sm text-center"
                                                            min="0" max="{{ $item['stock'] }}"
                                                            value="0">
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @else
                                <div class="p-3 text-muted small">Kho này chưa có cấu hình vật tư.</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4 border rounded bg-light mb-4">
                            Chưa có danh mục kho/vật tư nào trong hệ thống.
                        </div>
                    @endif

                    <div class="mb-4 mt-3">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.85rem;">Ghi chú phiếu xuất</label>
                        <input type="text" name="content" class="form-control rounded-3 py-2" placeholder="Ghi chú phiếu phát vật tư cho Tour...">
                    </div>

                    <div class="d-flex justify-content-end gap-3 pt-3 border-top mt-4 mb-4">
                        <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal" style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                        <button type="submit" class="btn text-white fw-bold rounded-3 px-4 py-2" style="background-color: #059669;">
                            <i class="fas fa-paper-plane me-1"></i>Phát vật tư &amp; Trừ kho
                        </button>
                    </div>

                    <!-- Lịch sử phát vật tư cho Tour -->
                    <div class="border-top pt-4">
                        <h6 class="fw-bold mb-3 text-secondary d-flex align-items-center gap-2">
                            <i class="fas fa-history text-muted"></i> Lịch sử phát vật tư cho Tour
                        </h6>
                        <div id="tour-materials-history-container" class="pe-1" style="max-height: 350px; overflow-y: auto;">
                            <!-- Dynamic Content loaded via AJAX -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.tiny.cloud/1/bfc0ulvfo0qc9sk6dj9lheh9hd2c4c78t2nys85amgq72h4r/tinymce/8/tinymce.min.js"
    referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
    const tinyMceConfig = {
        height: 200,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
            'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'table', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | code',
        setup: function(editor) {
            editor.on('change', function() {
                editor.save();
            });
        }
    };

    function initTinyMCE(selector) {
        if (typeof tinymce !== 'undefined') {
            const config = Object.assign({}, tinyMceConfig, {
                selector: selector
            });
            tinymce.init(config);
        }
    }

    function initTinyMceOnLoad() {
        initTinyMCE(
            '#create_price_includes, #create_price_excludes, #create_child_policy, #edit_price_includes, #edit_price_excludes, #edit_child_policy, #create_itinerary_desc_0'
        );

        // Sửa lỗi focus trong Bootstrap Modal
        document.addEventListener('focusin', (e) => {
            if (e.target.closest(
                    ".tox-tinymce, .tox-tinymce-aux, .moxman-window, .tam-assetmanager-root") !==
                null) {
                e.stopImmediatePropagation();
            }
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTinyMceOnLoad);
    } else {
        initTinyMceOnLoad();
    }

    function createTourForm() {
        return {
            price: '',
            raw_price: '',
            web_price: '',
            raw_web_price: '',
            web_promotional_price: '',
            raw_web_promotional_price: '',


            formatInputAmount(e, field) {
                let val = e.target.value.replace(/[^\d-]/g, '');

                if (val.lastIndexOf('-') > 0) {
                    val = val.replace(/-/g, '');
                }

                let fieldName = 'raw_' + field;
                this[fieldName] = val;

                if (val && val !== '-') {
                    let numberVal = parseInt(val, 10);
                    if (!isNaN(numberVal)) {
                        this[field] = numberVal.toLocaleString('vi-VN');
                    } else {
                        this[field] = val;
                    }
                } else {
                    this[field] = val;
                    e.target.value = val;
                }
            },
        };
    }

    let currentEditingTour = null;
    function fillEditTourModal(tour, updateUrl) {
        currentEditingTour = tour;
        document.getElementById('edit_tour_code').value = tour.tour_code || '';
        document.getElementById('edit_type').value = tour.type || '{{ \App\Models\Tour::TYPE_DOMESTIC }}';
        document.getElementById('edit_name').value = tour.name || '';
        document.getElementById('edit_departure_date').value = tour.departure_date ? String(tour.departure_date)
            .substring(0, 10) : '';
        document.getElementById('edit_duration').value = tour.duration || '';

        document.getElementById('edit_destination').value = tour.destination || '';
        document.getElementById('edit_max_participants').value = tour.max_participants || '';
        
        const editStatusVal = tour.status || '{{ \App\Models\Tour::STATUS_OPEN }}';
        document.getElementById('edit_status').value = editStatusVal;

        const editDepositRaw = document.getElementById('edit_tour_deposit_amount');
        const editDepositDisplay = document.getElementById('edit_tour_deposit_amount_display');
        const editRefundRaw = document.getElementById('edit_tour_refund_amount');
        const editRefundDisplay = document.getElementById('edit_tour_refund_amount_display');

        let depAmt = tour.deposit_amount ? parseInt(tour.deposit_amount, 10) : 0;
        if (editDepositRaw) editDepositRaw.value = depAmt || '';
        if (editDepositDisplay) editDepositDisplay.value = depAmt ? depAmt.toLocaleString('vi-VN') : '0';

        let refAmt = tour.refund_amount ? parseInt(tour.refund_amount, 10) : 0;
        if (editRefundRaw) editRefundRaw.value = refAmt || '';
        if (editRefundDisplay) editRefundDisplay.value = refAmt ? refAmt.toLocaleString('vi-VN') : '';

        // Clear previous deposit & payment wrappers
        document.getElementById('edit-deposit-wrapper').innerHTML = '';
        document.getElementById('edit-payment-wrapper').innerHTML = '';
        editDepositIndex = 0;
        editPaymentIndex = 0;

        // Parse and fill deposit_payments
        let depositPayments = [];
        if (tour.deposit_payments) {
            try {
                depositPayments = typeof tour.deposit_payments === 'string' 
                    ? JSON.parse(tour.deposit_payments) 
                    : tour.deposit_payments;
            } catch (e) {
                console.error("Error parsing deposit_payments", e);
            }
        }
        if (Array.isArray(depositPayments)) {
            depositPayments.forEach(item => {
                addDepositRow(item);
            });
        }

        // Parse and fill payment_payments
        let paymentPayments = [];
        if (tour.payment_payments) {
            try {
                paymentPayments = typeof tour.payment_payments === 'string' 
                    ? JSON.parse(tour.payment_payments) 
                    : tour.payment_payments;
            } catch (e) {
                console.error("Error parsing payment_payments", e);
            }
        }
        if (Array.isArray(paymentPayments)) {
            paymentPayments.forEach(item => {
                addPaymentRow(item);
            });
        }

        if (document.getElementById('edit_in_charge_id')) {
            const editInChargeSelect = document.getElementById('edit_in_charge_id');
            if (editInChargeSelect.tomselect) {
                editInChargeSelect.tomselect.setValue(tour.in_charge_id || '');
            } else {
                editInChargeSelect.value = tour.in_charge_id || '';
            }
        }
        if (document.getElementById('edit_consultant_id')) {
            const editConsultantSelect = document.getElementById('edit_consultant_id');
            if (editConsultantSelect.tomselect) {
                editConsultantSelect.tomselect.setValue(tour.consultant_id || '');
            } else {
                editConsultantSelect.value = tour.consultant_id || '';
            }
        }
        
        if (document.getElementById('edit_children_price')) {
            document.getElementById('edit_children_price').value = tour.children_price || '';
        }
        if (document.getElementById('edit_baby_price')) {
            document.getElementById('edit_baby_price').value = tour.baby_price || '';
        }
        document.getElementById('edit_price_includes').value = tour.price_includes || '';
        if (typeof tinymce !== 'undefined' && tinymce.get('edit_price_includes')) {
            tinymce.get('edit_price_includes').setContent(tour.price_includes || '');
        }

        document.getElementById('edit_price_excludes').value = tour.price_excludes || '';
        if (typeof tinymce !== 'undefined' && tinymce.get('edit_price_excludes')) {
            tinymce.get('edit_price_excludes').setContent(tour.price_excludes || '');
        }

        document.getElementById('edit_child_policy').value = tour.child_policy || '';
        if (typeof tinymce !== 'undefined' && tinymce.get('edit_child_policy')) {
            tinymce.get('edit_child_policy').setContent(tour.child_policy || '');
        }

        document.getElementById('editTourForm').action = updateUrl;

        const wrapper = document.getElementById('edit-itinerary-wrapper');
        wrapper.querySelectorAll('textarea').forEach(ta => {
            if (ta.id && typeof tinymce !== 'undefined') tinymce.remove(`#${ta.id}`);
        });
        wrapper.innerHTML = '';
        editItineraryIndex = 0;

        if (tour.itineraries && tour.itineraries.length > 0) {
            tour.itineraries.forEach(item => {
                const html = `
                <div class="itinerary-item bg-light p-3 rounded-3 mb-2 border position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-2 edit-remove-itinerary"></button>
                    <div class="row g-3">
                        <div class="col-12">
                            <input type="text" name="itineraries[${editItineraryIndex}][title]" class="form-control form-control-sm" placeholder="Tiêu đề" value="${escapeHtml(item.title || '')}">
                        </div>
                        <div class="col-12">
                            <textarea id="edit_itinerary_desc_${editItineraryIndex}" name="itineraries[${editItineraryIndex}][description]" class="form-control form-control-sm" rows="1" placeholder="Mô tả...">${escapeHtml(item.description || '')}</textarea>
                        </div>
                    </div>
                </div>
                `;
                wrapper.insertAdjacentHTML('beforeend', html);
                let currentId = `edit_itinerary_desc_${editItineraryIndex}`;
                setTimeout(() => {
                    initTinyMCE(`#${currentId}`);
                }, 50);
                editItineraryIndex++;
            });
        }

        window.dispatchEvent(new CustomEvent('fill-tour-data', {
            detail: tour
        }));
        setTimeout(updateRemainingAmounts, 100);
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function editTourForm() {
        return {
            price: '',
            raw_price: '',
            web_price: '',
            raw_web_price: '',
            web_promotional_price: '',
            raw_web_promotional_price: '',

            init() {
                window.addEventListener('fill-tour-data', (e) => {
                    const data = e.detail;
                    this.raw_price = data.price || '';
                    if (data.price !== null && data.price !== undefined) {
                        this.price = Number(data.price).toLocaleString('vi-VN');
                    } else {
                        this.price = '';
                    }

                    this.raw_web_price = data.web_price || '';
                    if (data.web_price !== null && data.web_price !== undefined) {
                        this.web_price = Number(data.web_price).toLocaleString('vi-VN');
                    } else {
                        this.web_price = '';
                    }

                    this.raw_web_promotional_price = data.web_promotional_price || '';
                    if (data.web_promotional_price !== null && data.web_promotional_price !== undefined) {
                        this.web_promotional_price = Number(data.web_promotional_price).toLocaleString('vi-VN');
                    } else {
                        this.web_promotional_price = '';
                    }
                });
            },

            formatInputAmount(e, field) {
                let val = e.target.value.replace(/[^\d-]/g, '');
                if (val.lastIndexOf('-') > 0) {
                    val = val.replace(/-/g, '');
                }
                let fieldName = 'raw_' + field;
                this[fieldName] = val;

                if (val && val !== '-') {
                    let numberVal = parseInt(val, 10);
                    if (!isNaN(numberVal)) {
                        this[field] = numberVal.toLocaleString('vi-VN');
                    } else {
                        this[field] = val;
                    }
                } else {
                    this[field] = val;
                    e.target.value = val;
                }
            },
        };
    }

    function confirmDeleteTour(button) {
        const form = button.closest('.delete-tour-form');

        Swal.fire({
            title: 'Xoá tour này?',
            html: `<p class="text-muted mb-0">Hành động này <strong class="text-danger">không thể hoàn tác!</strong></p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xoá ngay',
            cancelButtonText: 'Hủy',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.showLoading();
                form.submit();
            }
        });
    }

    function initTourTabListeners() {
        // Event delegation for btn-edit-tour click
        document.addEventListener('click', function(e) {
            const button = e.target.closest('.btn-edit-tour');
            if (button) {
                try {
                    let tourB64 = button.getAttribute('data-tour-b64');
                    let jsonString = atob(tourB64);
                    // Handle unicode properly from decode
                    let utf8String = decodeURIComponent(escape(jsonString));
                    let tour = JSON.parse(utf8String);
                    let url = button.getAttribute('data-url');
                    fillEditTourModal(tour, url);
                } catch (err) {
                    console.error("Lỗi khi giải mã hoặc parse dữ liệu tour:", err);
                }
            }
        });

        // Event delegation for dblclick on tour-row
        document.addEventListener('dblclick', function(e) {
            const row = e.target.closest('.tour-row');
            if (row && !e.target.closest('button') && !e.target.closest('a') && !e.target.closest('select') && !e.target.closest('input')) {
                try {
                    let tourB64 = row.getAttribute('data-tour-b64');
                    let jsonString = atob(tourB64);
                    let utf8String = decodeURIComponent(escape(jsonString));
                    let tour = JSON.parse(utf8String);
                    showTourViewModal(tour);
                } catch (err) {
                    console.error("Lỗi khi giải mã hoặc parse dữ liệu xem chi tiết tour:", err);
                }
            }
        });

        // Event delegation for edit-add-deposit and edit-add-payment
        document.addEventListener('click', function(e) {
            if (e.target.closest('#edit-add-deposit')) {
                addDepositRow();
            }
            if (e.target.closest('#edit-add-payment')) {
                addPaymentRow();
            }
        });

        // Deposit amount listeners
        const modalStatus = document.getElementById('modal_status');
        const modalDepositContainer = document.getElementById('modal_deposit_amount_container');
        const modalDepositRaw = document.getElementById('modal_deposit_amount');
        const modalDepositDisplay = document.getElementById('modal_deposit_amount_display');

        if (modalStatus && modalDepositContainer) {
            modalStatus.addEventListener('change', function() {
                if (this.value === 'đã cọc') {
                    modalDepositContainer.style.display = 'block';
                } else {
                    modalDepositContainer.style.display = 'none';
                    modalDepositRaw.value = '';
                    modalDepositDisplay.value = '';
                }
            });
        }

        if (modalDepositDisplay) {
            modalDepositDisplay.addEventListener('input', function() {
                let val = this.value.replace(/[^\d]/g, '');
                let numericVal = parseInt(val, 10) || 0;
                if (val === '') {
                    this.value = '';
                    modalDepositRaw.value = '';
                } else {
                    this.value = numericVal.toLocaleString('vi-VN');
                    modalDepositRaw.value = numericVal;
                }
            });
        }

        // Deposit amount listeners for edit tour
        const editDepositRaw = document.getElementById('edit_tour_deposit_amount');
        const editDepositDisplay = document.getElementById('edit_tour_deposit_amount_display');
        const editRefundRaw = document.getElementById('edit_tour_refund_amount');
        const editRefundDisplay = document.getElementById('edit_tour_refund_amount_display');

        if (editRefundDisplay) {
            editRefundDisplay.addEventListener('input', function() {
                let val = this.value.replace(/[^\d]/g, '');
                let numericVal = parseInt(val, 10) || 0;
                if (val === '') {
                    this.value = '';
                    editRefundRaw.value = '';
                } else {
                    this.value = numericVal.toLocaleString('vi-VN');
                    editRefundRaw.value = numericVal;
                }
            });
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTourTabListeners);
    } else {
        initTourTabListeners();
    }

    let itineraryIndex = 1;
    const btnAdd = document.getElementById('add-itinerary');

    if (btnAdd) {
        btnAdd.addEventListener('click', function() {
            const wrapper = document.getElementById('itinerary-wrapper');
            const html = `
            <div class="itinerary-item bg-light p-3 rounded-3 mb-2 border position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-itinerary"></button>
                <div class="row g-3">
                    <div class="col-12">
                        <input type="text" name="itineraries[${itineraryIndex}][title]" class="form-control form-control-sm" placeholder="Tiêu đề">
                    </div>
                    <div class="col-12">
                        <textarea id="create_itinerary_desc_${itineraryIndex}" name="itineraries[${itineraryIndex}][description]" class="form-control form-control-sm" rows="1" placeholder="Mô tả..."></textarea>
                    </div>
                </div>
            </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', html);
            let currentId = `create_itinerary_desc_${itineraryIndex}`;
            setTimeout(() => {
                initTinyMCE(`#${currentId}`);
            }, 50);
            itineraryIndex++;
        });
    }

    const wrapper = document.getElementById('itinerary-wrapper');
    if (wrapper) {
        wrapper.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-itinerary')) {
                const item = e.target.closest('.itinerary-item');
                const ta = item.querySelector('textarea');
                if (ta && ta.id && typeof tinymce !== 'undefined') tinymce.remove(`#${ta.id}`);
                item.remove();
            }
        });
    }

    let editItineraryIndex = 0;
    const btnEditAdd = document.getElementById('edit-add-itinerary');

    if (btnEditAdd) {
        btnEditAdd.addEventListener('click', function() {
            const wrapper = document.getElementById('edit-itinerary-wrapper');
            const html = `
            <div class="itinerary-item bg-light p-3 rounded-3 mb-2 border position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2 edit-remove-itinerary"></button>
                <div class="row g-3">
                    <div class="col-12">
                        <input type="text" name="itineraries[${editItineraryIndex}][title]" class="form-control form-control-sm" placeholder="Tiêu đề">
                    </div>
                    <div class="col-12">
                        <textarea id="edit_itinerary_desc_${editItineraryIndex}" name="itineraries[${editItineraryIndex}][description]" class="form-control form-control-sm" rows="1" placeholder="Mô tả..."></textarea>
                    </div>
                </div>
            </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', html);
            let currentId = `edit_itinerary_desc_${editItineraryIndex}`;
            setTimeout(() => {
                initTinyMCE(`#${currentId}`);
            }, 50);
            editItineraryIndex++;
        });
    }

    const editWrapper = document.getElementById('edit-itinerary-wrapper');
    if (editWrapper) {
        editWrapper.addEventListener('click', function(e) {
            if (e.target.classList.contains('edit-remove-itinerary')) {
                const item = e.target.closest('.itinerary-item');
                const ta = item.querySelector('textarea');
                if (ta && ta.id && typeof tinymce !== 'undefined') tinymce.remove(`#${ta.id}`);
                item.remove();
            }
        });
    }

    //count curent seat 
    let currentTourMax = 0;
    let currentTourTotal = 0;

    function openTourCustomerModal(tourId, groupData, max, total) {
        currentTourMax = max;
        currentTourTotal = total;
        document.getElementById('modal_tour_id').value = tourId;
        if (groupData) {
            document.getElementById('modal_name').value = groupData.name;
            document.getElementById('modal_phone').value = groupData.phone;
            document.getElementById('modal_id_card').value = groupData.id_card || '';
            document.getElementById('modal_adult_count').value = groupData.adult_count;
            document.getElementById('modal_child_count').value = groupData.child_count;
            document.getElementById('modal_status').value = groupData.status || 'chưa liên hệ';
        } else {
            document.getElementById('tourCustomerForm').reset();
            document.getElementById('modal_tour_id').value = tourId;
            document.getElementById('modal_adult_count').value = 1;
            document.getElementById('modal_child_count').value = 0;
        }

        // Toggle container visibility based on status
        const statusVal = document.getElementById('modal_status').value;
        const depositContainer = document.getElementById('modal_deposit_amount_container');
        const depositRaw = document.getElementById('modal_deposit_amount');
        const depositDisplay = document.getElementById('modal_deposit_amount_display');
        if (statusVal === 'đã cọc') {
            depositContainer.style.display = 'block';
            const amount = parseFloat(groupData?.deposit_amount) || 0;
            depositRaw.value = amount || '';
            depositDisplay.value = amount ? amount.toLocaleString('vi-VN') : '';
        } else {
            depositContainer.style.display = 'none';
            depositRaw.value = '';
            depositDisplay.value = '';
        }

        var myModal = new bootstrap.Modal(document.getElementById('tourCustomerModal'));
        myModal.show();
    }
    // Validation before Submit tourCustomerForm
    const customerForm = document.getElementById('tourCustomerForm');
    if (customerForm) {
        customerForm.addEventListener('submit', function(e) {
            const adults = parseInt(document.getElementById('modal_adult_count').value) || 0;
            const children = parseInt(document.getElementById('modal_child_count').value) || 0;
            const infants = parseInt(document.getElementById('modal_infant_count').value) || 0;

            const newTotal = adults + children + infants;
            const available = currentTourMax - currentTourTotal;

            if (newTotal > available) {
                e.preventDefault();

                Toast.fire({
                    icon: 'error',
                    title: 'Không đủ chỗ!',
                    text: `Tour chỉ còn ${available} chỗ, bạn đang đặt ${newTotal} người.`
                });
            }
        });
    }

    // --- Tour Warehouses / Materials Logic ---
    function toggleTourWarehouse(id) {
        var cb = document.getElementById('tour-wh-cb-' + id);
        var panel = document.getElementById('tour-supply-panel-' + id);
        if (!cb || !panel) return;
        if (panel.classList.contains('d-none') && !cb.checked) {
            cb.checked = true;
        }
        panel.classList.toggle('d-none', !cb.checked);
    }

    function openTourMaterialsModal(tourId, tourName) {
        document.getElementById('materials_modal_tour_name').textContent = tourName;
        const form = document.getElementById('tourMaterialsForm');
        form.reset();
        form.action = `/admin/tours/${tourId}/materials`;

        // Reset all warehouse checkbox & panels
        document.querySelectorAll('.supply-warehouse-cb').forEach(cb => {
            cb.checked = false;
        });
        document.querySelectorAll('.supply-items-panel').forEach(panel => {
            panel.classList.add('d-none');
        });

        // Load and render supply history for this Tour
        const historyContainer = document.getElementById('tour-materials-history-container');
        historyContainer.innerHTML = '<div class="text-center py-3 text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Đang tải lịch sử...</div>';

        fetch(`/admin/tours/${tourId}/costs-data`)
            .then(res => res.json())
            .then(data => {
                historyContainer.innerHTML = '';
                if (!data.material_costs || data.material_costs.length === 0) {
                    historyContainer.innerHTML = `
                        <div class="text-center text-muted py-4 border rounded bg-light">
                            <i class="fas fa-box-open fa-2x mb-2 text-secondary d-block text-opacity-50"></i>
                            Chưa có lịch sử phát vật tư.
                        </div>`;
                    return;
                }

                // Group by batch_id
                let grouped = {};
                data.material_costs.forEach(mc => {
                    let key = mc.batch_id || ('solo_' + mc.warehouse_record_id);
                    if (!grouped[key]) grouped[key] = [];
                    grouped[key].push(mc);
                });

                Object.keys(grouped).forEach(batchKey => {
                    const batchRecords = grouped[batchKey];
                    const first = batchRecords[0];
                    const isBatch = !batchKey.startsWith('solo_');
                    const printUrl = isBatch 
                        ? `/admin/tours/${tourId}/materials/batch/${batchKey}/print`
                        : `/admin/warehouses/${first.warehouse_id}/records/${first.warehouse_record_id}/print`;

                    const batchDiv = document.createElement('div');
                    batchDiv.className = 'border rounded-3 p-3 mb-3 bg-white shadow-sm';

                    let contentHtml = `
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div class="flex-grow-1">
                                <div class="small text-muted mb-2">
                                    <i class="fas fa-calendar me-1"></i>${first.date}
                                    &nbsp;&bull;&nbsp;
                                    <i class="fas fa-user me-1"></i>Phát bởi: ${first.exporter || 'N/A'}
                                    ${first.content ? `&nbsp;&bull;&nbsp; ${first.content}` : ''}
                                </div>
                    `;

                    batchRecords.forEach(rec => {
                        let badgesHtml = '';
                        if (rec.out_data) {
                            Object.keys(rec.out_data).forEach(sizeKey => {
                                const qty = rec.out_data[sizeKey];
                                if (qty > 0) {
                                    const cleanLabel = sizeKey.replace('_default', '').replace('_', ' ');
                                    badgesHtml += `
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1 me-1 mb-1" style="font-size:10px">
                                            ${cleanLabel}: <strong>${qty}</strong>
                                        </span>
                                    `;
                                }
                            });
                        }

                        contentHtml += `
                            <div class="mb-2">
                                <div class="fw-semibold small text-dark">
                                    <i class="fas fa-warehouse me-1 text-primary"></i>
                                    ${rec.warehouse_name}
                                    <span class="text-muted fw-normal ms-1">— Phiếu: ${rec.voucher_no}</span>
                                </div>
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    ${badgesHtml || '<span class="text-muted small">Không có vật tư</span>'}
                                </div>
                            </div>
                        `;
                    });

                    contentHtml += `
                            </div>
                            <a href="${printUrl}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-shrink-0">
                                <i class="fas fa-print me-1"></i>In phiếu
                            </a>
                        </div>
                    `;

                    batchDiv.innerHTML = contentHtml;
                    historyContainer.appendChild(batchDiv);
                });
            })
            .catch(err => {
                console.error(err);
                historyContainer.innerHTML = '<div class="text-center py-3 text-danger">Không thể tải được lịch sử phát vật tư.</div>';
            });

        const myModal = new bootstrap.Modal(document.getElementById('tourMaterialsModal'));
        myModal.show();
    }

    // --- Tour Costs Dynamic Rows and Actions ---
    let mgmtCostIndex = 0;
    let serviceCostIndex = 0;
    let deletedMaterialCostsList = [];

    let currentTourRevenue = 0;

    function openTourCostsModal(tourId, tourName) {
        document.getElementById('costs_modal_tour_name').textContent = tourName;
        document.getElementById('costs_modal_tour_id').value = tourId;
        
        const form = document.getElementById('tourCostsForm');
        form.action = `/admin/tours/${tourId}/costs`;
        
        mgmtCostIndex = 0;
        serviceCostIndex = 0;
        deletedMaterialCostsList = [];
        
        if (document.getElementById('costs_modal_revenue_display')) {
            document.getElementById('costs_modal_revenue_display').textContent = '0đ';
        }
        if (document.getElementById('costs_modal_commission_percent')) {
            document.getElementById('costs_modal_commission_percent').value = '';
        }

        document.getElementById('mgmt-costs-tbody').innerHTML = '<tr><td colspan="3" class="text-center py-3"><i class="fas fa-spinner fa-spin me-2"></i>Đang tải dữ liệu...</td></tr>';
        document.getElementById('service-costs-tbody').innerHTML = '<tr><td colspan="7" class="text-center py-3"><i class="fas fa-spinner fa-spin me-2"></i>Đang tải dữ liệu...</td></tr>';
        document.getElementById('material-costs-tbody').innerHTML = '<tr><td colspan="6" class="text-center py-3"><i class="fas fa-spinner fa-spin me-2"></i>Đang tải dữ liệu...</td></tr>';

        const myModal = new bootstrap.Modal(document.getElementById('tourCostsModal'));
        myModal.show();

        // Fetch existing costs data via AJAX
        fetch(`/admin/tours/${tourId}/costs-data`)
            .then(res => res.json())
            .then(data => {
                currentTourRevenue = parseFloat(data.revenue) || 0;
                if (document.getElementById('costs_modal_revenue_display')) {
                    document.getElementById('costs_modal_revenue_display').textContent = currentTourRevenue.toLocaleString('vi-VN') + 'đ';
                }
                if (document.getElementById('costs_modal_commission_percent')) {
                    document.getElementById('costs_modal_commission_percent').value = data.commission_percent || '';
                }

                document.getElementById('mgmt-costs-tbody').innerHTML = '';
                document.getElementById('service-costs-tbody').innerHTML = '';
                document.getElementById('material-costs-tbody').innerHTML = '';

                // Load Management Costs
                if (data.management_costs && data.management_costs.length > 0) {
                    data.management_costs.forEach(mc => {
                        addManagementCostRow(mc);
                    });
                } else {
                    addManagementCostRow();
                }

                // Load Service Costs
                if (data.service_costs && data.service_costs.length > 0) {
                    data.service_costs.forEach(sc => {
                        addServiceCostRow(sc);
                    });
                } else {
                    addServiceCostRow();
                }

                // Load Material Costs
                if (data.material_costs && data.material_costs.length > 0) {
                    data.material_costs.forEach(mc => {
                        const outData = mc.out_data || {};
                        const pricesData = mc.prices_data || {};
                        
                        Object.keys(outData).forEach(sizeKey => {
                            const qty = outData[sizeKey];
                            if (qty > 0) {
                                const unitPrice = pricesData[sizeKey] || 0;
                                addMaterialItemRow(mc, sizeKey, qty, unitPrice);
                            }
                        });
                    });
                } else {
                    document.getElementById('material-costs-tbody').innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Chưa có vật tư nào được cấp phát cho Tour này.</td></tr>';
                }

                // Initial total costs count
                updateGrandTotalCosts();
            })
            .catch(err => {
                console.error(err);
                document.getElementById('mgmt-costs-tbody').innerHTML = '<tr><td colspan="3" class="text-center text-danger py-3">Lỗi tải dữ liệu. Vui lòng thử lại!</td></tr>';
                document.getElementById('service-costs-tbody').innerHTML = '<tr><td colspan="7" class="text-center text-danger py-3">Lỗi tải dữ liệu. Vui lòng thử lại!</td></tr>';
                document.getElementById('material-costs-tbody').innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">Lỗi tải dữ liệu. Vui lòng thử lại!</td></tr>';
            });
    }

    function addManagementCostRow(data = null) {
        const tbody = document.getElementById('mgmt-costs-tbody');
        const idVal = data ? data.id : '';
        const nameVal = data ? data.name : '';
        const priceVal = data ? parseFloat(data.total_price) : '';
        const displayVal = priceVal ? priceVal.toLocaleString('vi-VN') : '';
        const percentVal = (priceVal && currentTourRevenue > 0) ? (priceVal / currentTourRevenue * 100).toFixed(2).replace(/\.?0+$/, '') : '';

        const tr = document.createElement('tr');
        tr.className = 'mgmt-row';
        tr.innerHTML = `
            <td>
                <input type="hidden" name="management_costs[${mgmtCostIndex}][id]" value="${idVal}">
                <input type="text" name="management_costs[${mgmtCostIndex}][name]" class="form-control form-control-sm" value="${nameVal}" required placeholder="Nhập tên chi phí quản lý (VD: Chi phí điều hành, quà tặng...)">
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm text-end mgmt-percent" value="${percentVal}" placeholder="0" oninput="calculateMgmtPriceFromPercent(this)">
                    <span class="input-group-text">%</span>
                </div>
            </td>
            <td>
                <input type="text" class="form-control form-control-sm text-end mgmt-price-display" value="${displayVal}" placeholder="0" oninput="formatCostInput(this); calculateMgmtPercentFromPrice(this); updateGrandTotalCosts()">
                <input type="hidden" name="management_costs[${mgmtCostIndex}][total_price]" class="mgmt-price" value="${priceVal || 0}">
            </td>
            <td class="text-center">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    ${data && data.transaction_id ? `
                        <a href="/admin/finance/${data.transaction_id}/print" target="_blank" class="btn btn-link text-info p-0" title="In phiếu chi">
                            <i class="fas fa-print"></i>
                        </a>
                    ` : (data && data.id ? `
                        <button type="button" class="btn btn-link text-success p-0" onclick="triggerCreateTransaction(this, ${data.id}, 'management')" title="Tạo phiếu chi">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </button>
                    ` : '')}
                    <button type="button" class="btn btn-link text-danger p-0" onclick="removeCostRow(this)"><i class="fas fa-trash-alt"></i></button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
        mgmtCostIndex++;
        updateGrandTotalCosts();
    }

    function calculateMgmtPriceFromPercent(input) {
        const tr = input.closest('tr');
        const percent = parseFloat(input.value) || 0;
        const price = Math.round(currentTourRevenue * percent / 100);
        
        const priceDisplay = tr.querySelector('.mgmt-price-display');
        const priceHidden = tr.querySelector('.mgmt-price');
        
        priceDisplay.value = price ? price.toLocaleString('vi-VN') : '';
        priceHidden.value = price;
        
        updateGrandTotalCosts();
    }

    function calculateMgmtPercentFromPrice(input) {
        const tr = input.closest('tr');
        const priceStr = input.value.replace(/\./g, '').replace(/,/g, '');
        const price = parseFloat(priceStr) || 0;
        
        const percentInput = tr.querySelector('.mgmt-percent');
        const percent = (price && currentTourRevenue > 0) ? (price / currentTourRevenue * 100).toFixed(2).replace(/\.?0+$/, '') : '';
        
        percentInput.value = percent;
    }

    function addServiceCostRow(data = null) {
        const tbody = document.getElementById('service-costs-tbody');
        const idVal = data ? data.id : '';
        const nameVal = data ? data.name : '';
        const supplierVal = data ? (data.supplier || '') : '';
        const unitVal = data ? (data.unit || '') : '';
        const qtyVal = data ? data.quantity : '';
        const priceVal = data ? parseFloat(data.price) : '';
        const displayVal = priceVal ? priceVal.toLocaleString('vi-VN') : '';
        const totalVal = data ? parseFloat(data.total_price) : 0;

        const tr = document.createElement('tr');
        tr.className = 'service-row';
        tr.innerHTML = `
            <td>
                <input type="hidden" name="service_costs[${serviceCostIndex}][id]" value="${idVal}">
                <input type="text" name="service_costs[${serviceCostIndex}][name]" class="form-control form-control-sm" value="${nameVal}" required placeholder="Nhập tên dịch vụ (VD: Khách sạn, Nhà hàng...)">
            </td>
            <td>
                <input type="text" name="service_costs[${serviceCostIndex}][supplier]" class="form-control form-control-sm" value="${supplierVal}" placeholder="Nhà cung cấp">
            </td>
            <td>
                <input type="text" name="service_costs[${serviceCostIndex}][unit]" class="form-control form-control-sm" value="${unitVal}" placeholder="ĐVT (VD: Phòng, Bữa...)">
            </td>
            <td>
                <input type="number" name="service_costs[${serviceCostIndex}][quantity]" class="form-control form-control-sm text-center service-qty" value="${qtyVal}" required placeholder="1" min="1" onkeyup="calculateServiceRowTotal(this)" onchange="calculateServiceRowTotal(this)">
            </td>
            <td>
                <input type="text" class="form-control form-control-sm text-end service-price-display" value="${displayVal}" placeholder="0" oninput="formatCostInput(this)">
                <input type="hidden" name="service_costs[${serviceCostIndex}][price]" class="service-price" value="${priceVal || 0}">
            </td>
            <td>
                <input type="text" class="form-control form-control-sm text-end service-total border-0 bg-transparent fw-bold" value="${totalVal.toLocaleString()}đ" readonly>
            </td>
            <td class="text-center">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    ${data && data.transaction_id ? `
                        <a href="/admin/finance/${data.transaction_id}/print" target="_blank" class="btn btn-link text-info p-0" title="In phiếu chi">
                            <i class="fas fa-print"></i>
                        </a>
                    ` : (data && data.id ? `
                        <button type="button" class="btn btn-link text-success p-0" onclick="triggerCreateTransaction(this, ${data.id}, 'service')" title="Tạo phiếu chi">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </button>
                    ` : '')}
                    <button type="button" class="btn btn-link text-danger p-0" onclick="removeCostRow(this)"><i class="fas fa-trash-alt"></i></button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
        serviceCostIndex++;
        updateGrandTotalCosts();
    }

    function addMaterialItemRow(rec, sizeKey, qty, unitPrice) {
        const tbody = document.getElementById('material-costs-tbody');
        const cleanLabel = sizeKey.replace('_default', '').replace('_', ' ');
        const total = qty * unitPrice;
        const displayVal = unitPrice ? unitPrice.toLocaleString('vi-VN') : '';

        const tr = document.createElement('tr');
        tr.className = `material-item-row material-record-${rec.warehouse_record_id}`;
        tr.innerHTML = `
            <td>
                <span class="fw-bold text-dark">${cleanLabel}</span>
                <input type="hidden" class="material-record-id" value="${rec.warehouse_record_id}">
                <input type="hidden" class="material-cost-id" value="${rec.id}">
            </td>
            <td class="text-center fw-semibold">${qty}</td>
            <td>
                <input type="text" class="form-control form-control-sm text-end material-item-price-display" value="${displayVal}" placeholder="0" oninput="formatCostInput(this)">
                <input type="hidden" class="material-item-price" data-qty="${qty}" data-size-key="${sizeKey}" value="${unitPrice || 0}">
            </td>
            <td>
                <span class="material-item-total fw-bold text-warning">${total.toLocaleString()}đ</span>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-link text-danger p-0" title="Thu hồi phiếu" onclick="removeMaterialVoucher(${rec.warehouse_record_id}, ${rec.id})"><i class="fas fa-undo-alt"></i></button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function removeCostRow(button) {
        const tr = button.closest('tr');
        const tbody = tr.parentNode;
        tr.remove();
        if (tbody.children.length === 0) {
            if (tbody.id === 'mgmt-costs-tbody') {
                addManagementCostRow();
            } else if (tbody.id === 'service-costs-tbody') {
                addServiceCostRow();
            }
        }
        updateGrandTotalCosts();
    }

    function removeMaterialVoucher(recId, id) {
        Swal.fire({
            title: 'Thu hồi/xóa phiếu kho vật tư?',
            text: 'Bạn có chắc chắn muốn thu hồi/xóa phiếu kho vật tư này không? Thao tác này sẽ xóa toàn bộ vật tư của phiếu và cộng trả lại tồn kho sau khi bấm "Lưu thay đổi".',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const rows = document.querySelectorAll(`.material-record-${recId}`);
                rows.forEach(row => row.remove());
                deletedMaterialCostsList.push(id);

                const tbody = document.getElementById('material-costs-tbody');
                if (tbody.children.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Chưa có vật tư nào được cấp phát cho Tour này.</td></tr>';
                }
                updateGrandTotalCosts();
            }
        });
    }

    function calculateServiceRowTotal(input) {
        const tr = input.closest('tr');
        const qty = parseFloat(tr.querySelector('.service-qty').value) || 0;
        const price = parseFloat(tr.querySelector('.service-price').value) || 0;
        const totalInput = tr.querySelector('.service-total');
        if (totalInput) {
            totalInput.value = (qty * price).toLocaleString() + 'đ';
        }
        updateGrandTotalCosts();
    }

    function formatCostInput(input) {
        let val = input.value.replace(/[^\d]/g, '');
        let numericVal = parseInt(val, 10) || 0;
        
        if (val === '') {
            input.value = '';
            numericVal = 0;
        } else {
            input.value = numericVal.toLocaleString('vi-VN');
        }
        
        const tr = input.closest('tr');
        if (input.classList.contains('mgmt-price-display')) {
            tr.querySelector('.mgmt-price').value = numericVal;
        } else if (input.classList.contains('service-price-display')) {
            tr.querySelector('.service-price').value = numericVal;
            calculateServiceRowTotal(input);
        } else if (input.classList.contains('material-item-price-display')) {
            const hidden = tr.querySelector('.material-item-price');
            hidden.value = numericVal;
            calculateMaterialRowTotal(hidden);
        }
    }

    function calculateMaterialRowTotal(input) {
        const tr = input.closest('tr');
        const qty = parseFloat(input.dataset.qty) || 0;
        const price = parseFloat(input.value) || 0;
        const totalSpan = tr.querySelector('.material-item-total');
        if (totalSpan) {
            totalSpan.textContent = (qty * price).toLocaleString() + 'đ';
        }
        updateGrandTotalCosts();
    }

    function updateGrandTotalCosts() {
        let mgmtTotal = 0;
        let serviceTotal = 0;
        let materialTotal = 0;

        // Sum Management Costs
        document.querySelectorAll('#mgmt-costs-tbody .mgmt-row .mgmt-price').forEach(input => {
            mgmtTotal += parseFloat(input.value) || 0;
        });

        // Sum Service Costs
        document.querySelectorAll('#service-costs-tbody .service-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.service-qty').value) || 0;
            const price = parseFloat(row.querySelector('.service-price').value) || 0;
            serviceTotal += qty * price;
        });

        // Sum Material Costs
        document.querySelectorAll('#material-costs-tbody .material-item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.material-item-price').dataset.qty) || 0;
            const price = parseFloat(row.querySelector('.material-item-price').value) || 0;
            materialTotal += qty * price;
        });

        // Sum Commission Cost
        const commissionPercentInput = document.getElementById('costs_modal_commission_percent');
        const commissionPercent = commissionPercentInput ? (parseFloat(commissionPercentInput.value) || 0) : 0;
        const commissionTotal = currentTourRevenue * commissionPercent / 100;

        const grandTotal = mgmtTotal + serviceTotal + materialTotal + commissionTotal;

        if (document.getElementById('mgmt_subtotal_display')) {
            document.getElementById('mgmt_subtotal_display').textContent = mgmtTotal.toLocaleString() + 'đ';
        }
        if (document.getElementById('service_subtotal_display')) {
            document.getElementById('service_subtotal_display').textContent = serviceTotal.toLocaleString() + 'đ';
        }
        if (document.getElementById('material_subtotal_display')) {
            document.getElementById('material_subtotal_display').textContent = materialTotal.toLocaleString() + 'đ';
        }
        if (document.getElementById('commission_subtotal_display')) {
            document.getElementById('commission_subtotal_display').textContent = commissionTotal.toLocaleString() + 'đ';
        }

        document.getElementById('grand_total_costs_display').textContent = grandTotal.toLocaleString() + 'đ';
    }

    function submitTourCostsForm() {
        const form = document.getElementById('tourCostsForm');
        const formData = new FormData(form);
        
        const payload = {
            _token: formData.get('_token'),
            commission_percent: parseFloat(document.getElementById('costs_modal_commission_percent').value) || 0,
            management_costs: [],
            service_costs: [],
            material_costs: []
        };

        // Serialize Management Costs
        const mgmtRows = document.querySelectorAll('#mgmt-costs-tbody .mgmt-row');
        mgmtRows.forEach((row) => {
            const idVal = row.querySelector(`input[name^="management_costs"][name$="[id]"]`).value;
            const nameVal = row.querySelector(`input[name^="management_costs"][name$="[name]"]`).value;
            const priceVal = row.querySelector(`input[name^="management_costs"][name$="[total_price]"]`).value;

            if (nameVal && priceVal !== '') {
                payload.management_costs.push({
                    id: idVal ? parseInt(idVal) : null,
                    name: nameVal,
                    total_price: parseFloat(priceVal)
                });
            }
        });

        // Serialize Service Costs
        const serviceRows = document.querySelectorAll('#service-costs-tbody .service-row');
        serviceRows.forEach((row) => {
            const idVal = row.querySelector(`input[name^="service_costs"][name$="[id]"]`).value;
            const nameVal = row.querySelector(`input[name^="service_costs"][name$="[name]"]`).value;
            const supplierVal = row.querySelector(`input[name^="service_costs"][name$="[supplier]"]`).value;
            const unitVal = row.querySelector(`input[name^="service_costs"][name$="[unit]"]`).value;
            const qtyVal = row.querySelector(`input[name^="service_costs"][name$="[quantity]"]`).value;
            const priceVal = row.querySelector(`input[name^="service_costs"][name$="[price]"]`).value;

            if (nameVal && qtyVal && priceVal) {
                payload.service_costs.push({
                    id: idVal ? parseInt(idVal) : null,
                    name: nameVal,
                    supplier: supplierVal,
                    unit: unitVal || null,
                    quantity: parseInt(qtyVal),
                    price: parseFloat(priceVal)
                });
            }
        });

        // Group Material item prices by parent TourMaterialCost ID
        let materialGroups = {};
        document.querySelectorAll('#material-costs-tbody .material-item-row').forEach(row => {
            const idVal = row.querySelector('.material-cost-id').value;
            const priceInput = row.querySelector('.material-item-price');
            const sizeKey = priceInput.dataset.sizeKey;
            const priceVal = parseFloat(priceInput.value) || 0;

            if (!materialGroups[idVal]) {
                materialGroups[idVal] = {};
            }
            materialGroups[idVal][sizeKey] = priceVal;
        });

        Object.keys(materialGroups).forEach(idVal => {
            payload.material_costs.push({
                id: parseInt(idVal),
                prices: materialGroups[idVal]
            });
        });

        // Submit to Laravel route via fetch
        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': payload._token
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                Swal.fire({
                    title: 'Thành công!',
                    text: res.message,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                Swal.fire('Lỗi!', res.message || 'Có lỗi xảy ra khi lưu chi phí.', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Lỗi!', 'Lỗi kết nối máy chủ.', 'error');
        });
    }
    function submitEditTourForm() {
        const form = document.getElementById('editTourForm');
        const formData = new FormData(form);

        // Build JSON payload from FormData (static fields)
        const payload = {};
        for (const [key, value] of formData.entries()) {
            // Skip array-type keys from FormData (we'll handle them separately)
            if (key.startsWith('deposit_payments[') || key.startsWith('payment_payments[') || key.startsWith('itineraries[')) continue;
            payload[key] = value;
        }

        // Collect deposit_payments from DOM
        payload.deposit_payments = [];
        document.querySelectorAll('#edit-deposit-wrapper .deposit-item').forEach((row, idx) => {
            const idInput = row.querySelector('[name$="[id]"]');
            const amountInput = row.querySelector('.deposit-amount-raw');
            const dateInput = row.querySelector('[name$="[date]"]');
            const noteInput = row.querySelector('[name$="[note]"]');
            const txInput = row.querySelector('[name$="[transaction_id]"]');
            if (amountInput) {
                payload.deposit_payments.push({
                    id: idInput ? idInput.value : '',
                    amount: parseFloat(amountInput.value) || 0,
                    date: dateInput ? dateInput.value : '',
                    note: noteInput ? noteInput.value : '',
                    transaction_id: txInput && txInput.value ? parseInt(txInput.value) : null,
                });
            }
        });

        // Collect payment_payments from DOM
        payload.payment_payments = [];
        document.querySelectorAll('#edit-payment-wrapper .payment-item').forEach((row, idx) => {
            const idInput = row.querySelector('[name$="[id]"]');
            const amountInput = row.querySelector('.payment-amount-raw');
            const dateInput = row.querySelector('[name$="[date]"]');
            const noteInput = row.querySelector('[name$="[note]"]');
            const txInput = row.querySelector('[name$="[transaction_id]"]');
            if (amountInput) {
                payload.payment_payments.push({
                    id: idInput ? idInput.value : '',
                    amount: parseFloat(amountInput.value) || 0,
                    date: dateInput ? dateInput.value : '',
                    note: noteInput ? noteInput.value : '',
                    transaction_id: txInput && txInput.value ? parseInt(txInput.value) : null,
                });
            }
        });

        // Collect itineraries from DOM
        payload.itineraries = [];
        document.querySelectorAll('#edit-itinerary-wrapper .itinerary-item').forEach((row, idx) => {
            const titleInput = row.querySelector('[name$="[title]"]');
            const descInput = row.querySelector('textarea');
            let descVal = '';
            if (descInput) {
                if (typeof tinymce !== 'undefined' && descInput.id && tinymce.get(descInput.id)) {
                    descVal = tinymce.get(descInput.id).getContent();
                } else {
                    descVal = descInput.value;
                }
            }
            payload.itineraries.push({
                title: titleInput ? titleInput.value : '',
                description: descVal,
            });
        });

        // Override _method to PUT for Laravel method spoofing
        payload._method = 'PUT';

        // Calculate dynamically computed revenue based on payload price inputs
        const tourPrice = parseFloat(payload.price) || 0;
        const childrenPricePercent = parseFloat(document.getElementById('edit_children_price').value) || 0;
        const babyPricePercent = parseFloat(document.getElementById('edit_baby_price').value) || 0;
        
        let revenue = 0;
        const customers = (currentEditingTour && currentEditingTour.tour_customers) ? currentEditingTour.tour_customers : [];
        customers.forEach(customer => {
            const adultCount = parseInt(customer.adult_count) || 0;
            const childCount = parseInt(customer.child_count) || 0;
            const infantCount = parseInt(customer.infant_count) || 0;
            
            const adultCost = tourPrice * adultCount;
            const childCost = tourPrice * childCount * (childrenPricePercent / 100);
            const infantCost = tourPrice * infantCount * (babyPricePercent / 100);
            
            revenue += adultCost + childCost + infantCost;
        });

        // 1. "số tiền phải cọc không được quá doanh thu."
        const refundAmount = parseFloat(payload.refund_amount) || 0;
        if (refundAmount > revenue) {
            Swal.fire({
                title: 'Lỗi!',
                text: 'Số tiền cọc phải đóng (' + refundAmount.toLocaleString('vi-VN') + 'đ) không được vượt quá doanh thu của Tour (' + revenue.toLocaleString('vi-VN') + 'đ)!',
                icon: 'error'
            });
            return;
        }

        // Calculate totals
        const totalDeposited = payload.deposit_payments.reduce((sum, item) => sum + (parseFloat(item.amount) || 0), 0);
        const totalPaid = payload.payment_payments.reduce((sum, item) => sum + (parseFloat(item.amount) || 0), 0);

        // 2. "số tiền thanh toán không được lớn hơn doanh thu - số tiền đã cọc"
        if (totalPaid > (revenue - totalDeposited)) {
            const maxAllowedPaid = Math.max(0, revenue - totalDeposited);
            Swal.fire({
                title: 'Lỗi!',
                text: 'Tổng số tiền thanh toán (' + totalPaid.toLocaleString('vi-VN') + 'đ) không được lớn hơn doanh thu trừ tiền cọc (' + maxAllowedPaid.toLocaleString('vi-VN') + 'đ)!',
                icon: 'error'
            });
            return;
        }

        const submitBtn = document.querySelector('#editTourModal button[onclick="submitEditTourForm()"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang lưu...';
        }

        fetch(form.action, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': payload._token,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(res => {
            if (res.ok) {
                return res.json().catch(() => ({ success: true }));
            }
            return res.json().then(data => { throw data; });
        })
        .then(data => {
            Swal.fire({
                title: 'Thành công!',
                text: data.message || 'Cập nhật tour thành công!',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
            setTimeout(() => window.location.reload(), 1200);
        })
        .catch(err => {
            console.error('Edit tour error:', err);
            const errMsg = err.message || (err.errors ? Object.values(err.errors).flat().join('\n') : 'Lỗi kết nối máy chủ.');
            Swal.fire('Lỗi!', errMsg, 'error');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Cập Nhật';
            }
        });
    }
</script>
<!-- Form ẩn để cập nhật trạng thái Tour -->
<form id="tour-status-update-form" method="POST" style="display:none;">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" id="status-update-val">
    <input type="hidden" name="deposit_amount" id="status-update-deposit">
    <input type="hidden" name="refund_amount" id="status-update-refund">
    <input type="hidden" name="payment_amount" id="status-update-payment">
</form>

<!-- Modal Nhập Tiền Cọc Tour -->
<div class="modal fade" id="tourDepositModal" tabindex="-1" aria-labelledby="tourDepositModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="tourDepositModalLabel">
                    <i class="fas fa-wallet text-info me-2"></i>Nhập số tiền cọc đóng thêm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <input type="hidden" id="deposit-tour-id">
                <input type="hidden" id="deposit-target-status">
                <div class="row mb-3 g-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Cọc phải đóng</label>
                        <div class="fs-5 fw-bold text-dark" id="deposit-tour-required">0đ</div>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Cọc còn thiếu</label>
                        <div class="fs-5 fw-bold text-danger" id="deposit-tour-remaining">0đ</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.8rem;">
                        Số tiền cọc thêm <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="text" id="deposit-amount-input" class="form-control rounded-3 py-2 px-3 fw-bold text-primary" 
                               placeholder="VD: 5,000,000" oninput="formatDepositAmount(this)">
                        <span class="input-group-text fw-bold text-muted bg-light">VNĐ</span>
                    </div>
                    <input type="hidden" id="raw-deposit-amount">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-info text-white rounded-pill px-4 fw-bold" onclick="saveTourDeposit()">
                    <i class="fas fa-save me-1"></i>Lưu & Tạo phiếu thu
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nhập Tiền Thanh Toán Tour -->
<div class="modal fade" id="tourPaymentModal" tabindex="-1" aria-labelledby="tourPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="tourPaymentModalLabel">
                    <i class="fas fa-money-bill-wave text-success me-2"></i>Nhập số tiền thanh toán đóng thêm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <input type="hidden" id="payment-tour-id">
                <input type="hidden" id="payment-target-status">
                <div class="row mb-3 g-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Doanh thu hiện tại</label>
                        <div class="fs-5 fw-bold text-dark" id="payment-tour-revenue">0đ</div>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Còn phải thanh toán</label>
                        <div class="fs-5 fw-bold text-danger" id="payment-tour-remaining">0đ</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.8rem;">
                        Số tiền thanh toán thêm <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="text" id="payment-amount-input" class="form-control rounded-3 py-2 px-3 fw-bold text-success" 
                               placeholder="VD: 5,000,000" oninput="formatPaymentAmount(this)">
                        <span class="input-group-text fw-bold text-muted bg-light">VNĐ</span>
                    </div>
                    <input type="hidden" id="raw-payment-amount">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-success text-white rounded-pill px-4 fw-bold" onclick="saveTourPayment()">
                    <i class="fas fa-save me-1"></i>Lưu & Tạo phiếu thu
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nhập Tiền Hoàn Tour -->
<div class="modal fade" id="tourRefundModal" tabindex="-1" aria-labelledby="tourRefundModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="tourRefundModalLabel">
                    <i class="fas fa-undo-alt text-danger me-2"></i>Nhập số tiền hoàn
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <input type="hidden" id="refund-tour-id">
                <input type="hidden" id="refund-tour-revenue-raw">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small text-uppercase">Doanh thu hiện tại</label>
                    <div class="fs-5 fw-bold text-dark" id="refund-tour-revenue">0đ</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.8rem;">
                        Số tiền hoàn
                    </label>
                    <div class="input-group">
                        <input type="text" id="refund-amount-input" class="form-control rounded-3 py-2 px-3 fw-bold text-danger" 
                               placeholder="VD: 5,000,000" oninput="formatRefundAmount(this)">
                        <span class="input-group-text fw-bold text-muted bg-light">VNĐ</span>
                    </div>
                    <input type="hidden" id="raw-refund-amount">
                    <div class="form-text text-muted mt-1 small">Nếu không nhập hoặc nhập 0, phiếu chi sẽ không được tạo tự động.</div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger text-white rounded-pill px-4 fw-bold" onclick="saveTourRefund()">
                    <i class="fas fa-save me-1"></i>Lưu & Tạo phiếu chi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let depositModalInstance;
    let paymentModalInstance;
    let refundModalInstance;
    function initTourStatusModals() {
        depositModalInstance = new bootstrap.Modal(document.getElementById('tourDepositModal'));
        paymentModalInstance = new bootstrap.Modal(document.getElementById('tourPaymentModal'));
        refundModalInstance = new bootstrap.Modal(document.getElementById('tourRefundModal'));
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTourStatusModals);
    } else {
        initTourStatusModals();
    }

    function handleTourStatusChange(selectEl, tourId, currentStatus, revenue, currentDeposit, currentPaid = 0, requiredDeposit = 0) {
        const newStatus = selectEl.value;
        if (newStatus === 'đã cọc' || newStatus === 'cọc chưa đủ') {
            selectEl.value = currentStatus;
            openTourDepositModal(tourId, revenue, currentDeposit, newStatus, requiredDeposit);
        } else if (newStatus === 'đã thanh toán' || newStatus === 'thanh toán chưa đủ') {
            selectEl.value = currentStatus;
            openTourPaymentModal(tourId, revenue, currentPaid, newStatus, currentDeposit);
        } else if (newStatus === 'hủy') {
            selectEl.value = currentStatus;
            Swal.fire({
                title: 'Xác nhận hủy tour',
                text: 'Bạn có chắc chắn muốn hủy tour này không?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Đồng ý hủy',
                cancelButtonText: 'Hủy bỏ',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    submitTourStatusUpdate(tourId, 'hủy');
                }
            });
        } else {
            Swal.fire({
                title: 'Xác nhận đổi trạng thái',
                text: `Xác nhận đổi trạng thái tour sang "${selectEl.options[selectEl.selectedIndex].text}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Đồng ý',
                cancelButtonText: 'Hủy',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    submitTourStatusUpdate(tourId, newStatus);
                } else {
                    selectEl.value = currentStatus;
                }
            });
        }
    }

    function openTourDepositModal(tourId, revenue, currentDeposit, targetStatus, requiredDeposit = 0) {
        const tourIdEl = document.getElementById('deposit-tour-id');
        tourIdEl.value = tourId;
        tourIdEl.dataset.revenue = revenue;
        tourIdEl.dataset.currentDeposit = currentDeposit;
        tourIdEl.dataset.requiredDeposit = requiredDeposit;

        document.getElementById('deposit-target-status').value = targetStatus;

        // Show required deposit and remaining deposit
        const remainingDeposit = Math.max(0, requiredDeposit - currentDeposit);
        document.getElementById('deposit-tour-required').innerText = Number(requiredDeposit).toLocaleString('vi-VN') + 'đ';
        document.getElementById('deposit-tour-remaining').innerText = Number(remainingDeposit).toLocaleString('vi-VN') + 'đ';
        tourIdEl.dataset.remainingDeposit = remainingDeposit;
        
        const input = document.getElementById('deposit-amount-input');
        const rawInput = document.getElementById('raw-deposit-amount');
        
        rawInput.value = '';
        input.value = '';
        
        depositModalInstance.show();
    }

    function openTourPaymentModal(tourId, revenue, currentPaid, targetStatus, currentDeposit = 0) {
        const tourIdEl = document.getElementById('payment-tour-id');
        tourIdEl.value = tourId;
        tourIdEl.dataset.revenue = revenue;
        tourIdEl.dataset.currentPaid = currentPaid;
        tourIdEl.dataset.currentDeposit = currentDeposit;

        document.getElementById('payment-target-status').value = targetStatus;
        document.getElementById('payment-tour-revenue').innerText = Number(revenue).toLocaleString('vi-VN') + 'đ';

        // Calculate and show remaining payment
        const remainingPayment = Math.max(0, revenue - currentDeposit - currentPaid);
        document.getElementById('payment-tour-remaining').innerText = Number(remainingPayment).toLocaleString('vi-VN') + 'đ';
        tourIdEl.dataset.remainingPayment = remainingPayment;
        
        const input = document.getElementById('payment-amount-input');
        const rawInput = document.getElementById('raw-payment-amount');
        
        rawInput.value = '';
        input.value = '';
        
        paymentModalInstance.show();
    }

    function openTourRefundModal(tourId, revenue, currentRefund = 0) {
        document.getElementById('refund-tour-id').value = tourId;
        document.getElementById('refund-tour-revenue').innerText = Number(revenue).toLocaleString('vi-VN') + 'đ';
        document.getElementById('refund-tour-revenue-raw').value = revenue;
        
        const input = document.getElementById('refund-amount-input');
        const rawInput = document.getElementById('raw-refund-amount');
        
        const value = currentRefund > 0 ? currentRefund : '';
        rawInput.value = value;
        input.value = value ? Number(value).toLocaleString('vi-VN') : '';
        
        refundModalInstance.show();
    }

    function formatDepositAmount(el) {
        let val = el.value.replace(/[^\d]/g, '');
        let numericVal = parseInt(val, 10) || 0;
        if (val === '') {
            el.value = '';
            document.getElementById('raw-deposit-amount').value = '';
            return;
        }
        document.getElementById('raw-deposit-amount').value = numericVal;
        el.value = numericVal.toLocaleString('vi-VN');
    }

    function formatPaymentAmount(el) {
        let val = el.value.replace(/[^\d]/g, '');
        let numericVal = parseInt(val, 10) || 0;
        if (val === '') {
            el.value = '';
            document.getElementById('raw-payment-amount').value = '';
            return;
        }
        document.getElementById('raw-payment-amount').value = numericVal;
        el.value = numericVal.toLocaleString('vi-VN');
    }

    function formatRefundAmount(el) {
        let val = el.value.replace(/[^\d]/g, '');
        let numericVal = parseInt(val, 10) || 0;
        if (val === '') {
            el.value = '';
            document.getElementById('raw-refund-amount').value = '';
            return;
        }
        document.getElementById('raw-refund-amount').value = numericVal;
        el.value = numericVal.toLocaleString('vi-VN');
    }

    function saveTourDeposit() {
        const tourIdEl = document.getElementById('deposit-tour-id');
        const tourId = tourIdEl.value;
        const rawVal = parseFloat(document.getElementById('raw-deposit-amount').value) || 0;
        const targetStatus = document.getElementById('deposit-target-status').value;
        
        if (rawVal <= 0) {
            Swal.fire('Lỗi!', 'Vui lòng nhập số tiền cọc hợp lệ!', 'error');
            return;
        }

        const revenue = parseFloat(tourIdEl.dataset.revenue) || 0;
        const currentDeposit = parseFloat(tourIdEl.dataset.currentDeposit) || 0;
        const remainingDeposit = parseFloat(tourIdEl.dataset.remainingDeposit) || 0;

        if (rawVal > remainingDeposit) {
            Swal.fire('Lỗi!', 'Số tiền cọc đóng thêm (' + rawVal.toLocaleString('vi-VN') + 'đ) không được vượt quá số tiền cọc còn thiếu (' + remainingDeposit.toLocaleString('vi-VN') + 'đ)!', 'error');
            return;
        }

        if (rawVal + currentDeposit > revenue) {
            Swal.fire('Lỗi!', 'Tổng tiền cọc sau khi đóng thêm (' + (rawVal + currentDeposit).toLocaleString('vi-VN') + 'đ) không được vượt quá doanh thu của Tour (' + revenue.toLocaleString('vi-VN') + 'đ)!', 'error');
            return;
        }

        depositModalInstance.hide();
        submitTourStatusUpdate(tourId, targetStatus, rawVal);
    }

    function saveTourPayment() {
        const tourIdEl = document.getElementById('payment-tour-id');
        const tourId = tourIdEl.value;
        const rawVal = parseFloat(document.getElementById('raw-payment-amount').value) || 0;
        const targetStatus = document.getElementById('payment-target-status').value;
        
        if (rawVal <= 0) {
            Swal.fire('Lỗi!', 'Vui lòng nhập số tiền thanh toán hợp lệ!', 'error');
            return;
        }

        const revenue = parseFloat(tourIdEl.dataset.revenue) || 0;
        const currentPaid = parseFloat(tourIdEl.dataset.currentPaid) || 0;
        const currentDeposit = parseFloat(tourIdEl.dataset.currentDeposit) || 0;
        const remainingPayment = parseFloat(tourIdEl.dataset.remainingPayment) || 0;
        const newTotalPaid = currentPaid + rawVal;

        if (rawVal > remainingPayment) {
            Swal.fire('Lỗi!', 'Số tiền thanh toán đóng thêm (' + rawVal.toLocaleString('vi-VN') + 'đ) không được vượt quá số tiền còn phải thanh toán (' + remainingPayment.toLocaleString('vi-VN') + 'đ)!', 'error');
            return;
        }

        if (newTotalPaid > (revenue - currentDeposit)) {
            const maxAllowedPaid = Math.max(0, revenue - currentDeposit);
            Swal.fire({
                title: 'Lỗi!',
                text: 'Tổng số tiền thanh toán sau khi đóng thêm (' + newTotalPaid.toLocaleString('vi-VN') + 'đ) không được lớn hơn doanh thu trừ tiền cọc (' + maxAllowedPaid.toLocaleString('vi-VN') + 'đ)!',
                icon: 'error'
            });
            return;
        }

        paymentModalInstance.hide();
        submitTourStatusUpdate(tourId, targetStatus, null, null, rawVal);
    }

    function saveTourRefund() {
        const tourId = document.getElementById('refund-tour-id').value;
        const rawVal = document.getElementById('raw-refund-amount').value || 0;
        const revenueVal = parseFloat(document.getElementById('refund-tour-revenue-raw').value) || 0;
        
        if (parseFloat(rawVal) > revenueVal) {
            Swal.fire({
                title: 'Lỗi!',
                text: 'Số tiền hoàn không được vượt quá doanh thu hiện tại của Tour (' + revenueVal.toLocaleString('vi-VN') + 'đ)',
                icon: 'error'
            });
            return;
        }

        refundModalInstance.hide();
        submitTourStatusUpdate(tourId, 'hủy', null, rawVal);
    }

    function submitTourStatusUpdate(tourId, status, depositAmount = null, refundAmount = null, paymentAmount = null) {
        const form = document.getElementById('tour-status-update-form');
        form.action = `/admin/tours/${tourId}/status`;
        document.getElementById('status-update-val').value = status;
        
        const depositInput = document.getElementById('status-update-deposit');
        if (depositAmount !== null) {
            depositInput.disabled = false;
            depositInput.value = depositAmount;
        } else {
            depositInput.disabled = true;
        }

        const refundInput = document.getElementById('status-update-refund');
        if (refundAmount !== null) {
            refundInput.disabled = false;
            refundInput.value = refundAmount;
        } else {
            refundInput.disabled = true;
        }

        const paymentInput = document.getElementById('status-update-payment');
        if (paymentAmount !== null) {
            paymentInput.disabled = false;
            paymentInput.value = paymentAmount;
        } else {
            paymentInput.disabled = true;
        }
        
        form.submit();
    }

    // Dynamic Lists Management for editTourModal
    let editDepositIndex = 0;

    function addDepositRow(item = null) {
        const wrapper = document.getElementById('edit-deposit-wrapper');
        const id = item ? (item.id || '') : ('dp_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9));
        const amount = item ? (item.amount || 0) : 0;
        const formattedAmount = amount ? Number(amount).toLocaleString('vi-VN') : '';
        const date = item ? (item.date || '') : new Date().toISOString().substring(0, 10);
        const note = item ? (item.note || '') : '';
        const txId = item ? (item.transaction_id || '') : '';

        // Find transaction status
        const tx = (currentEditingTour && currentEditingTour.transactions && txId) 
            ? currentEditingTour.transactions.find(t => t.id == txId) 
            : null;
            
        let statusBadgeHtml = '';
        let isApproved = false;
        if (tx) {
            const statusLabel = tx.status === 'approved' ? 'Đã duyệt' : (tx.status === 'rejected' ? 'Từ chối' : 'Chờ duyệt');
            const badgeClass = tx.status === 'approved' ? 'bg-success' : (tx.status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
            statusBadgeHtml = `<span class="badge ${badgeClass} ms-2" style="font-size: 0.75rem;">${statusLabel}</span>`;
            if (tx.status === 'approved') {
                isApproved = true;
            }
        } else if (txId) {
            statusBadgeHtml = `<span class="badge bg-secondary ms-2" style="font-size: 0.75rem;">Đang xử lý</span>`;
        }

        const deleteButtonHtml = isApproved 
            ? '' 
            : `<button type="button" class="btn-close position-absolute top-0 end-0 m-2 edit-remove-deposit"></button>`;
            
        const disabledAttr = isApproved ? 'disabled' : '';

        const html = `
        <div class="deposit-item bg-light p-3 rounded-3 mb-2 border position-relative">
            ${deleteButtonHtml}
            <input type="hidden" name="deposit_payments[${editDepositIndex}][id]" value="${id}">
            <input type="hidden" name="deposit_payments[${editDepositIndex}][transaction_id]" value="${txId}">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-1">
                        <label class="small text-secondary fw-bold mb-0">SỐ TIỀN</label>
                        ${statusBadgeHtml}
                    </div>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control form-control-sm" 
                               placeholder="VD: 1,000,000" value="${formattedAmount}" ${disabledAttr}
                               oninput="formatDepositItemAmount(this, 'edit_deposit_val_${editDepositIndex}')">
                        <span class="input-group-text bg-white">đ</span>
                    </div>
                    <input type="hidden" id="edit_deposit_val_${editDepositIndex}" name="deposit_payments[${editDepositIndex}][amount]" class="deposit-amount-raw" value="${amount}">
                </div>
                <div class="col-md-4">
                    <label class="small text-secondary fw-bold mb-1">NGÀY ĐÓNG</label>
                    <input type="date" name="deposit_payments[${editDepositIndex}][date]" class="form-control form-control-sm" value="${date}" ${disabledAttr}>
                </div>
                <div class="col-md-4">
                    <label class="small text-secondary fw-bold mb-1">GHI CHÚ</label>
                    <input type="text" name="deposit_payments[${editDepositIndex}][note]" class="form-control form-control-sm" placeholder="Ghi chú..." value="${escapeHtml(note)}" ${disabledAttr}>
                </div>
            </div>
        </div>
        `;
        wrapper.insertAdjacentHTML('beforeend', html);
        editDepositIndex++;
    }

    const editDepositWrapper = document.getElementById('edit-deposit-wrapper');
    if (editDepositWrapper) {
        editDepositWrapper.addEventListener('click', function(e) {
            if (e.target.classList.contains('edit-remove-deposit')) {
                e.target.closest('.deposit-item').remove();
                recalculateEditDepositsTotal();
            }
        });
    }

    let editPaymentIndex = 0;

    function addPaymentRow(item = null) {
        const wrapper = document.getElementById('edit-payment-wrapper');
        const id = item ? (item.id || '') : ('pm_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9));
        const amount = item ? (item.amount || 0) : 0;
        const formattedAmount = amount ? Number(amount).toLocaleString('vi-VN') : '';
        const date = item ? (item.date || '') : new Date().toISOString().substring(0, 10);
        const note = item ? (item.note || '') : '';
        const txId = item ? (item.transaction_id || '') : '';

        // Find transaction status
        const tx = (currentEditingTour && currentEditingTour.transactions && txId) 
            ? currentEditingTour.transactions.find(t => t.id == txId) 
            : null;
            
        let statusBadgeHtml = '';
        let isApproved = false;
        if (tx) {
            const statusLabel = tx.status === 'approved' ? 'Đã duyệt' : (tx.status === 'rejected' ? 'Từ chối' : 'Chờ duyệt');
            const badgeClass = tx.status === 'approved' ? 'bg-success' : (tx.status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
            statusBadgeHtml = `<span class="badge ${badgeClass} ms-2" style="font-size: 0.75rem;">${statusLabel}</span>`;
            if (tx.status === 'approved') {
                isApproved = true;
            }
        } else if (txId) {
            statusBadgeHtml = `<span class="badge bg-secondary ms-2" style="font-size: 0.75rem;">Đang xử lý</span>`;
        }

        const deleteButtonHtml = isApproved 
            ? '' 
            : `<button type="button" class="btn-close position-absolute top-0 end-0 m-2 edit-remove-payment"></button>`;
            
        const disabledAttr = isApproved ? 'disabled' : '';

        const html = `
        <div class="payment-item bg-light p-3 rounded-3 mb-2 border position-relative">
            ${deleteButtonHtml}
            <input type="hidden" name="payment_payments[${editPaymentIndex}][id]" value="${id}">
            <input type="hidden" name="payment_payments[${editPaymentIndex}][transaction_id]" value="${txId}">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-1">
                        <label class="small text-secondary fw-bold mb-0">SỐ TIỀN</label>
                        ${statusBadgeHtml}
                    </div>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control form-control-sm" 
                               placeholder="VD: 1,000,000" value="${formattedAmount}" ${disabledAttr}
                               oninput="formatPaymentItemAmount(this, 'edit_payment_val_${editPaymentIndex}')">
                        <span class="input-group-text bg-white">đ</span>
                    </div>
                    <input type="hidden" id="edit_payment_val_${editPaymentIndex}" name="payment_payments[${editPaymentIndex}][amount]" class="payment-amount-raw" value="${amount}">
                </div>
                <div class="col-md-4">
                    <label class="small text-secondary fw-bold mb-1">NGÀY ĐÓNG</label>
                    <input type="date" name="payment_payments[${editPaymentIndex}][date]" class="form-control form-control-sm" value="${date}" ${disabledAttr}>
                </div>
                <div class="col-md-4">
                    <label class="small text-secondary fw-bold mb-1">GHI CHÚ</label>
                    <input type="text" name="payment_payments[${editPaymentIndex}][note]" class="form-control form-control-sm" placeholder="Ghi chú..." value="${escapeHtml(note)}" ${disabledAttr}>
                </div>
            </div>
        </div>
        `;
        wrapper.insertAdjacentHTML('beforeend', html);
        editPaymentIndex++;
    }

    const editPaymentWrapper = document.getElementById('edit-payment-wrapper');
    if (editPaymentWrapper) {
        editPaymentWrapper.addEventListener('click', function(e) {
            if (e.target.classList.contains('edit-remove-payment')) {
                e.target.closest('.payment-item').remove();
                updateRemainingAmounts();
            }
        });
    }

    function formatDepositItemAmount(el, targetId) {
        let val = el.value.replace(/[^\d]/g, '');
        let numericVal = parseInt(val, 10) || 0;
        if (val === '') {
            el.value = '';
            document.getElementById(targetId).value = 0;
        } else {
            el.value = numericVal.toLocaleString('vi-VN');
            document.getElementById(targetId).value = numericVal;
        }
        recalculateEditDepositsTotal();
    }

    function formatPaymentItemAmount(el, targetId) {
        let val = el.value.replace(/[^\d]/g, '');
        let numericVal = parseInt(val, 10) || 0;
        if (val === '') {
            el.value = '';
            document.getElementById(targetId).value = 0;
        } else {
            el.value = numericVal.toLocaleString('vi-VN');
            document.getElementById(targetId).value = numericVal;
        }
        recalculateEditPaymentsTotal();
    }

    function recalculateEditDepositsTotal() {
        let total = 0;
        document.querySelectorAll('#edit-deposit-wrapper .deposit-amount-raw').forEach(input => {
            total += parseInt(input.value, 10) || 0;
        });
        const editDepositRaw = document.getElementById('edit_tour_deposit_amount');
        const editDepositDisplay = document.getElementById('edit_tour_deposit_amount_display');
        if (editDepositRaw) editDepositRaw.value = total;
        if (editDepositDisplay) editDepositDisplay.value = total ? total.toLocaleString('vi-VN') : '0';
        updateRemainingAmounts();
    }

    function recalculateEditPaymentsTotal() {
        updateRemainingAmounts();
    }

    function updateRemainingAmounts() {
        const editRefundAmtInput = document.getElementById('edit_tour_refund_amount');
        const editDepositAmtInput = document.getElementById('edit_tour_deposit_amount');
        
        const refundAmt = parseFloat(editRefundAmtInput ? editRefundAmtInput.value : 0) || 0;
        const totalDeposited = parseFloat(editDepositAmtInput ? editDepositAmtInput.value : 0) || 0;

        // Calculate dynamic revenue
        const editPriceInput = document.querySelector('#editTourForm input[name="price"]');
        const tourPrice = parseFloat(editPriceInput ? editPriceInput.value : 0) || 0;
        const editChildrenPriceEl = document.getElementById('edit_children_price');
        const childrenPricePercent = parseFloat(editChildrenPriceEl ? editChildrenPriceEl.value : 0) || 0;
        const editBabyPriceEl = document.getElementById('edit_baby_price');
        const babyPricePercent = parseFloat(editBabyPriceEl ? editBabyPriceEl.value : 0) || 0;

        let revenue = 0;
        const customers = (currentEditingTour && currentEditingTour.tour_customers) ? currentEditingTour.tour_customers : [];
        customers.forEach(customer => {
            const adultCount = parseInt(customer.adult_count) || 0;
            const childCount = parseInt(customer.child_count) || 0;
            const infantCount = parseInt(customer.infant_count) || 0;
            
            const adultCost = tourPrice * adultCount;
            const childCost = tourPrice * childCount * (childrenPricePercent / 100);
            const infantCost = tourPrice * infantCount * (babyPricePercent / 100);
            
            revenue += adultCost + childCost + infantCost;
        });

        // Calculate total payments from DOM
        let totalPaid = 0;
        document.querySelectorAll('#edit-payment-wrapper .payment-amount-raw').forEach(input => {
            totalPaid += parseFloat(input.value) || 0;
        });

        // Remaining Deposit
        const remainingDeposit = refundAmt - totalDeposited;
        const remainingDepWrapper = document.getElementById('edit_tour_remaining_deposit_wrapper');
        const remainingDepVal = document.getElementById('edit_tour_remaining_deposit_val');
        const btnAddDeposit = document.getElementById('edit-add-deposit');
        if (remainingDepWrapper && remainingDepVal) {
            if (remainingDeposit > 0) {
                remainingDepWrapper.style.display = 'block';
                remainingDepVal.innerText = remainingDeposit.toLocaleString('vi-VN') + 'đ';
                if (btnAddDeposit) btnAddDeposit.style.display = 'block';
            } else {
                remainingDepWrapper.style.display = 'none';
                if (btnAddDeposit) btnAddDeposit.style.display = 'none';
            }
        }

        // Remaining Payment
        const remainingPayment = revenue - totalDeposited - totalPaid;
        const remainingPayWrapper = document.getElementById('edit_tour_remaining_payment_wrapper');
        const remainingPayVal = document.getElementById('edit_tour_remaining_payment_val');
        const btnAddPayment = document.getElementById('edit-add-payment');
        if (remainingPayWrapper && remainingPayVal) {
            if (remainingPayment > 0) {
                remainingPayWrapper.style.display = 'block';
                remainingPayVal.innerText = remainingPayment.toLocaleString('vi-VN') + 'đ';
                if (btnAddPayment) btnAddPayment.style.display = 'block';
            } else {
                remainingPayWrapper.style.display = 'none';
                if (btnAddPayment) btnAddPayment.style.display = 'none';
            }
        }
    }

    function initEditFormListener() {
        const editForm = document.getElementById('editTourForm');
        if (editForm) {
            editForm.addEventListener('input', updateRemainingAmounts);
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEditFormListener);
    } else {
        initEditFormListener();
    }

    function triggerCreateTransaction(btn, costId, type) {
        Swal.fire({
            title: 'Tạo phiếu chi?',
            text: 'Bạn có chắc chắn muốn tạo phiếu chi cho mục chi phí này không?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const icon = btn.querySelector('i');
                const originalClass = icon ? icon.className : '';
                if (icon) icon.className = 'fas fa-spinner fa-spin';
                btn.disabled = true;

                fetch(`/admin/tours/costs/${costId}/${type}/create-transaction`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({
                            title: 'Thành công!',
                            text: res.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        
                        const parent = btn.parentElement;
                        const printLink = document.createElement('a');
                        printLink.href = `/admin/finance/${res.transaction_id}/print`;
                        printLink.target = '_blank';
                        printLink.className = 'btn btn-link text-info p-0';
                        printLink.title = 'In phiếu chi';
                        printLink.innerHTML = '<i class="fas fa-print"></i>';
                        
                        parent.replaceChild(printLink, btn);
                    } else {
                        if (icon) icon.className = originalClass;
                        btn.disabled = false;
                        Swal.fire('Lỗi!', res.message || 'Không thể tạo phiếu chi.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    if (icon) icon.className = originalClass;
                    btn.disabled = false;
                    Swal.fire('Lỗi!', 'Lỗi kết nối máy chủ.', 'error');
                });
            }
        });
    }
</script>

<!-- TomSelect CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

@push('scripts')
<!-- TomSelect JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('edit_in_charge_id')) {
            new TomSelect('#edit_in_charge_id', {
                create: false,
                placeholder: '-- Chọn cán bộ phụ trách --',
                allowEmptyOption: true
            });
        }
        if (document.getElementById('edit_consultant_id')) {
            new TomSelect('#edit_consultant_id', {
                create: false,
                placeholder: '-- Chọn nhân viên tư vấn --',
                allowEmptyOption: true
            });
        }
    });
</script>
@endpush

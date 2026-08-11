@extends('layouts.admin')

@section('title', 'Tour Sale')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-solid fa-plane me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Tour Sale
            </h6>

            <form method="GET" action="{{ route('admin.tour-sales.index') }}"
                class="d-flex align-items-center flex-wrap gap-2">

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

                <a href="javascript:void(0)"
                    class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center"
                    data-bs-toggle="modal" data-bs-target="#createTourModal">
                    <i class="fas fa-plus me-2"></i> Tạo tour mới
                </a>
            </form>
        </div>
    </div>

    {{-- Grid Layout for Tours --}}
    <div class="row g-4 m-2">
        @forelse($tours ?? [] as $tour)
            <div class="col-md-4">
                <div class="card h-100 border rounded-4 shadow-sm hover-shadow transition">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            @if ($tour->type === \App\Models\Tour::TYPE_OUTBOUND)
                                <span class="badge rounded-pill px-3 py-1"
                                    style="background-color: rgba(111, 66, 193, 0.1); color: #6f42c1; border: 1px solid #6f42c1;">
                                    OUTBOUND
                                </span>
                            @else
                                <span
                                    class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3 py-1">
                                    DOMESTIC
                                </span>
                            @endif

                            <div class="d-flex align-items-center gap-2">
                                @if ($tour->status === \App\Models\Tour::STATUS_OPEN)
                                    <span class="fw-bold text-success small">Open</span>
                                @elseif ($tour->status === \App\Models\Tour::STATUS_OPERATING)
                                    <span class="fw-bold text-primary small d-flex align-items-center">
                                        <span class="rounded-circle bg-primary me-1"
                                            style="width: 6px; height: 6px; display:inline-block;"></span> Operating
                                    </span>
                                                               @elseif ($tour->status === \App\Models\Tour::STATUS_DEPOSITED)
                                    <span class="fw-bold text-info small d-flex align-items-center">
                                        <span class="rounded-circle bg-info me-1"
                                            style="width: 6px; height: 6px; display:inline-block;"></span> Deposited
                                    </span>
                                @elseif ($tour->status === \App\Models\Tour::STATUS_PARTIALLY_DEPOSITED)
                                    <span class="fw-bold text-warning small d-flex align-items-center" style="color: #c2410c !important;">
                                        <span class="rounded-circle me-1"
                                            style="width: 6px; height: 6px; display:inline-block; background-color: #c2410c;"></span> Partially Deposited
                                    </span>
                                @elseif ($tour->status === \App\Models\Tour::STATUS_PAID)
                                    <span class="fw-bold text-success small d-flex align-items-center">
                                        <span class="rounded-circle bg-success me-1"
                                            style="width: 6px; height: 6px; display:inline-block;"></span> Paid
                                    </span>
                                @elseif ($tour->status === \App\Models\Tour::STATUS_PARTIALLY_PAID)
                                    <span class="fw-bold text-warning small d-flex align-items-center" style="color: #d97706 !important;">
                                        <span class="rounded-circle me-1"
                                            style="width: 6px; height: 6px; display:inline-block; background-color: #d97706;"></span> Partially Paid
                                    </span>
                                @elseif ($tour->status === \App\Models\Tour::STATUS_LOCKED)
                                    <span class="fw-bold text-warning small d-flex align-items-center">
                                        <span class="rounded-circle bg-warning me-1"
                                            style="width: 6px; height: 6px; display:inline-block;"></span> Locked
                                    </span>
                                @elseif ($tour->status === \App\Models\Tour::STATUS_END)
                                    <span class="fw-bold text-secondary small d-flex align-items-center">
                                        <span class="rounded-circle bg-secondary me-1"
                                            style="width: 6px; height: 6px; display:inline-block;"></span> Ended
                                    </span>
                                @else
                                    <span class="fw-bold text-danger small">Closed</span>
                                @endif

                                @if (!in_array($tour->status, [
                                    \App\Models\Tour::STATUS_LOCKED,
                                    \App\Models\Tour::STATUS_DEPOSITED,
                                    \App\Models\Tour::STATUS_PAID,
                                    \App\Models\Tour::STATUS_END
                                ]))
                                    <div class="d-flex gap-1 ms-2">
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
                                @else
                                    <div class="d-flex gap-1 ms-2" title="Tour đã chuyển sang Điều hành (không thể chỉnh sửa)">
                                        <span class="btn btn-sm bg-light text-muted rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 28px; height: 28px; border: 1.2px solid #cbd5e1; cursor: not-allowed;">
                                            <i class="fas fa-lock" style="font-size: 0.7rem;"></i>
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <h5 class="fw-bold text-dark mb-1">{{ $tour->name }}</h5>
                        <div class="text-muted small mb-3">
                            #{{ $tour->tour_code }} &nbsp;&bull;&nbsp; {{ $tour->duration }} &nbsp;&bull;&nbsp; Khởi
                            hành: {{ \Carbon\Carbon::parse($tour->departure_date)->format('Y-m-d') }}
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1 small">
                                <span class="text-muted fw-bold">Tiến độ chỗ</span>
                                <span class="fw-bold">
                                    {{ number_format($tour->total_participants) }} /
                                    {{ number_format($tour->max_participants ?? 0) }} khách
                                </span>
                            </div>
                            <div class="progress rounded-pill bg-light" style="height: 8px;">
                                <div class="progress-bar bg-system-primary rounded-pill" role="progressbar"
                                    style="width: {{ $tour->progress_percentage }}%"
                                    aria-valuenow="{{ $tour->progress_percentage }}" aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>

                            {{-- Hiển thị cảnh báo nếu gần hết chỗ hoặc hết chỗ --}}
                            @if ($tour->progress_percentage >= 100)
                                <div class="text-danger small fw-bold mt-1">
                                    <i class="fas fa-exclamation-circle"></i> Đã hết chỗ
                                </div>
                            @endif
                        </div>

                        @if ($tour->status === \App\Models\Tour::STATUS_DEPOSITED)
                            @php
                                $tourRevenue = 0;
                                foreach ($tour->tourCustomers as $customer) {
                                    $adultCost = $tour->price * ($customer->adult_count ?? 0);
                                    $childCost = $tour->price * ($customer->child_count ?? 0) * ($tour->children_price ?? 0) / 100;
                                    $infantCost = $tour->price * ($customer->infant_count ?? 0) * ($tour->baby_price ?? 0) / 100;
                                    $tourRevenue += $adultCost + $childCost + $infantCost;
                                }
                                $deposit = (float)($tour->deposit_amount ?? 0);
                                $remaining = $tourRevenue - $deposit;
                            @endphp
                            <div class="bg-light rounded-3 p-3 mb-3 border text-secondary" style="font-size: 0.85rem;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Tổng doanh thu:</span>
                                    <span class="fw-bold text-dark">{{ number_format($tourRevenue) }}đ</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Số tiền đã cọc:</span>
                                    <span class="fw-bold text-info">{{ number_format($deposit) }}đ</span>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-1 mt-1">
                                    <span class="fw-bold text-dark">Còn phải thu:</span>
                                    <span class="fw-bold text-danger">{{ number_format($remaining) }}đ</span>
                                </div>
                            </div>
                        @endif

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted fw-bold border"
                                        style="width: 35px; height: 35px; font-size: 0.8rem;">
                                        H
                                    </div>
                                    <div class="lh-1">
                                        <div class="small text-muted" style="font-size: 0.7rem;">HDV</div>
                                        <div class="fw-bold text-dark small" style="font-size: 0.85rem;">Chưa xếp</div>
                                    </div>
                                </div>
                                <div class="text-end lh-1">
                                    <div class="small text-muted" style="font-size: 0.7rem;">Giá tour</div>
                                    <div class="fw-bold text-danger">{{ number_format($tour->price) }}đ</div>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <button class="btn btn-outline-secondary w-100 fw-bold rounded-pill" type="button"
                                        style="font-size: 0.9rem;"
                                        onclick="window.location.href='{{ route('admin.tours.show', $tour->id) }}'">
                                        Danh sách đoàn
                                    </button>
                                </div>
                                <div class="col-6">
                                    @if ($tour->total_participants >= $tour->max_participants)
                                        <button class="btn btn-secondary w-100 fw-bold rounded-pill opacity-75"
                                            type="button" style="font-size: 0.9rem; cursor: not-allowed;" disabled>
                                            <i class="fas fa-user-slash me-1"></i> Đã đủ khách
                                        </button>
                                    @else
                                        <button class="btn btn-system-primary w-100 fw-bold rounded-pill"
                                            type="button" style="font-size: 0.9rem;"
                                            onclick="openTourCustomerModal({{ $tour->id }}, null, {{ $tour->max_participants }}, {{ $tour->total_participants }})">
                                            Booking Dịch vụ
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="text-muted">
                    <i class="fas fa-box-open fa-3x mb-3 text-secondary opacity-50"></i>
                    <h6 class="fw-bold">Chưa có dữ liệu tour</h6>
                </div>
            </div>
        @endforelse

    </div>

    @if (isset($tours) && method_exists($tours, 'links'))
        <div class="px-4 py-3 border-top bg-light text-end rounded-bottom-4 mt-3">
            {{ $tours->appends(['search' => request('search')])->links() }}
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

<!-- Modal Tạo Mới Tour -->
<div class="modal fade" id="createTourModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background-color: #0FA968;">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fa-solid fa-map"></i>
                    Tạo Tour Mới
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form action="{{ route('admin.tours.store') }}" method="POST" x-data="createTourForm()">
                    @csrf

                    <!-- Row 1 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">MÃ TOUR <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="tour_code" class="form-control rounded-3 py-2 px-3 fw-medium"
                                placeholder="VD: JP-2405" required style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">LOẠI TOUR</label>
                            <select name="type" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;" required>
                                <option value="{{ \App\Models\Tour::TYPE_DOMESTIC }}" selected>Trong nước</option>
                                <option value="{{ \App\Models\Tour::TYPE_OUTBOUND }}">Nước ngoài</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                            style="font-size: 0.8rem; color: #64748b !important;">TÊN TOUR <span
                                class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3 py-2 px-3 fw-medium"
                            placeholder="VD: Hàn Quốc Mùa Thu" required style="border: 1px solid #e2e8f0;">
                    </div>

                    <!-- Row 3 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NGÀY KHỞI HÀNH <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="departure_date" value="{{ date('Y-m-d') }}" required
                                class="form-control rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">THỜI LƯỢNG <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="duration" class="form-control rounded-3 py-2 px-3 fw-medium"
                                placeholder="VD: 5N4Đ" required style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">ĐIỂM ĐẾN <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="destination"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Seoul" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ CHỖ TỐI ĐA <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="max_participants"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="Vd: 30" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">CÁN BỘ PHỤ TRÁCH</label>
                            <select name="in_charge_id" id="create_in_charge_id" class="form-select rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                                <option value="">-- Chọn cán bộ phụ trách --</option>
                                @foreach($users ?? [] as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code ?? 'Chưa có mã' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NHÂN VIÊN TƯ VẤN</label>
                            <select name="consultant_id" id="create_consultant_id" class="form-select rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                                <option value="">-- Chọn nhân viên tư vấn --</option>
                                @foreach($users ?? [] as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code ?? 'Chưa có mã' }})</option>
                                @endforeach
                            </select>
                        </div>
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
                                    <input type="text" class="form-control" x-model="price" required
                                        @input="formatInputAmount($event, 'price')" placeholder="Vd: 3,000,000">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="price" :value="raw_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ TRÊN WEBSITE <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="web_price" required
                                        @input="formatInputAmount($event, 'web_price')" placeholder="Vd: 3,000,000">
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
                                        required @input="formatInputAmount($event, 'web_promotional_price')"
                                        placeholder="Vd: 2,500,000">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="web_promotional_price" :value="raw_web_promotional_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ TRẺ EM (%)</label>
                                <div class="input-group">
                                    <input type="number" name="children_price" class="form-control"
                                        min="0" max="100" placeholder="Vd: 75">
                                    <span class="input-group-text fw-bold text-muted">%</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ EM BÉ (%)</label>
                                <div class="input-group">
                                    <input type="number" name="baby_price" class="form-control"
                                        min="0" max="100" placeholder="Vd: 30">
                                    <span class="input-group-text fw-bold text-muted">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- tour policies --}}
                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">GIÁ BAO GỒM</label>
                            <textarea name="price_includes" id="create_price_includes" class="form-control rounded-3 py-2 px-3 fw-medium"
                                rows="4" placeholder="Nhập các chi phí đã bao gồm trong tour..."
                                style="border: 1px solid #e2e8f0; resize: none;"></textarea>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">GIÁ KHÔNG BAO GỒM</label>
                            <textarea name="price_excludes" id="create_price_excludes" class="form-control rounded-3 py-2 px-3 fw-medium"
                                rows="4" placeholder="Nhập các chi phí tự túc, không bao gồm..."
                                style="border: 1px solid #e2e8f0; resize: none;"></textarea>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">CHÍNH SÁCH TRẺ EM</label>
                            <textarea name="child_policy" id="create_child_policy" class="form-control rounded-3 py-2 px-3 fw-medium"
                                rows="4" placeholder="Nhập quy định về độ tuổi và giá vé cho trẻ em..."
                                style="border: 1px solid #e2e8f0; resize: none;"></textarea>
                        </div>
                    </div>

                    <div class="mt-4 border-top pt-3">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-map-marked-alt me-1"></i> LỘ TRÌNH TOUR
                        </label>

                        <div id="itinerary-wrapper">
                            <div class="itinerary-item bg-light p-3 rounded-3 mb-2 border position-relative">
                                <button type="button"
                                    class="btn-close position-absolute top-0 end-0 m-2 remove-itinerary"></button>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <input type="text" name="itineraries[0][title]" class="form-control"
                                            placeholder="Tiêu đề">
                                    </div>
                                    <div class="col-12">
                                        <textarea id="create_itinerary_desc_0" name="itineraries[0][description]" class="form-control" rows="1"
                                            placeholder="Mô tả..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-sm mt-2 w-100" id="add-itinerary">
                            <i class="fas fa-plus-circle me-1"></i> Thêm mục lộ trình
                        </button>
                    </div>
                    <!-- Footer -->
                    <div class="d-flex justify-content-end gap-3 pt-3 border-top mt-5">
                        <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal"
                            style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                        <button type="submit" class="btn text-white fw-bold rounded-3 px-4 py-2 shadow-none"
                            style="background-color: #0FA968; font-size: 0.95rem;">Tạo Tour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                            style="font-size: 0.8rem; color: #64748b !important;">SỐ CCCD (NẾU CÓ)</label>
                        <input type="text" name="id_card" id="modal_id_card"
                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="Nhập số căn cước công dân"
                            style="border: 1px solid #e2e8f0;">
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

    document.addEventListener('DOMContentLoaded', function() {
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
    });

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

    document.addEventListener('DOMContentLoaded', function() {
        // Event delegation for click events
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

            if (e.target.closest('#edit-add-deposit')) {
                addDepositRow();
            }
            if (e.target.closest('#edit-add-payment')) {
                addPaymentRow();
            }
        });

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
    });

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
        } else {
            document.getElementById('tourCustomerForm').reset();
            document.getElementById('modal_tour_id').value = tourId;
            document.getElementById('modal_adult_count').value = 1;
            document.getElementById('modal_child_count').value = 0;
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

<!-- TomSelect CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

@push('scripts')
<!-- TomSelect JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('create_in_charge_id')) {
            new TomSelect('#create_in_charge_id', {
                create: false,
                placeholder: '-- Chọn cán bộ phụ trách --',
                allowEmptyOption: true
            });
        }
        if (document.getElementById('create_consultant_id')) {
            new TomSelect('#create_consultant_id', {
                create: false,
                placeholder: '-- Chọn nhân viên tư vấn --',
                allowEmptyOption: true
            });
        }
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
@endsection

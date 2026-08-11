@extends('layouts.admin')

@section('title', 'Tour & Danh sách đoàn')

@section('content')
    {{-- notifications --}}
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
    {{-- body --}}
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800 fw-bold">
                    Chi Tiết Tour: {{ $tour->name }}
                </h1>
            </div>

            <a href="{{ route('admin.travel-ticket.index', ['tab' => 'tours']) }}"
                class="btn btn-primary shadow-sm rounded-pill px-4 fw-bold d-inline-flex align-items-center btn-hover-effect"
                style="font-size: 0.9rem; background-color: #3b82f6; border: none; transition: all 0.3s ease;">
                <i class="fas fa-arrow-left me-2"></i>
                <span>Danh sách Tour</span>
            </a>
        </div>
        {{-- stats --}}
        <div class="mb-4">
            <div class="row g-3">
                {{-- Thẻ Giá Tour --}}
                <div class="col-md-3">
                    <div class="card border bg-white p-3 rounded-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold small text-muted">GIÁ TOUR</small>
                                <h4 class="mb-0 mt-1 fw-bold text-dark" style="color: #1F2937 !important;">
                                    {{ number_format((float) $tour->price, 0, ',', '.') }} đ
                                </h4>
                            </div>
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 45px; height: 45px; font-size: 1.3rem;">
                                <i class="fas fa-tag"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Thẻ Giá Trên Web --}}
                <div class="col-md-3">
                    <div class="card border bg-white p-3 rounded-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold small text-muted">GIÁ TRÊN WEB</small>
                                <h4 class="mb-0 mt-1 fw-bold text-success">
                                    {{ number_format((float) $tour->web_price, 0, ',', '.') }} đ
                                </h4>
                            </div>
                            <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 45px; height: 45px; font-size: 1.3rem;">
                                <i class="fas fa-globe"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Thẻ Giá Khuyến Mãi --}}
                <div class="col-md-3">
                    <div class="card border bg-white p-3 rounded-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold small text-muted">GIÁ KHUYẾN MÃI</small>
                                <h4 class="mb-0 mt-1 fw-bold text-danger">
                                    {{ number_format((float) $tour->web_promotional_price, 0, ',', '.') }} đ
                                </h4>
                            </div>
                            <div class="bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 45px; height: 45px; font-size: 1.3rem;">
                                <i class="fas fa-fire"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Thẻ Số Lượng Khách --}}
                <div class="col-md-3">
                    <div class="card border bg-white p-3 rounded-4 shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold small text-muted">KHÁCH ĐÃ ĐĂNG KÝ</small>
                                <h4 class="mb-0 mt-1 fw-bold" style="color: #fd7e14;">
                                    {{ $tour->total_participants }} / {{ $tour->max_participants ?? 0 }}
                                </h4>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 45px; height: 45px; font-size: 1.3rem; background-color: rgba(253,126,20,0.1); color: #fd7e14;">
                                <i class="fas fa-user-friends"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="tech-card h-100 shadow-sm border rounded-3 bg-white mt-4">
            <div class="tech-header rounded-top-3"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fa-solid fa-users me-2 bg-white bg-opacity-25 rounded-circle p-2"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                        Danh sách khách hàng đăng ký
                    </h6>

                    <form method="GET" action="{{ route('admin.tours.show', $tour->id) }}"
                        class="d-flex align-items-center flex-wrap gap-2">
                        {{-- Search --}}
                        <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 250px; max-width: 350px;">
                            <div class="position-relative">
                                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                    style="z-index: 5;"></i>
                                <input type="text" name="search"
                                    class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                    placeholder="Tìm kiếm tên, số điện thoại..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <a href="javascript:void(0)"
                            class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center"
                            data-bs-toggle="modal" data-bs-target="#tourCustomerModal">
                            <i class="fas fa-plus me-2"></i> Booking mới
                        </a>
                    </form>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0 table-hover align-middle">
                        <thead class="bg-light text-uppercase small fw-bold text-muted">
                            <tr>
                                <th class="ps-4 border-bottom-0 py-3" style="min-width: 200px;">
                                    @php
                                        $d_name =
                                            request('sort_by') == 'name' && request('sort_dir') == 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $i_name =
                                            request('sort_by') == 'name'
                                                ? (request('sort_dir') == 'asc'
                                                    ? 'fa-sort-up text-primary'
                                                    : 'fa-sort-down text-primary')
                                                : 'fa-sort opacity-50';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => $d_name]) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Tên Khách Hàng <i class="fas {{ $i_name }}"></i>
                                    </a>
                                </th>
                                <th class="border-bottom-0 py-3" style="min-width: 150px;">
                                    @php
                                        $d_phone =
                                            request('sort_by') == 'phone' && request('sort_dir') == 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $i_phone =
                                            request('sort_by') == 'phone'
                                                ? (request('sort_dir') == 'asc'
                                                    ? 'fa-sort-up text-primary'
                                                    : 'fa-sort-down text-primary')
                                                : 'fa-sort opacity-50';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'phone', 'sort_dir' => $d_phone]) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Số Điện Thoại <i class="fas {{ $i_phone }}"></i>
                                    </a>
                                </th>
                                <th class="border-bottom-0 py-3" style="min-width: 150px;">Trạng thái</th>
                                <th class="border-bottom-0 py-3" style="min-width: 200px;">
                                    @php
                                        $d_loc =
                                            request('sort_by') == 'pickup_location' && request('sort_dir') == 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $i_loc =
                                            request('sort_by') == 'pickup_location'
                                                ? (request('sort_dir') == 'asc'
                                                    ? 'fa-sort-up text-primary'
                                                    : 'fa-sort-down text-primary')
                                                : 'fa-sort opacity-50';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'pickup_location', 'sort_dir' => $d_loc]) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Điểm Đón <i class="fas {{ $i_loc }}"></i>
                                    </a>
                                </th>
                                <th class="text-center border-bottom-0 py-3" style="min-width: 100px;">
                                    @php
                                        $d_adult =
                                            request('sort_by') == 'adult_count' && request('sort_dir') == 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $i_adult =
                                            request('sort_by') == 'adult_count'
                                                ? (request('sort_dir') == 'asc'
                                                    ? 'fa-sort-up text-primary'
                                                    : 'fa-sort-down text-primary')
                                                : 'fa-sort opacity-50';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'adult_count', 'sort_dir' => $d_adult]) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center justify-content-center gap-1">
                                        Người Lớn <i class="fas {{ $i_adult }}"></i>
                                    </a>
                                </th>
                                <th class="text-center border-bottom-0 py-3" style="min-width: 100px;">
                                    @php
                                        $d_child =
                                            request('sort_by') == 'child_count' && request('sort_dir') == 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $i_child =
                                            request('sort_by') == 'child_count'
                                                ? (request('sort_dir') == 'asc'
                                                    ? 'fa-sort-up text-primary'
                                                    : 'fa-sort-down text-primary')
                                                : 'fa-sort opacity-50';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'child_count', 'sort_dir' => $d_child]) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center justify-content-center gap-1">
                                        Trẻ Em <i class="fas {{ $i_child }}"></i>
                                    </a>
                                </th>
                                <th class="text-center border-bottom-0 py-3" style="min-width: 100px;">
                                    @php
                                        $d_infant =
                                            request('sort_by') == 'infant_count' && request('sort_dir') == 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $i_infant =
                                            request('sort_by') == 'infant_count'
                                                ? (request('sort_dir') == 'asc'
                                                    ? 'fa-sort-up text-primary'
                                                    : 'fa-sort-down text-primary')
                                                : 'fa-sort opacity-50';
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'infant_count', 'sort_dir' => $d_infant]) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center justify-content-center gap-1">
                                        Em Bé <i class="fas {{ $i_infant }}"></i>
                                    </a>
                                </th>
                                <th class="text-center pe-4 border-bottom-0 py-3" style="min-width: 120px;">
                                    Tổng Khách
                                </th>
                                <th class="text-end pe-4 border-bottom-0 py-3" style="min-width: 100px;">
                                    Tác vụ
                                </th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($tourCustomers ?? [] as $customer)
                                <tr style="cursor: pointer;" ondblclick='showTourCustomerViewModal(@json($customer))' title="Kích đúp để xem chi tiết">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark">{{ $customer->name }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-bold text-primary">{{ $customer->phone }}</div>
                                    </td>
                                    <td class="py-3">
                                        @php
                                            $badgeClass = 'bg-secondary';
                                            $status = $customer->status ?? 'chưa liên hệ';
                                            if($status == 'chưa thanh toán') $badgeClass = 'bg-warning text-dark';
                                            elseif($status == 'đã thanh toán') $badgeClass = 'bg-success';
                                            elseif($status == 'đã cọc') $badgeClass = 'bg-info text-white';
                                            elseif($status == 'không thanh toán') $badgeClass = 'bg-danger';
                                            elseif($status == 'hủy') $badgeClass = 'bg-dark';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                            {{ ucfirst($status) }}
                                        </span>
                                        @if($status == 'đã cọc' && !empty($customer->deposit_amount))
                                            <div class="small text-muted mt-1 fw-bold">Cọc: {{ number_format($customer->deposit_amount, 0, ',', '.') }}đ</div>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="text-dark">{{ $customer->pickup_location ?? '-' }}</div>
                                    </td>
                                    <td class="text-center py-3">
                                        <div class="fw-bold text-dark">{{ $customer->adult_count }}</div>
                                    </td>
                                    <td class="text-center py-3">
                                        <div class="fw-bold text-dark">{{ $customer->child_count }}</div>
                                    </td>
                                    <td class="text-center py-3">
                                        <div class="fw-bold text-dark">{{ $customer->infant_count }}</div>
                                    </td>
                                    <td class="text-center pe-4 py-3">
                                        <div class="fw-bold text-white bg-success d-inline-block rounded-circle shadow-sm"
                                            style="width: 32px; height: 32px; line-height: 32px;">
                                            {{ (int) $customer->adult_count + (int) $customer->child_count + (int) $customer->infant_count }}
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button"
                                                class="btn btn-sm bg-white rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px; border: 1.5px solid #3b82f6; color: #3b82f6; transition: all 0.2s;"
                                                data-bs-toggle="modal" data-bs-target="#editTourCustomerModal"
                                                onclick='fillTourCustomerEditModal(@json($customer), "{{ route('admin.tour-customers.update', $customer->id) }}")'>
                                                <i class="fas fa-pencil-alt" style="font-size: 0.8rem;"></i>
                                            </button>
                                            <form action="{{ route('admin.tour-customers.destroy', $customer->id) }}"
                                                method="POST" class="d-inline ts-submit-form"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa đoàn khách này?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm bg-white rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 32px; height: 32px; border: 1.5px solid #ef4444; color: #ef4444; transition: all 0.2s;">
                                                    <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="bg-light rounded-circle p-4 mb-3">
                                                <i class="fas fa-users-slash fa-3x text-secondary opacity-50"></i>
                                            </div>
                                            <h6 class="text-muted fw-bold">Chưa có khách nào đăng ký</h6>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (isset($tourCustomers) && method_exists($tourCustomers, 'links'))
                    <div class="px-4 py-3 border-top bg-light text-end">
                        {{ $tourCustomers->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Modal Booking -->
    <!-- Modal Booking -->
    <div class="modal fade" id="tourCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content border-0 shadow-none" style="background-color: #ffffff;">
                <div class="modal-header border-bottom px-4 py-3 text-white" style="background-color: #3b82f6;">
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-users"></i>
                        Thông Tin Đoàn Khách (Booking Mới)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 bg-white overflow-hidden">
                    <form id="tourCustomerForm" action="{{ route('admin.tour-customers.store') }}" method="POST" class="h-100 d-flex flex-column">
                        @csrf
                        <input type="hidden" name="tour_id" id="modal_tour_id" value="{{ $tour->id }}">

                        <div class="row g-4 flex-grow-1 overflow-hidden" style="min-height: 0;">
                            <!-- Left Column: Lead Booker & Passenger Counts -->
                            <div class="col-lg-5 border-end pe-lg-4 h-100 overflow-auto" style="padding-bottom: 20px;">
                                <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                                    <i class="fas fa-user-tie me-1"></i>Thông tin người đặt (Trưởng đoàn)
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                            style="font-size: 0.75rem;">TÊN NGƯỜI ĐẶT <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="modal_name"
                                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Nguyễn Văn A"
                                            required style="border: 1px solid #e2e8f0;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                            style="font-size: 0.75rem;">SỐ ĐIỆN THOẠI <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" id="modal_phone"
                                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="0905xxxxxx" required
                                            style="border: 1px solid #e2e8f0;">
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                            style="font-size: 0.75rem;">TRẠNG THÁI <span class="text-danger">*</span></label>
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
                                            style="font-size: 0.75rem;">SỐ CCCD (NẾU CÓ)</label>
                                        <input type="text" name="id_card" id="modal_id_card"
                                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="Nhập số căn cước"
                                            style="border: 1px solid #e2e8f0;">
                                    </div>
                                </div>

                                <div class="mb-3" id="modal_deposit_amount_container" style="display: none;">
                                    <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                        style="font-size: 0.75rem;">SỐ TIỀN CỌC <span class="text-danger">*</span></label>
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
                                        style="font-size: 0.75rem;">ĐIỂM ĐÓN / ĐỊA CHỈ <span class="text-danger">*</span></label>
                                    <input type="text" name="pickup_location" id="modal_pickup_location"
                                        class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Sân bay Tân Sơn Nhất"
                                        required style="border: 1px solid #e2e8f0;">
                                </div>

                                <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                                    <i class="fas fa-calculator me-1"></i>Số lượng khách đăng ký
                                </div>
                                <div class="border rounded-4 p-4 bg-light bg-opacity-50" style="border-style: dashed !important;">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                                style="font-size: 0.75rem;">NGƯỜI LỚN <span class="text-danger">*</span></label>
                                            <input type="number" name="adult_count" id="modal_adult_count"
                                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="1"
                                                value="1" required style="border: 1px solid #e2e8f0;">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                                style="font-size: 0.75rem;">TRẺ EM</label>
                                            <input type="number" name="child_count" id="modal_child_count"
                                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="0"
                                                value="0" style="border: 1px solid #e2e8f0;">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                                style="font-size: 0.75rem;">DƯỚI 5 TUỔI</label>
                                            <input type="number" name="infant_count" id="modal_infant_count"
                                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="0"
                                                value="0" style="border: 1px solid #e2e8f0;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Passenger details list -->
                            <div class="col-lg-7 ps-lg-4 h-100 overflow-auto" style="padding-bottom: 20px;">
                                <div id="modal_passenger_container" class="mt-3 mt-lg-0">
                                    <!-- Dynamic inputs will be rendered here in real-time -->
                                </div>
                            </div>
                        </div>

                        <!-- Footer actions inside form -->
                        <div class="d-flex justify-content-end gap-3 pt-3 border-top mt-auto bg-white">
                            <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal"
                                style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                            <button type="submit" class="btn text-white fw-bold rounded-3 px-5 py-2 shadow-none"
                                style="background-color: #3b82f6; font-size: 0.95rem;">Lưu Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Booking -->
    <div class="modal fade" id="editTourCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content border-0 shadow-none" style="background-color: #ffffff;">
                <div class="modal-header border-bottom px-4 py-3 text-white" style="background-color: #3b82f6;">
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-user-edit"></i>
                        Cập Nhật Thông Tin Đoàn Khách (Booking)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 bg-white overflow-hidden">
                    <form id="editTourCustomerForm" action="" method="POST" class="h-100 d-flex flex-column">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="tour_id" id="edit_modal_tour_id" value="{{ $tour->id }}">

                        <div class="row g-4 flex-grow-1 overflow-hidden" style="min-height: 0;">
                            <!-- Left Column: Lead Booker & Passenger Counts -->
                            <div class="col-lg-5 border-end pe-lg-4 h-100 overflow-auto" style="padding-bottom: 20px;">
                                <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                                    <i class="fas fa-user-tie me-1"></i>Thông tin người đặt (Trưởng đoàn)
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                            style="font-size: 0.75rem;">TÊN NGƯỜI ĐẶT <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="edit_modal_name"
                                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Nguyễn Văn A"
                                            required style="border: 1px solid #e2e8f0;">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                            style="font-size: 0.75rem;">SỐ ĐIỆN THOẠI <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" id="edit_modal_phone"
                                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="0905xxxxxx" required
                                            style="border: 1px solid #e2e8f0;">
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                            style="font-size: 0.75rem;">TRẠNG THÁI <span class="text-danger">*</span></label>
                                        <select name="status" id="edit_modal_status" class="form-select rounded-3 py-2 px-3 fw-medium" required style="border: 1px solid #e2e8f0;">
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
                                            style="font-size: 0.75rem;">SỐ CCCD (NẾU CÓ)</label>
                                        <input type="text" name="id_card" id="edit_modal_id_card"
                                            class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="Nhập số căn cước"
                                            style="border: 1px solid #e2e8f0;">
                                    </div>
                                </div>

                                <div class="mb-3" id="edit_modal_deposit_amount_container" style="display: none;">
                                    <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                        style="font-size: 0.75rem;">SỐ TIỀN CỌC <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" id="edit_modal_deposit_amount_display"
                                            class="form-control rounded-3 py-2 px-3 fw-bold text-primary" placeholder="VD: 1,000,000"
                                            style="border: 1px solid #e2e8f0;">
                                        <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                    </div>
                                    <input type="hidden" name="deposit_amount" id="edit_modal_deposit_amount" value="">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                        style="font-size: 0.75rem;">ĐIỂM ĐÓN / ĐỊA CHỈ <span class="text-danger">*</span></label>
                                    <input type="text" name="pickup_location" id="edit_modal_pickup_location"
                                        class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: Sân bay Tân Sơn Nhất"
                                        required style="border: 1px solid #e2e8f0;">
                                </div>

                                <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                                    <i class="fas fa-calculator me-1"></i>Số lượng khách đăng ký
                                </div>
                                <div class="border rounded-4 p-4 bg-light bg-opacity-50" style="border-style: dashed !important;">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                                style="font-size: 0.75rem;">NGƯỜI LỚN <span class="text-danger">*</span></label>
                                            <input type="number" name="adult_count" id="edit_modal_adult_count"
                                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="1"
                                                value="1" required style="border: 1px solid #e2e8f0;">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                                style="font-size: 0.75rem;">TRẺ EM</label>
                                            <input type="number" name="child_count" id="edit_modal_child_count"
                                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="0"
                                                value="0" style="border: 1px solid #e2e8f0;">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                                style="font-size: 0.75rem;">DƯỚI 5 TUỔI</label>
                                            <input type="number" name="infant_count" id="edit_modal_infant_count"
                                                class="form-control rounded-3 py-2 px-3 fw-bold text-primary" min="0"
                                                value="0" style="border: 1px solid #e2e8f0;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Passenger details list -->
                            <div class="col-lg-7 ps-lg-4 h-100 overflow-auto" style="padding-bottom: 20px;">
                                <div id="edit_modal_passenger_container" class="mt-3 mt-lg-0">
                                    <!-- Dynamic inputs will be rendered here in real-time -->
                                </div>
                            </div>
                        </div>

                        <!-- Footer actions inside form -->
                        <div class="d-flex justify-content-end gap-3 pt-3 border-top mt-auto bg-white">
                            <button type="button" class="btn fw-medium text-secondary px-4 py-2" data-bs-dismiss="modal"
                                style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                            <button type="submit" class="btn text-white fw-bold rounded-3 px-5 py-2 shadow-none"
                                style="background-color: #3b82f6; font-size: 0.95rem;">Cập Nhật Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function generatePassengerInputs(prefix, prefilledList = []) {
            const adult = parseInt(document.getElementById(prefix + '_adult_count').value) || 0;
            const child = parseInt(document.getElementById(prefix + '_child_count').value) || 0;
            const infant = parseInt(document.getElementById(prefix + '_infant_count').value) || 0;
            const total = adult + child + infant;

            const container = document.getElementById(prefix + '_passenger_container');
            if (!container) return;

            // Keep existing values typed by user if no prefilled list is forced
            const existingData = [];
            if (prefilledList.length === 0) {
                container.querySelectorAll('.passenger-row').forEach(row => {
                    existingData.push({
                        name: row.querySelector('.pax-name')?.value || '',
                        phone: row.querySelector('.pax-phone')?.value || '',
                        birthday: row.querySelector('.pax-birthday')?.value || '',
                        address: row.querySelector('.pax-address')?.value || '',
                    });
                });
            } else {
                prefilledList.forEach(item => {
                    let bday = '';
                    if (item.birthday) {
                        bday = String(item.birthday).substring(0, 10);
                    }
                    existingData.push({
                        name: item.name || '',
                        phone: item.phone || '',
                        birthday: bday,
                        address: item.address || '',
                    });
                });
            }

            container.innerHTML = '';

            if (total === 0) {
                container.innerHTML = '<div class="alert alert-info py-2 px-3 text-xs mb-0"><i class="fas fa-info-circle me-1"></i>Nhập số lượng khách để điền danh sách thành viên.</div>';
                return;
            }

            // Header label
            const header = document.createElement('div');
            header.className = 'fw-bold text-secondary text-uppercase mb-3 small d-flex justify-content-between align-items-center pb-2 border-bottom';
            header.style.fontSize = '0.9rem';
            header.innerHTML = `<span><i class="fas fa-list me-1"></i>Danh sách thành viên đoàn (${total} khách)</span>`;
            container.appendChild(header);

            for (let i = 0; i < total; i++) {
                const row = document.createElement('div');
                row.className = 'passenger-row border rounded-3 p-3 mb-3 bg-light bg-opacity-50';
                
                let label = `Thành viên #${i + 1}`;
                if (i === 0) label = `Thành viên #1 (Trưởng đoàn/Người đặt)`;

                let defaultName = existingData[i]?.name || '';
                let defaultPhone = existingData[i]?.phone || '';
                let defaultBirthday = existingData[i]?.birthday || '';
                let defaultAddress = existingData[i]?.address || '';

                if (i === 0 && !defaultName) {
                    defaultName = document.getElementById(prefix + '_name')?.value || '';
                }
                if (i === 0 && !defaultPhone) {
                    defaultPhone = document.getElementById(prefix + '_phone')?.value || '';
                }

                row.innerHTML = `
                    <div class="fw-bold mb-2 text-primary" style="font-size: 0.85rem;">${label}</div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="customers[${i}][name]" class="form-control form-control-sm pax-name" placeholder="Họ và tên *" value="${defaultName}" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="customers[${i}][phone]" class="form-control form-control-sm pax-phone" placeholder="Số điện thoại" value="${defaultPhone}">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="customers[${i}][birthday]" class="form-control form-control-sm pax-birthday" placeholder="Ngày sinh" value="${defaultBirthday}">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="customers[${i}][address]" class="form-control form-control-sm pax-address" placeholder="Địa chỉ" value="${defaultAddress}">
                        </div>
                    </div>
                `;
                container.appendChild(row);
            }
        }

        function fillTourCustomerEditModal(customer, updateUrl) {
            document.getElementById('editTourCustomerForm').action = updateUrl;
            document.getElementById('edit_modal_name').value = customer.name;
            document.getElementById('edit_modal_phone').value = customer.phone;
            document.getElementById('edit_modal_status').value = customer.status || 'chưa liên hệ';
            document.getElementById('edit_modal_id_card').value = customer.id_card || '';
            document.getElementById('edit_modal_pickup_location').value = customer.pickup_location || '';
            document.getElementById('edit_modal_adult_count').value = customer.adult_count;
            document.getElementById('edit_modal_child_count').value = customer.child_count;
            document.getElementById('edit_modal_infant_count').value = customer.infant_count;

            // Handle deposit amount populating & formatting
            const depositContainer = document.getElementById('edit_modal_deposit_amount_container');
            const depositRaw = document.getElementById('edit_modal_deposit_amount');
            const depositDisplay = document.getElementById('edit_modal_deposit_amount_display');
            if (customer.status === 'đã cọc') {
                depositContainer.style.display = 'block';
                const amount = parseFloat(customer.deposit_amount) || 0;
                depositRaw.value = amount || '';
                depositDisplay.value = amount ? amount.toLocaleString('vi-VN') : '';
            } else {
                depositContainer.style.display = 'none';
                depositRaw.value = '';
                depositDisplay.value = '';
            }

            // Generate passenger input container with prefilled customer list
            generatePassengerInputs('edit_modal', customer.customer_tours || []);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // 1. Create Modal listeners
            const modalInputs = ['modal_adult_count', 'modal_child_count', 'modal_infant_count'];
            modalInputs.forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', () => generatePassengerInputs('modal'));
                }
            });

            const leadNameEl = document.getElementById('modal_name');
            if (leadNameEl) {
                leadNameEl.addEventListener('input', function() {
                    const firstPaxName = document.querySelector('#modal_passenger_container .passenger-row:first-of-type .pax-name');
                    if (firstPaxName) {
                        firstPaxName.value = this.value;
                    }
                });
            }
            const leadPhoneEl = document.getElementById('modal_phone');
            if (leadPhoneEl) {
                leadPhoneEl.addEventListener('input', function() {
                    const firstPaxPhone = document.querySelector('#modal_passenger_container .passenger-row:first-of-type .pax-phone');
                    if (firstPaxPhone) {
                        firstPaxPhone.value = this.value;
                    }
                });
            }

            // Initialize list when the create modal is shown
            const createModalEl = document.getElementById('tourCustomerModal');
            if (createModalEl) {
                createModalEl.addEventListener('shown.bs.modal', function () {
                    generatePassengerInputs('modal');
                });
            }

            // 2. Edit Modal listeners
            const editModalInputs = ['edit_modal_adult_count', 'edit_modal_child_count', 'edit_modal_infant_count'];
            editModalInputs.forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', () => generatePassengerInputs('edit_modal'));
                }
            });

            const editLeadNameEl = document.getElementById('edit_modal_name');
            if (editLeadNameEl) {
                editLeadNameEl.addEventListener('input', function() {
                    const firstPaxName = document.querySelector('#edit_modal_passenger_container .passenger-row:first-of-type .pax-name');
                    if (firstPaxName) {
                        firstPaxName.value = this.value;
                    }
                });
            }
            const editLeadPhoneEl = document.getElementById('edit_modal_phone');
            if (editLeadPhoneEl) {
                editLeadPhoneEl.addEventListener('input', function() {
                    const firstPaxPhone = document.querySelector('#edit_modal_passenger_container .passenger-row:first-of-type .pax-phone');
                    if (firstPaxPhone) {
                        firstPaxPhone.value = this.value;
                    }
                });
            }

            // 3. Create Modal deposit listeners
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

            // 4. Edit Modal deposit listeners
            const editModalStatus = document.getElementById('edit_modal_status');
            const editModalDepositContainer = document.getElementById('edit_modal_deposit_amount_container');
            const editModalDepositRaw = document.getElementById('edit_modal_deposit_amount');
            const editModalDepositDisplay = document.getElementById('edit_modal_deposit_amount_display');

            if (editModalStatus && editModalDepositContainer) {
                editModalStatus.addEventListener('change', function() {
                    if (this.value === 'đã cọc') {
                        editModalDepositContainer.style.display = 'block';
                    } else {
                        editModalDepositContainer.style.display = 'none';
                        editModalDepositRaw.value = '';
                        editModalDepositDisplay.value = '';
                    }
                });
            }

            if (editModalDepositDisplay) {
                editModalDepositDisplay.addEventListener('input', function() {
                    let val = this.value.replace(/[^\d]/g, '');
                    let numericVal = parseInt(val, 10) || 0;
                    if (val === '') {
                        this.value = '';
                        editModalDepositRaw.value = '';
                    } else {
                        this.value = numericVal.toLocaleString('vi-VN');
                        editModalDepositRaw.value = numericVal;
                    }
                });
            }
        });

        function showTourCustomerViewModal(customer) {
            // 1. Populate Lead Booker Info
            document.getElementById('view_name').innerText = customer.name || '—';
            document.getElementById('view_phone').innerText = customer.phone || '—';
            document.getElementById('view_id_card').innerText = customer.id_card || '—';
            document.getElementById('view_pickup_location').innerText = customer.pickup_location || '—';
            
            // Status Badge Custom Styling
            const status = customer.status || 'chưa liên hệ';
            const statusEl = document.getElementById('view_status');
            statusEl.innerText = status.toUpperCase();
            statusEl.className = 'badge rounded-pill px-3 py-1 mt-1 fs-7';
            
            if (status === 'chưa thanh toán') statusEl.className += ' bg-warning text-dark';
            else if (status === 'đã thanh toán') statusEl.className += ' bg-success text-white';
            else if (status === 'đã cọc') statusEl.className += ' bg-info text-white';
            else if (status === 'không thanh toán') statusEl.className += ' bg-danger text-white';
            else if (status === 'hủy') statusEl.className += ' bg-dark text-white';
            else statusEl.className += ' bg-secondary text-white';

            // Toggle & populate view deposit amount
            const viewDepositContainer = document.getElementById('view_deposit_container');
            const viewDepositAmount = document.getElementById('view_deposit_amount');
            if (status === 'đã cọc' && customer.deposit_amount) {
                viewDepositContainer.style.display = 'block';
                viewDepositAmount.innerText = Number(customer.deposit_amount).toLocaleString('vi-VN') + ' đ';
            } else {
                viewDepositContainer.style.display = 'none';
                viewDepositAmount.innerText = '—';
            }

            // 2. Populate PAX counts
            document.getElementById('view_adult_count').innerText = customer.adult_count || '0';
            document.getElementById('view_child_count').innerText = customer.child_count || '0';
            document.getElementById('view_infant_count').innerText = customer.infant_count || '0';

            // 3. Populate Passengers list
            const container = document.getElementById('view_passengers_container');
            container.innerHTML = '';

            const list = customer.customer_tours || [];
            if (list.length === 0) {
                container.innerHTML = '<div class="alert alert-info py-2 px-3 mb-0 small"><i class="fas fa-info-circle me-1"></i>Đoàn khách này chưa có thông tin chi tiết các thành viên.</div>';
            } else {
                const table = document.createElement('table');
                table.className = 'table table-bordered table-striped table-hover align-middle mb-0';
                table.style.fontSize = '0.9rem';
                table.innerHTML = `
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th style="width: 50px;" class="text-center">STT</th>
                            <th>Họ và tên</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Địa chỉ</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                `;

                const tbody = table.querySelector('tbody');
                list.forEach((item, index) => {
                    let bday = '—';
                    if (item.birthday) {
                        const dateParts = String(item.birthday).substring(0, 10).split('-');
                        if (dateParts.length === 3) {
                            bday = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
                        }
                    }
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="text-center fw-bold text-secondary">${index + 1}</td>
                        <td class="fw-bold text-dark">${item.name || '—'}</td>
                        <td class="text-primary fw-medium">${item.phone || '—'}</td>
                        <td>${bday}</td>
                        <td>${item.address || '—'}</td>
                    `;
                    tbody.appendChild(tr);
                });
                container.appendChild(table);
            }

            // 4. Show Modal
            const myModal = new bootstrap.Modal(document.getElementById('viewTourCustomerModal'));
            myModal.show();
        }
    </script>

    <!-- Modal Xem Chi Tiết Booking (Không cho chỉnh sửa) -->
    <div class="modal fade" id="viewTourCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
                <div class="modal-header border-bottom px-4 py-3 text-white" style="background-color: #4b5563;">
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-eye"></i>
                        Chi Tiết Đoàn Khách (Xem thông tin)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 bg-white" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                    <!-- Lead Booker Info -->
                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-user-tie me-1"></i>Thông tin người đặt (Trưởng đoàn)
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <span class="text-secondary small d-block">TÊN NGƯỜI ĐẶT</span>
                            <span id="view_name" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary small d-block">SỐ ĐIỆN THOẠI</span>
                            <span id="view_phone" class="fw-bold text-primary fs-6">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary small d-block mb-1">TRẠNG THÁI</span>
                            <span id="view_status" class="badge rounded-pill px-3 py-1 mt-1 fs-7 bg-secondary">-</span>
                        </div>
                        <div class="col-md-6" id="view_deposit_container" style="display: none;">
                            <span class="text-secondary small d-block">SỐ TIỀN CỌC</span>
                            <span id="view_deposit_amount" class="fw-bold text-info fs-6">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary small d-block">SỐ CCCD (NẾU CÓ)</span>
                            <span id="view_id_card" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-12">
                            <span class="text-secondary small d-block">ĐIỂM ĐÓN / ĐỊA CHỈ</span>
                            <span id="view_pickup_location" class="fw-bold text-dark fs-6">-</span>
                        </div>
                    </div>

                    <!-- PAX Count details -->
                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-calculator me-1"></i>Số lượng khách đăng ký
                    </div>
                    <div class="border rounded-3 p-3 mb-4 bg-light">
                        <div class="row text-center">
                            <div class="col-4 border-end">
                                <span class="text-secondary small d-block">NGƯỜI LỚN</span>
                                <span id="view_adult_count" class="fw-bold text-dark fs-5">0</span>
                            </div>
                            <div class="col-4 border-end">
                                <span class="text-secondary small d-block">TRẺ EM</span>
                                <span id="view_child_count" class="fw-bold text-dark fs-5">0</span>
                            </div>
                            <div class="col-4">
                                <span class="text-secondary small d-block">DƯỚI 5 TUỔI</span>
                                <span id="view_infant_count" class="fw-bold text-dark fs-5">0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic list of travelers -->
                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-list me-1"></i>Danh sách thành viên đoàn
                    </div>
                    <div id="view_passengers_container">
                        <!-- Dynamic passengers table/list will be rendered here -->
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-2 border-top">
                    <button type="button" class="btn btn-secondary rounded-3 px-4 fw-medium" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
@endsection
<style>
    .btn-hover-effect {
        position: relative;
        overflow: hidden;
    }

    .btn-hover-effect:hover {
        background-color: #2563eb !important;
        /* Xanh đậm hơn khi hover */
        transform: translateX(-5px);
        /* Nhích nhẹ sang trái */
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4) !important;
    }

    /* Hiệu ứng icon mũi tên rung nhẹ khi hover */
    .btn-hover-effect:hover i {
        animation: moveLeft 0.5s infinite alternate;
    }

    @keyframes moveLeft {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-3px);
        }
    }
</style>

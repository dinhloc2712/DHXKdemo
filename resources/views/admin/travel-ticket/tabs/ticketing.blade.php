<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-solid fa-warehouse me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                {{-- Đơn hàng --}}
            </h6>

            <form method="GET" action="{{ route('admin.travel-ticket.index') }}"
                class="d-flex align-items-center flex-wrap gap-2">
                {{-- Search --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                            style="z-index: 5;"></i>
                        <input type="text" name="search"
                            class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                            placeholder="Tìm PNR, tên khách..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Filter Dropdown --}}
                <div class="dropdown">
                    <button
                        class="btn btn-light border rounded-pill px-3 shadow-sm d-flex align-items-center fw-bold text-muted"
                        type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="fas fa-filter me-2"></i>
                        @if (request('airline_code') ||
                                request('min_net_price') ||
                                request('max_net_price') ||
                                request('min_selling_price') ||
                                request('max_selling_price') ||
                                request('flight_date_start') ||
                                request('flight_date_end') ||
                                request('sale_date_start') ||
                                request('sale_date_end') ||
                                request('customer_payment_status') ||
                                request('airline_payment_status') ||
                                request('status'))
                            <span class="text-primary">Đã lọc</span>
                        @else
                            Bộ lọc
                        @endif
                    </button>
                    <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 320px;">
                        <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-3 small text-muted">Bộ lọc tìm kiếm vé
                        </h6>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase"
                                style="font-size: 0.75rem;">
                                <i class="fas fa-calendar me-1"></i> Lọc Theo Năm
                            </label>
                            <select name="year_filter" class="form-select form-select-sm rounded-2 shadow-none border"
                                onchange="this.form.submit()">
                                @php $currentYear = date('Y'); @endphp
                                @for ($y = $currentYear; $y >= $currentYear - 5; $y--)
                                    <option value="{{ $y }}"
                                        {{ request('year_filter', $currentYear) == $y ? 'selected' : '' }}>
                                        Năm {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Hãng Hàng Không</label>
                            <select name="airline_code" class="form-select form-select-sm">
                                <option value="">-- Tất cả hãng --</option>
                                <option value="VN" {{ request('airline_code') == 'VN' ? 'selected' : '' }}>Vietnam
                                    Airlines (VN)</option>
                                <option value="VJ" {{ request('airline_code') == 'VJ' ? 'selected' : '' }}>Vietjet
                                    Air (VJ)</option>
                                <option value="QH" {{ request('airline_code') == 'QH' ? 'selected' : '' }}>Bamboo
                                    Airways (QH)</option>
                                <option value="VU" {{ request('airline_code') == 'VU' ? 'selected' : '' }}>Vietravel
                                    Airlines (VU)</option>
                                <option value="OT" {{ request('airline_code') == 'OT' ? 'selected' : '' }}>Khác (OT)
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Khoảng thời gian bay</label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="flight_date_start" class="form-control"
                                    value="{{ request('flight_date_start') }}">
                                <span class="input-group-text">-</span>
                                <input type="date" name="flight_date_end" class="form-control"
                                    value="{{ request('flight_date_end') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Khoảng thời gian ngày bán (phiếu thu)</label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="sale_date_start" class="form-control"
                                    value="{{ request('sale_date_start') }}">
                                <span class="input-group-text">-</span>
                                <input type="date" name="sale_date_end" class="form-control"
                                    value="{{ request('sale_date_end') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Giá Net (VNĐ)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="min_net_price" class="form-control" placeholder="Từ"
                                    value="{{ request('min_net_price') }}">
                                <span class="input-group-text">-</span>
                                <input type="number" name="max_net_price" class="form-control" placeholder="Đến"
                                    value="{{ request('max_net_price') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Giá Bán (VNĐ)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="min_selling_price" class="form-control" placeholder="Từ"
                                    value="{{ request('min_selling_price') }}">
                                <span class="input-group-text">-</span>
                                <input type="number" name="max_selling_price" class="form-control" placeholder="Đến"
                                    value="{{ request('max_selling_price') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Thanh toán Khách</label>
                            <select name="customer_payment_status" class="form-select form-select-sm">
                                <option value="">-- Tất cả --</option>
                                <option value="paid"
                                    {{ request('customer_payment_status') == 'paid' ? 'selected' : '' }}>Đã thu
                                </option>
                                <option value="unpaid"
                                    {{ request('customer_payment_status') == 'unpaid' ? 'selected' : '' }}>Chưa thu
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Trạng thái vé</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">-- Tất cả --</option>
                                <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>BOOKED
                                </option>
                                <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>ISSUED
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng bộ lọc</button>
                        @if (request('airline_code') ||
                                request('min_net_price') ||
                                request('max_net_price') ||
                                request('min_selling_price') ||
                                request('max_selling_price') ||
                                request('flight_date_start') ||
                                request('flight_date_end') ||
                                request('sale_date_start') ||
                                request('sale_date_end') ||
                                request('customer_payment_status') ||
                                request('airline_payment_status') ||
                                request('status') ||
                                request('month_filter'))
                            <a href="{{ route('admin.travel-ticket.index') }}"
                                class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                        @endif
                    </div>
                </div>
                <a href="javascript:void(0)"
                    class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center ms-2"
                    onclick="document.getElementById('importTicketExcel').click()">
                    <i class="fas fa-file-import me-2"></i> Import
                </a>
                <input type="file" id="importTicketExcel" accept=".xlsx, .xls" style="display: none;"
                    onchange="openColumnMapper(this)">

                <a href="{{ route('admin.travel-ticket.export', request()->query()) }}"
                    class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center ms-2">
                    <i class="fas fa-file-export me-2"></i> Export
                </a>

                <a href="javascript:void(0)"
                    class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center"
                    data-bs-toggle="modal" data-bs-target="#createTicketModal">
                    <i class="fas fa-plus me-2"></i> Xuất vé mới
                </a>
            </form>
        </div>

    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 140px;">
                            @php
                                $d1 =
                                    request('sort_by') == 'flight_date' && request('sort_dir') == 'asc'
                                        ? 'desc'
                                        : 'asc';
                                $i1 =
                                    request('sort_by') == 'flight_date'
                                        ? (request('sort_dir') == 'asc'
                                            ? 'fa-sort-up text-primary'
                                            : 'fa-sort-down text-primary')
                                        : 'fa-sort text-muted opacity-50';
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'flight_date', 'sort_dir' => $d1]) }}"
                                class="text-dark text-decoration-none d-flex align-items-center gap-1">
                                Booking Info <i class="fas {{ $i1 }}"></i>
                            </a>
                        </th>
                        <th style="min-width: 200px;">
                            @php
                                $d2 =
                                    request('sort_by') == 'customer_name' && request('sort_dir') == 'asc'
                                        ? 'desc'
                                        : 'asc';
                                $i2 =
                                    request('sort_by') == 'customer_name'
                                        ? (request('sort_dir') == 'asc'
                                            ? 'fa-sort-up text-primary'
                                            : 'fa-sort-down text-primary')
                                        : 'fa-sort text-muted opacity-50';
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'customer_name', 'sort_dir' => $d2]) }}"
                                class="text-dark text-decoration-none d-flex align-items-center gap-1">
                                Khách hàng / Hành trình <i class="fas {{ $i2 }}"></i>
                            </a>
                        </th>
                        <th style="min-width: 100px;" class="text-center">
                            Số lượng
                        </th>

                        <th style="min-width: 150px;">
                            @php
                                $d_ticket =
                                    request('sort_by') == 'ticket_type' && request('sort_dir') == 'asc'
                                        ? 'desc'
                                        : 'asc';

                                $i_ticket =
                                    request('sort_by') == 'ticket_type'
                                        ? (request('sort_dir') == 'asc'
                                            ? 'fa-sort-up text-primary'
                                            : 'fa-sort-down text-primary')
                                        : 'fa-sort text-muted opacity-50';
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'ticket_type', 'sort_dir' => $d_ticket]) }}"
                                class="text-dark text-decoration-none d-flex align-items-center gap-1">
                                Nội địa / Quốc tế <i class="fas {{ $i_ticket }}"></i>
                            </a>
                        </th>
                        <th style="min-width: 200px;">
                            @php
                                $d2 =
                                    request('sort_by') == 'seller_name' && request('sort_dir') == 'asc'
                                        ? 'desc'
                                        : 'asc';
                                $i2 =
                                    request('sort_by') == 'seller_name'
                                        ? (request('sort_dir') == 'asc'
                                            ? 'fa-sort-up text-primary'
                                            : 'fa-sort-down text-primary')
                                        : 'fa-sort text-muted opacity-50';
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'seller_name', 'sort_dir' => $d2]) }}"
                                class="text-dark text-decoration-none d-flex align-items-center gap-1">
                                Người bán <i class="fas {{ $i2 }}"></i>
                            </a>
                        </th>
                        <th style="min-width: 200px;">
                            @php
                                $d2 =
                                    request('sort_by') == 'trip_type' && request('sort_dir') == 'asc' ? 'desc' : 'asc';
                                $i2 =
                                    request('sort_by') == 'trip_type'
                                        ? (request('sort_dir') == 'asc'
                                            ? 'fa-sort-up text-primary'
                                            : 'fa-sort-down text-primary')
                                        : 'fa-sort text-muted opacity-50';
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'trip_type', 'sort_dir' => $d2]) }}"
                                class="text-dark text-decoration-none d-flex align-items-center gap-1">
                                Loại vé <i class="fas {{ $i2 }}"></i>
                            </a>
                        </th>
                        <th style="min-width: 140px;">
                            Ngày ghi nhận
                        </th>
                        <th class="text-center" style="min-width: 120px;">
                            Ghi chú
                        </th>
                        <th style="min-width: 160px;">
                            @php
                                $d3 =
                                    request('sort_by') == 'selling_price' && request('sort_dir') == 'asc'
                                        ? 'desc'
                                        : 'asc';
                                $i3 =
                                    request('sort_by') == 'selling_price'
                                        ? (request('sort_dir') == 'asc'
                                            ? 'fa-sort-up text-primary'
                                            : 'fa-sort-down text-primary')
                                        : 'fa-sort text-muted opacity-50';
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'selling_price', 'sort_dir' => $d3]) }}"
                                class="text-dark text-decoration-none d-flex align-items-center gap-1">
                                Tài chính (VNĐ) <i class="fas {{ $i3 }}"></i>
                            </a>
                        </th>
                        <th class="text-center" style="min-width: 120px;">TT Khách</th>
                        <th class="text-center" style="min-width: 120px;">Tiền hoàn</th>
                        <th class="text-center" style="min-width: 120px;">Phí đổi</th>
                        <th class="text-center" style="min-width: 120px;">Phí quỹ</th>
                        <th class="text-center" style="min-width: 120px;">Hãng bay</th>
                        <th class="text-center" style="min-width: 140px;">Quỹ vé</th>
                        <th class="text-center" style="min-width: 120px;">Trạng thái</th>
                        <th class="text-end pe-4" style="min-width: 100px;">Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                    @php

                        $getAirlineBg = function ($code) {
                            return 'bg-system-primary';
                        };
                    @endphp

                    @forelse($bookings ?? [] as $booking)
                        <tr style="cursor: pointer;" ondblclick='showTicketViewModal(@json($booking))' title="Kích đúp để xem chi tiết">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="{{ $getAirlineBg($booking->airline_code) }} text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm me-3"
                                        style="width: 45px; height: 45px; flex-shrink: 0; font-size: 1.1rem;">
                                        {{ substr((string) $booking->airline_code, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-system-primary">{{ $booking->pnr_code }}</div>
                                        <div class="small text-muted">
                                            {{ \Carbon\Carbon::parse($booking->flight_date)->format('H:i d/m/Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" 
                                     @if(is_array($booking->customer_name)) title="{{ $booking->formatted_customer_name }}" style="cursor: help;" @endif>
                                    {{ $booking->primary_customer_name }}
                                    @if(is_array($booking->customer_name) && count($booking->customer_name) > 1)
                                        <span class="badge bg-secondary ms-1 small" style="font-size: 0.7rem;">+{{ count($booking->customer_name) - 1 }}</span>
                                    @endif
                                </div>
                                <div class="small text-muted d-flex align-items-center">
                                    <i class="fas fa-plane-departure me-1" style="font-size: 0.7rem;"></i>
                                    {{ $booking->itinerary }}
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                <div class="fw-bold text-dark">{{ $booking->quantity }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $booking->ticket_type == 'domestic' ? 'Nội địa' : 'Quốc tế' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $booking->seller->name ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $booking->trip_type == 1 ? 'Một chiều' : ($booking->trip_type == 2 ? 'Khứ hồi' : 'N/A') }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $booking->customerTransaction && $booking->customerTransaction->transaction_date ? \Carbon\Carbon::parse($booking->customerTransaction->transaction_date)->format('d/m/Y') : '—' }}
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                <div class="small text-muted">{{ $booking->note ?? '-' }}</div>
                                @if(!empty($booking->services) && is_array($booking->services))
                                    <div class="mt-1 d-flex flex-wrap justify-content-center gap-1">
                                        @foreach($booking->services as $svc)
                                            @if(is_array($svc))
                                                @php
                                                    $q = max(1, (int)($svc['quantity'] ?? 1));
                                                    $p = (float)($svc['price'] ?? 0);
                                                    $tot = isset($svc['total']) ? (float)$svc['total'] : ($q * $p);
                                                @endphp
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1" style="font-size: 0.7rem;" title="Dịch vụ mua thêm">
                                                    <i class="fas fa-concierge-bell me-1"></i>{{ $svc['name'] ?? 'Dịch vụ' }} (x{{ $q }}): {{ number_format($tot) }}đ
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ number_format($booking->selling_price) }}</div>
                                <div class="small text-muted">Net: {{ number_format($booking->net_price) }}</div>
                                <div class="small text-success fw-bold">Lãi:
                                    {{ number_format($booking->selling_price - $booking->net_price) }}</div>
                            </td>
                            <td class="text-center align-middle">
                                @if($booking->customer_payment_status === 'pending_approval')
                                    <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.75rem;">
                                        <i class="fas fa-clock me-1"></i> Chờ duyệt
                                    </span>
                                @elseif($booking->customer_payment_status === 'pending_refund')
                                    <span class="badge bg-info text-white px-2 py-1" style="font-size: 0.75rem;">
                                        <i class="fas fa-clock me-1"></i> Chờ hoàn
                                    </span>
                                @elseif($booking->customer_payment_status === 'refunded')
                                    <span class="badge bg-secondary text-white px-2 py-1" style="font-size: 0.75rem;">
                                        <i class="fas fa-undo me-1"></i> Đã hoàn tiền
                                    </span>
                                @else
                                    <form action="{{ route('admin.travel-ticket.update_status', $booking) }}"
                                        method="POST" class="ts-submit-form" id="payment-status-form-{{ $booking->id }}">
                                        @csrf @method('PATCH')
                                        <select name="customer_payment_status" data-prev-val="{{ $booking->customer_payment_status }}" onchange="handlePaymentStatusChange(this, {{ $booking->id }}, '{{ $booking->pnr_code }}', {{ (float)$booking->net_price }})"
                                            class="form-select form-select-sm rounded-pill px-2 py-1 fw-bold shadow-none text-center border {{ $booking->customer_payment_status == 'paid' ? 'bg-success bg-opacity-10 text-success border-success' : 'bg-danger bg-opacity-10 text-danger border-danger' }}"
                                            style="font-size: 0.75rem; width: 110px; cursor: pointer; display: inline-block; background-position: right 0.5rem center;">
                                            <option value="unpaid" class="text-danger fw-bold bg-white"
                                                {{ $booking->customer_payment_status == 'unpaid' ? 'selected' : '' }}>Chưa thu</option>
                                            <option value="paid" class="text-success fw-bold bg-white"
                                                {{ $booking->customer_payment_status == 'paid' ? 'selected' : '' }}>Đã thu</option>
                                            @if($booking->status === 'cancelled')
                                                <option value="refunded" class="text-warning fw-bold bg-white"
                                                    {{ $booking->customer_payment_status == 'refunded' ? 'selected' : '' }}>Hoàn tiền</option>
                                            @endif
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="fw-bold text-danger">{{ $booking->refund_amount > 0 ? number_format($booking->refund_amount) : '—' }}</div>
                            </td>
                            <td class="text-center align-middle">
                                <div class="fw-bold text-primary">{{ $booking->change_fee > 0 ? number_format($booking->change_fee) : '—' }}</div>
                            </td>
                            <td class="text-center align-middle">
                                <div class="fw-bold text-warning">{{ $booking->fund_fee > 0 ? number_format($booking->fund_fee) : '—' }}</div>
                            </td>
                            <td class="text-center align-middle">
                                <div class="small fw-bold text-dark">{{ $booking->airline_name }}</div>
                            </td>
                            <td class="text-center align-middle">
                                @if($booking->fund_status === 'da_xuat')
                                    {{-- Đã xuất quỹ: hiển thị tên quỹ, ẩn nút xuất vé --}}
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1" style="font-size: 0.75rem;">
                                        <i class="fas fa-wallet me-1"></i> {{ $booking->ticketFund->name ?? 'Đã xuất' }}
                                    </span>
                                @else
                                    {{-- Chưa xuất quỹ: hiển thị nút xuất vé --}}
                                    @if($booking->customer_payment_status === 'paid')
                                        <button type="button" class="btn btn-sm btn-primary rounded-pill fw-bold shadow-sm" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#issueTicketActionModal" onclick="openIssueTicketActionModal('{{ route('admin.travel-ticket.update_status', $booking) }}', '{{ $booking->pnr_code }}')">
                                            Xuất vé
                                        </button>
                                    @elseif($booking->customer_payment_status === 'pending_approval')
                                        <button type="button" class="btn btn-sm btn-warning rounded-pill opacity-75 fw-bold" style="font-size: 0.75rem;" disabled title="Đang chờ duyệt thanh toán">
                                            Chờ duyệt
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-secondary rounded-pill opacity-50 fw-bold" style="font-size: 0.75rem;" disabled title="Cần thanh toán khách hàng trước khi xuất vé">
                                            Xuất vé
                                        </button>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <form action="{{ route('admin.travel-ticket.update_status', $booking) }}"
                                    method="POST" class="ts-submit-form">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                        class="form-select form-select-sm rounded-pill px-2 py-1 fw-bold shadow-none border text-center"
                                        style="font-size: 0.85rem; letter-spacing: 0.5px; width: 120px; cursor: pointer; display: inline-block; background-position: right 0.5rem center;
                                        {{ $booking->status === 'booked' ? 'background-color: #fef9c3; color: #a16207; border-color: #fef9c3;' : ($booking->status === 'issued' ? 'background-color: #dcfce7; color: #15803d; border-color: #dcfce7;' : 'background-color: #fee2e2; color: #b91c1c; border-color: #fee2e2;') }}">
                                        <option value="booked" style="color: #a16207; background: #fff;"
                                            {{ $booking->status == 'booked' ? 'selected' : '' }}>BOOKED</option>
                                        <option value="issued" style="color: #15803d; background: #fff;"
                                            {{ $booking->status == 'issued' ? 'selected' : '' }}>ISSUED</option>
                                        <option value="cancelled" style="color: #b91c1c; background: #fff;"
                                            {{ $booking->status == 'cancelled' ? 'selected' : '' }}>HỦY</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        class="btn btn-sm bg-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; border: 1.5px solid #3b82f6; color: #3b82f6; transition: all 0.2s;"
                                        data-bs-toggle="modal" data-bs-target="#editTicketModal"
                                        onclick='fillEditModal(@json($booking), "{{ route('admin.travel-ticket.update', $booking->id ?? 0) }}")'>
                                        <i class="fas fa-pencil-alt" style="font-size: 0.8rem;"></i>
                                    </button>
                                    <form action="{{ route('admin.travel-ticket.destroy', $booking->id) }}"
                                        method="POST" class="d-inline delete-booking-form"> @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)"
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
                            <td colspan="13" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-ticket-alt fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Chưa có vé nào được xuất</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($bookings) && method_exists($bookings, 'links'))
            <div class="px-4 py-3 border-top bg-light text-end">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tạo Mới Booking -->
<div class="modal fade" id="createTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 800px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background-color: #2563eb;">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fas fa-ticket-alt"></i>
                    Xuất Vé Mới (Booking)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form action="{{ route('admin.travel-ticket.store') }}" method="POST" x-data="createTicketForm()">
                    @csrf
                    <!-- Row 1 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">MÃ ĐẶT CHỖ (PNR)</label>
                            <input type="text" name="pnr_code" class="form-control rounded-3 py-2 px-3 fw-medium"
                                placeholder="VD: ABC1234" style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">HÃNG HÀNG KHÔNG <span
                                    class="text-danger">*</span></label>
                            <select name="airline_code" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;" required>
                                <option value="VN" selected>Vietnam Airlines</option>
                                <option value="VJ">Vietjet Air</option>
                                <option value="QH">Bamboo Airways</option>
                                <option value="VU">Vietravel Airlines</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ LƯỢNG <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="create_quantity"
                                class="form-control rounded-3 py-2 px-3 fw-medium" value="1" min="1" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ ĐIỆN THOẠI</label>
                            <input type="text" name="phone"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: 0912345678"
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">Nội địa / Quốc tế <span
                                    class="text-danger">*</span></label>
                            <select name="ticket_type" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;" required>
                                <option value="domestic" selected>Nội địa</option>
                                <option value="international">Quốc tế</option>
                            </select>
                        </div>
                    </div>

                    <!-- Passenger List Section -->
                    <div class="border rounded-4 p-4 mb-4 bg-light bg-opacity-50">
                        <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-users me-2"></i>Danh sách hành khách</h6>
                        <div id="create_customers_container">
                            <!-- Dynamic fields will be inserted here -->
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">HÀNH TRÌNH <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="itinerary" class="form-control rounded-3 py-2 px-3 fw-medium"
                                placeholder="HAN - SGN" required style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NGÀY BAY <span
                                    class="text-danger">*</span></label>
                            <input type="datetime-local" name="flight_date" required
                                class="form-control rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NGƯỜI BÁN</label>
                            <select name="seller_id" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;">
                                <option value="">-- Chọn người bán --</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">LOẠI VÉ <span
                                    class="text-danger">*</span></label>
                            <select name="trip_type" class="form-select rounded-3 py-2 px-3 fw-medium" required
                                style="border: 1px solid #e2e8f0;">
                                <option value="1">Một chiều</option>
                                <option value="2">Khứ hồi</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">QUỸ VÉ</label>
                            <select name="ticket_fund_id" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;">
                                <option value="">-- Không chọn quỹ --</option>
                                @foreach($ticketFunds ?? [] as $fund)
                                    <option value="{{ $fund->id }}">{{ $fund->name }} (Dư: {{ number_format($fund->balance) }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">GHI CHÚ</label>
                            <textarea name="note" class="form-control rounded-3 py-2 px-3 fw-medium" rows="3"
                                placeholder="Nhập ghi chú thêm..." style="border: 1px solid #e2e8f0;"></textarea>
                        </div>
                    </div>

                    <!-- Services Section (Dịch vụ mua thêm) -->
                    <div class="border rounded-4 p-3 mb-4 bg-light bg-opacity-50">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 text-success" style="font-size: 0.88rem;">
                                <i class="fas fa-concierge-bell me-2"></i>DỊCH VỤ MUA THÊM (Hành lý, chỗ ngồi...)
                            </h6>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold" onclick="addServiceRow('create')" style="font-size: 0.75rem;">
                                <i class="fas fa-plus me-1"></i> Thêm dịch vụ
                            </button>
                        </div>
                        <div id="create_services_container">
                            <!-- Dynamic service rows -->
                        </div>
                    </div>

                    <!-- Row 4 (Pricing Box) -->
                    <div class="border rounded-4 p-4 mb-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ NET (GIÁ VỐN) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="net_price" required
                                        @input="formatInputAmount($event, 'net_price')" placeholder="Vd: 2,000,000">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="net_price" :value="raw_net_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ BÁN (THU KHÁCH) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="selling_price  " required
                                        @input="formatInputAmount($event, 'selling_price')"
                                        placeholder="Vd: 3,000,000">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="selling_price" :value="raw_selling_price">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="d-flex justify-content-end gap-3 pt-2">
                        <button type="button" class="btn fw-bold text-secondary px-4 py-2" data-bs-dismiss="modal"
                            style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                        <button type="submit" class="btn text-white fw-bold rounded-3 px-4 py-2 shadow-sm"
                            style="background-color: #2563eb; font-size: 0.95rem;">Lưu Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sửa Booking -->
<div class="modal fade" id="editTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 800px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
            <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background-color: #3b82f6;">
                <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                    <i class="fas fa-edit"></i>
                    Sửa Vé (Booking)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form action="#" method="POST" id="editTicketForm" x-data="editTicketForm()">
                    @csrf
                    @method('PUT')
                    <!-- Row 1 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">MÃ ĐẶT CHỖ (PNR)</label>
                            <input type="text" name="pnr_code" id="edit_pnr_code"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: ABC1234"
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">HÃNG HÀNG KHÔNG <span
                                    class="text-danger">*</span></label>
                            <select name="airline_code" id="edit_airline_code"
                                class="form-select rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;"
                                required>
                                <option value="VN">Vietnam Airlines</option>
                                <option value="VJ">Vietjet Air</option>
                                <option value="QH">Bamboo Airways</option>
                                <option value="VU">Vietravel Airlines</option>
                                <option value="OT">Khác</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ LƯỢNG <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="edit_quantity"
                                class="form-control rounded-3 py-2 px-3 fw-medium" min="1" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">SỐ ĐIỆN THOẠI</label>
                            <input type="text" name="phone" id="edit_phone"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: 0912345678"
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">Nội địa / Quốc tế <span
                                    class="text-danger">*</span></label>
                            <select name="ticket_type" class="form-select rounded-3 py-2 px-3 fw-medium"
                                id="edit_ticket_type" style="border: 1px solid #e2e8f0;" required>
                                <option value="domestic" selected>Nội địa</option>
                                <option value="international">Quốc tế</option>
                            </select>
                        </div>
                    </div>

                    <!-- Passenger List Section -->
                    <div class="border rounded-4 p-4 mb-4 bg-light bg-opacity-50">
                        <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-users me-2"></i>Danh sách hành khách</h6>
                        <div id="edit_customers_container">
                            <!-- Dynamic fields will be inserted here -->
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">HÀNH TRÌNH <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="itinerary" id="edit_itinerary"
                                class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="HAN - SGN" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NGÀY BAY <span
                                    class="text-danger">*</span></label>
                            <input type="datetime-local" name="flight_date" id="edit_flight_date"
                                class="form-control rounded-3 py-2 px-3 fw-medium" required
                                style="border: 1px solid #e2e8f0;">
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">NGƯỜI BÁN</label>
                            <select name="seller_id" id="edit_seller_id"
                                class="form-select rounded-3 py-2 px-3 fw-medium" style="border: 1px solid #e2e8f0;">
                                <option value="">-- Chọn người bán --</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">LOẠI VÉ <span
                                    class="text-danger">*</span></label>
                            <select name="trip_type" id="edit_trip_type"
                                class="form-select rounded-3 py-2 px-3 fw-medium" required
                                style="border: 1px solid #e2e8f0;">
                                <option value="1">Một chiều</option>
                                <option value="2">Khứ hồi</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">QUỸ VÉ</label>
                            <select name="ticket_fund_id" id="edit_ticket_fund_id" class="form-select rounded-3 py-2 px-3 fw-medium"
                                style="border: 1px solid #e2e8f0;">
                                <option value="">-- Không chọn quỹ --</option>
                                @foreach($ticketFunds ?? [] as $fund)
                                    <option value="{{ $fund->id }}">{{ $fund->name }} (Dư: {{ number_format($fund->balance) }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                style="font-size: 0.8rem; color: #64748b !important;">GHI CHÚ</label>
                            <textarea name="note" id="edit_note" class="form-control rounded-3 py-2 px-3 fw-medium" rows="3"
                                placeholder="Nhập ghi chú thêm..." style="border: 1px solid #e2e8f0;"></textarea>
                        </div>
                    </div>

                    <!-- Services Section (Dịch vụ mua thêm) -->
                    <div class="border rounded-4 p-3 mb-4 bg-light bg-opacity-50">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 text-success" style="font-size: 0.88rem;">
                                <i class="fas fa-concierge-bell me-2"></i>DỊCH VỤ MUA THÊM (Hành lý, chỗ ngồi...)
                            </h6>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold" onclick="addServiceRow('edit')" style="font-size: 0.75rem;">
                                <i class="fas fa-plus me-1"></i> Thêm dịch vụ
                            </button>
                        </div>
                        <div id="edit_services_container">
                            <!-- Dynamic service rows -->
                        </div>
                    </div>

                    <!-- Row 4 (Pricing Box) -->
                    <div class="border rounded-4 p-4 mb-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ NET (GIÁ VỐN) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="net_price" required
                                        @input="formatInputAmount($event, 'net_price')" placeholder="Vd: 2,000,000">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="net_price" :value="raw_net_price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">GIÁ BÁN (THU KHÁCH) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" x-model="selling_price" required
                                        @input="formatInputAmount($event, 'selling_price')"
                                        placeholder="Vd: 3,000,000">
                                    <span class="input-group-text fw-bold text-muted">VNĐ</span>
                                </div>
                                <input type="hidden" name="selling_price" :value="raw_selling_price">
                            </div>
                        </div>
                    </div>

                    <!-- Button Đổi vé -->
                    <div class="mb-4 d-flex justify-content-start">
                        <button type="button" class="btn btn-outline-warning fw-bold d-flex align-items-center gap-2 rounded-3 px-3 py-2 shadow-sm" @click="showChangeTicket = !showChangeTicket">
                            <i class="fas fa-exchange-alt"></i> Đổi vé
                        </button>
                    </div>

                    <!-- Change Ticket Fields (Phí đổi vé và Phí quỹ) -->
                    <div class="border border-warning rounded-4 p-4 mb-4" x-show="showChangeTicket" style="background-color: #fffbeb;" x-transition>
                        <h6 class="fw-bold mb-3 text-warning-emphasis"><i class="fas fa-calculator me-2"></i>Chi tiết đổi vé</h6>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">PHÍ ĐỔI VÉ (THU KHÁCH)</label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-warning" x-model="change_fee"
                                        @input="formatInputAmount($event, 'change_fee')" placeholder="Vd: 500,000">
                                    <span class="input-group-text fw-bold text-muted border-warning">VNĐ</span>
                                </div>
                                <input type="hidden" name="change_fee" :value="raw_change_fee">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase mb-2"
                                    style="font-size: 0.8rem; color: #64748b !important;">PHÍ QUỸ (CHI TỪ QUỸ VÉ)</label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-warning" x-model="fund_fee"
                                        @input="formatInputAmount($event, 'fund_fee')" placeholder="Vd: 300,000">
                                    <span class="input-group-text fw-bold text-muted border-warning">VNĐ</span>
                                </div>
                                <input type="hidden" name="fund_fee" :value="raw_fund_fee">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="d-flex justify-content-end gap-3 pt-2">
                        <button type="button" class="btn fw-bold text-secondary px-4 py-2" data-bs-dismiss="modal"
                            style="background: transparent; border: none; font-size: 0.95rem; color: #64748b !important;">Hủy</button>
                        <button type="submit" class="btn text-white fw-bold rounded-3 px-4 py-2 shadow-sm"
                            style="background-color: #3b82f6; font-size: 0.95rem;">Cập Nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ===== Column Mapper Modal ===== --}}
<div class="modal fade" id="columnMapperModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 px-4 py-4"
                style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); border-radius: 16px 16px 0 0;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-1">
                        <i class="fas fa-columns me-2"></i>Ánh xạ cột Excel → Cơ sở dữ liệu
                    </h5>
                    <p class="small text-white-50 mb-0">Kéo thả cột từ file Excel vào đúng trường dữ liệu bên dưới</p>
                </div>
                <button type="button" class="btn-close btn-close-white" onclick="cancelColumnMapper()"></button>
            </div>

            <div class="modal-body p-4">
                {{-- Source Chips --}}
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="fw-bold text-secondary text-uppercase small me-2"
                            style="font-size:0.7rem; letter-spacing:.8px;">Cột trong file Excel</div>
                        <span class="badge bg-secondary bg-opacity-15 text-white" id="excelColCount"
                            style="font-size:0.7rem;"></span>
                    </div>
                    <div id="excelColumns" class="d-flex flex-wrap gap-2 p-3 rounded-3 border"
                        style="min-height:56px; background:#f8fafc;" ondragover="event.preventDefault()"
                        ondrop="dropBackToSource(event)">
                    </div>
                </div>

                <div class="border-top pt-4">
                    <div class="fw-bold text-secondary text-uppercase small mb-3"
                        style="font-size:0.7rem; letter-spacing:.8px;">Trường dữ liệu cần nhập (<span
                            class="text-danger">*</span> bắt buộc)</div>
                    <div class="row g-3" id="dbFieldSlots">
                    </div>
                </div>

                {{-- Preview notice --}}
                <div id="mapperNotice" class="alert alert-info border-0 rounded-3 small py-2 mt-4 d-none">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="mapperNoticeText"></span>
                </div>
            </div>

            <div class="modal-footer border-top px-4 py-3 d-flex justify-content-between">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-bold"
                    onclick="cancelColumnMapper()">
                    <i class="fas fa-times me-1"></i> Hủy
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"
                    id="confirmImportBtn" onclick="confirmImport()">
                    <i class="fas fa-file-import me-1"></i> Xác nhận Nhập
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
    function createTicketForm() {
        return {
            pnr_code: '',
            airline_code: 'VN',
            itinerary: '',
            flight_date: '',
            net_price: '',
            selling_price: '',
            raw_net_price: '',
            raw_selling_price: '',

            formatInputAmount(e, field) {
                let val = e.target.value.replace(/\D/g, '');
                let fieldName = 'raw_' + field;
                this[fieldName] = val;

                if (val) {
                    let formatted = Number(val).toLocaleString('vi-VN');
                    this[field] = formatted;
                } else {
                    this[field] = '';
                    e.target.value = '';
                }
            },
        };
    }

    function updateCustomerFields(prefix, quantity, data = []) {
        const container = document.getElementById(prefix + '_customers_container');
        if (!container) return;
        
        container.innerHTML = '';
        quantity = parseInt(quantity) || 1;
        if (quantity < 1) quantity = 1;
        
        for (let i = 0; i < quantity; i++) {
            const row = document.createElement('div');
            row.className = 'row g-3 mb-3';
            
            const customer = data[i] || { name: '', cccd: '' };
            const isRequired = i === 0;
            
            row.innerHTML = `
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary mb-1" style="font-size: 0.75rem;">Họ tên khách hàng ${i + 1} ${isRequired ? '<span class="text-danger">*</span>' : ''}</label>
                    <input type="text" name="customers[${i}][name]" class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: NGUYEN VAN A" ${isRequired ? 'required' : ''} value="${customer.name || ''}" style="border: 1px solid #e2e8f0; text-transform: uppercase;">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary mb-1" style="font-size: 0.75rem;">Số CCCD khách hàng ${i + 1}</label>
                    <input type="text" name="customers[${i}][cccd]" class="form-control rounded-3 py-2 px-3 fw-medium" placeholder="VD: 037xxxxxxxx" value="${customer.cccd || ''}" style="border: 1px solid #e2e8f0;">
                </div>
            `;
            container.appendChild(row);
        }
    }

    function updateServiceFields(prefix, services = [], isBookingPaid = false, isMainPending = false) {
        const container = document.getElementById(prefix + '_services_container');
        if (!container) return;
        container.innerHTML = '';

        if (!Array.isArray(services) || services.length === 0) {
            return;
        }

        services.forEach((svc, index) => {
            let isPaid = false;
            let isPending = false;

            if (isMainPending) {
                // Nếu thanh toán vé chưa được duyệt (pending_approval), mọi dịch vụ đều mở để sửa/xóa
                isPaid = false;
                isPending = true;
            } else if (isBookingPaid) {
                // Nếu vé đã thu tiền (paid):
                // Chỉ khóa dịch vụ có svc.is_paid === true (hoặc 1)
                // Dịch vụ mua thêm sau chưa được duyệt (svc.is_paid === false / 0 / undefined) vẫn cho phép sửa/xóa
                if (svc.is_paid === true || svc.is_paid === 1) {
                    isPaid = true;
                    isPending = false;
                } else {
                    isPaid = false;
                    isPending = true;
                }
            } else {
                isPaid = false;
                isPending = false;
            }

            renderServiceRow(prefix, index, svc.name || '', svc.quantity || 1, svc.price || '', isPaid, isPending);
        });
    }

    function addServiceRow(prefix) {
        const container = document.getElementById(prefix + '_services_container');
        if (!container) return;
        const index = container.querySelectorAll('.service-row').length;
        renderServiceRow(prefix, index, '', 1, '', false, false);
    }

    function removeServiceRow(btn) {
        const row = btn.closest('.service-row');
        if (row) row.remove();
    }

    function renderServiceRow(prefix, index, name = '', quantity = 1, price = '', isPaid = false, isPending = false) {
        const container = document.getElementById(prefix + '_services_container');
        if (!container) return;

        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 align-items-center service-row';
        
        const qtyVal = parseInt(quantity) || 1;
        const priceVal = parseFloat(price) || 0;
        const totalVal = qtyVal * priceVal;
        const formattedPrice = priceVal > 0 ? Number(priceVal).toLocaleString('vi-VN') : '';
        const formattedTotal = totalVal > 0 ? Number(totalVal).toLocaleString('vi-VN') + 'đ' : '0đ';

        if (isPaid) {
            row.innerHTML = `
                <input type="hidden" name="services[${index}][name]" value="${name}">
                <input type="hidden" name="services[${index}][quantity]" value="${qtyVal}">
                <input type="hidden" name="services[${index}][price]" value="${priceVal}">
                <input type="hidden" name="services[${index}][is_paid]" value="1">
                <div class="col-md-5">
                    <input type="text" class="form-control form-control-sm rounded-3 px-3 py-2 fw-medium bg-light text-muted" value="${name}" disabled style="border: 1px solid #cbd5e1;">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control form-control-sm rounded-3 px-2 py-2 text-center fw-medium bg-light text-muted" value="${qtyVal}" disabled style="border: 1px solid #cbd5e1;">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm rounded-3 px-2 py-2 fw-medium bg-light text-muted" value="${formattedPrice} đ" disabled style="border: 1px solid #cbd5e1;">
                </div>
                <div class="col-md-2 text-end d-flex align-items-center justify-content-end gap-1">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1" style="font-size: 0.72rem;" title="Đã thu tiền - Khóa chỉnh sửa">
                        <i class="fas fa-lock me-1"></i>Đã thu
                    </span>
                </div>
            `;
        } else {
            row.innerHTML = `
                <div class="col-md-4">
                    <input type="text" name="services[${index}][name]" class="form-control form-control-sm rounded-3 px-3 py-2 fw-medium" placeholder="Tên dịch vụ (Hành lý, chỗ ngồi...)" value="${name}" style="border: 1px solid #e2e8f0;">
                </div>
                <div class="col-md-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text px-1 text-muted" style="font-size: 0.7rem;">SL</span>
                        <input type="number" name="services[${index}][quantity]" class="form-control form-control-sm px-2 text-center fw-medium service-qty-input" min="1" value="${qtyVal}" oninput="updateServiceRowTotal(this)" style="border: 1px solid #e2e8f0;">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control rounded-start-3 px-2 py-2 fw-medium service-price-display" placeholder="Đơn giá" value="${formattedPrice}" oninput="formatServicePriceInput(this)" style="border: 1px solid #e2e8f0;">
                        <span class="input-group-text fw-bold text-muted px-1" style="font-size: 0.7rem;">đ</span>
                    </div>
                    <input type="hidden" name="services[${index}][price]" class="service-price-raw" value="${priceVal}">
                </div>
                <div class="col-md-2 text-end">
                    <small class="fw-bold text-success service-total-text" style="font-size: 0.75rem;">${formattedTotal}</small>
                </div>
                <div class="col-md-1 text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-1" onclick="removeServiceRow(this)" title="Xóa dịch vụ">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        }

        container.appendChild(row);
    }

    function updateServiceRowTotal(el) {
        const row = el.closest('.service-row');
        if (!row) return;
        const qty = parseInt(row.querySelector('.service-qty-input')?.value) || 1;
        const rawPrice = parseFloat(row.querySelector('.service-price-raw')?.value) || 0;
        const total = qty * rawPrice;
        const totalText = row.querySelector('.service-total-text');
        if (totalText) {
            totalText.innerText = total > 0 ? Number(total).toLocaleString('vi-VN') + 'đ' : '0đ';
        }
    }

    function formatServicePriceInput(el) {
        let val = el.value.replace(/\D/g, '');
        let rawInput = el.closest('.col-md-3')?.querySelector('.service-price-raw');
        if (rawInput) rawInput.value = val;
        if (val) {
            el.value = Number(val).toLocaleString('vi-VN');
        } else {
            el.value = '';
        }
        updateServiceRowTotal(el);
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize dynamic field with 1 customer for Create Modal
        updateCustomerFields('create', 1);
        updateServiceFields('create', []);

        const createQty = document.getElementById('create_quantity');
        if (createQty) {
            createQty.addEventListener('input', function() {
                updateCustomerFields('create', this.value);
            });
        }

        const editQty = document.getElementById('edit_quantity');
        if (editQty) {
            editQty.addEventListener('input', function() {
                const container = document.getElementById('edit_customers_container');
                const inputs = container.querySelectorAll('input');
                const data = [];
                for (let i = 0; i < inputs.length; i += 2) {
                    data.push({
                        name: inputs[i]?.value || '',
                        cccd: inputs[i+1]?.value || ''
                    });
                }
                updateCustomerFields('edit', this.value, data);
            });
        }
    });

    function fillEditModal(booking, updateUrl) {
        document.getElementById('edit_pnr_code').value = booking.pnr_code || '';
        document.getElementById('edit_airline_code').value = booking.airline_code || 'VN';
        document.getElementById('edit_phone').value = booking.phone || '';
        document.getElementById('edit_itinerary').value = booking.itinerary || '';
        document.getElementById('edit_flight_date').value = booking.flight_date ? booking.flight_date.replace(' ', 'T').substring(0, 16) :
            '';
        document.getElementById('edit_seller_id').value = booking.seller_id || '';
        document.getElementById('edit_ticket_fund_id').value = booking.ticket_fund_id || '';
        document.getElementById('edit_trip_type').value = booking.trip_type || '';
        document.getElementById('edit_note').value = booking.note || '';
        document.getElementById('edit_ticket_type').value = booking.ticket_type || 'domestic';

        const quantity = booking.quantity || (Array.isArray(booking.customer_name) ? booking.customer_name.length : 1);
        document.getElementById('edit_quantity').value = quantity;

        const customerData = Array.isArray(booking.customer_name)
            ? booking.customer_name
            : [{ name: booking.customer_name || '', cccd: '' }];

        updateCustomerFields('edit', quantity, customerData);

        const isBookingPaid = booking.customer_payment_status === 'paid';
        const isMainPending = booking.customer_payment_status === 'pending_approval';
        updateServiceFields('edit', booking.services || [], isBookingPaid, isMainPending);

        document.getElementById('editTicketForm').action = updateUrl;
        window.dispatchEvent(new CustomEvent('fill-booking-data', {
            detail: booking
        }));
    }

    function editTicketForm() {

        return {
            net_price: '',
            selling_price: '',
            raw_net_price: '',
            raw_selling_price: '',
            seller_name: '',
            trip_type: '',
            note: '',
            ticket_type: 'domestic',
            showChangeTicket: false,
            change_fee: '',
            fund_fee: '',
            raw_change_fee: '',
            raw_fund_fee: '',

            init() {
                window.addEventListener('fill-booking-data', (e) => {
                    const data = e.detail;
                    this.raw_net_price = data.net_price || '';
                    this.raw_selling_price = data.selling_price || '';
                    this.net_price = data.net_price ? Number(data.net_price).toLocaleString('vi-VN') : '';
                    this.selling_price = data.selling_price ? Number(data.selling_price).toLocaleString(
                        'vi-VN') : '';
                    this.seller_name = data.seller_name || '';
                    this.trip_type = data.trip_type || '';
                    this.note = data.note || '';
                    this.ticket_type = data.ticket_type || 'domestic';

                    this.raw_change_fee = data.change_fee || '';
                    this.raw_fund_fee = data.fund_fee || '';
                    this.change_fee = data.change_fee ? Number(data.change_fee).toLocaleString('vi-VN') : '';
                    this.fund_fee = data.fund_fee ? Number(data.fund_fee).toLocaleString('vi-VN') : '';
                    this.showChangeTicket = (Number(data.change_fee) > 0 || Number(data.fund_fee) > 0);
                });
            },
            formatInputAmount(e, field) {
                let val = e.target.value.replace(/\D/g, '');
                let fieldName = 'raw_' + field;
                this[fieldName] = val;

                if (val) {
                    let formatted = Number(val).toLocaleString('vi-VN');
                    this[field] = formatted;
                } else {
                    this[field] = '';
                    e.target.value = '';
                }
            },
        };
    }

    function confirmDelete(button) {
        const form = button.closest('.delete-booking-form');

        Swal.fire({
            title: 'Xoá vé này?',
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

    /* ============================================================
       COLUMN MAPPER – Import Excel với ánh xạ cột tùy chỉnh cho vé
    ============================================================ */
    const DB_FIELDS = [{
            key: 'pnr_code',
            label: 'Mã PNR',
            required: true,
            type: 'text',
            default: ''
        },
        {
            key: 'airline_code',
            label: 'Hãng HK',
            required: true,
            type: 'text',
            default: 'VN'
        },
        {
            key: 'customer_name',
            label: 'Tên Khách hàng',
            required: true,
            type: 'text',
            default: ''
        },
        {
            key: 'phone',
            label: 'Số điện thoại',
            required: false,
            type: 'text',
            default: ''
        },
        {
            key: 'itinerary',
            label: 'Hành trình',
            required: true,
            type: 'text',
            default: ''
        },
        {
            key: 'flight_date',
            label: 'Ngày bay',
            required: true,
            type: 'text',
            default: ''
        },
        {
            key: 'net_price',
            label: 'Giá Net (Vốn)',
            required: true,
            type: 'number',
            default: 0
        },
        {
            key: 'selling_price',
            label: 'Giá Bán',
            required: true,
            type: 'number',
            default: 0
        },
    ];

    let _mapperFile = null;
    let _mapperRows = [];
    let _excelCols = [];
    let _mapping = {};

    function openColumnMapper(input) {
        const file = input.files[0];
        if (!file) return;
        _mapperFile = file;

        Swal.fire({
            title: 'Đang đọc file...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const reader = new FileReader();
        reader.onload = function(e) {
            try {
                const wb = XLSX.read(new Uint8Array(e.target.result), {
                    type: 'array',
                    cellDates: true,
                    dateNF: 'yyyy-mm-dd'
                });
                const ws = wb.Sheets[wb.SheetNames[0]];
                _mapperRows = XLSX.utils.sheet_to_json(ws, {
                    header: 1,
                    raw: false,
                    dateNF: 'YYYY-MM-DD'
                });

                let headerRowIdx = 0;
                for (let i = 0; i < Math.min(_mapperRows.length, 5); i++) {
                    const nonEmpty = (_mapperRows[i] || []).filter(c => c !== undefined && c !== null && String(c)
                        .trim() !== '');
                    if (nonEmpty.length >= 2) {
                        headerRowIdx = i;
                        break;
                    }
                }

                const headerRow = _mapperRows[headerRowIdx] || [];
                _excelCols = headerRow.map((h, i) => ({
                        idx: i,
                        label: String(h ?? ('Cột ' + (i + 1))).trim()
                    }))
                    .filter(c => c.label !== '');

                _mapperRows = _mapperRows.slice(headerRowIdx + 1).filter(r => (r || []).some(c => c !== undefined &&
                    c !== null && c !== ''));

                Swal.close();
                buildMapperModal();
                new bootstrap.Modal(document.getElementById('columnMapperModal')).show();
            } catch (err) {
                Swal.fire('Lỗi', 'Không thể đọc file: ' + err.message, 'error');
            }
            input.value = '';
        };
        reader.readAsArrayBuffer(file);
    }

    function buildMapperModal() {
        _mapping = {};
        DB_FIELDS.forEach(f => {
            _mapping[f.key] = null;
        });

        const normalize = s => String(s).toLowerCase().replace(/[^a-z0-9]/g, '');
        const keyAliases = {
            pnr_code: ['pnr', 'mapnr', 'madatcho', 'code', 'bookingcode'],
            airline_code: ['hang', 'hanghk', 'hanghangkhong', 'airline', 'carrier'],
            customer_name: ['tenkhach', 'khachhang', 'tenkhachhang', 'customer', 'name'],
            phone: ['sdt', 'sodienthoai', 'phone', 'telephone', 'mobile'],
            itinerary: ['hanhtrinh', 'chuyenbay', 'route', 'sector'],
            flight_date: ['ngaybay', 'ngayd', 'date', 'flightdate'],
            net_price: ['gianet', 'giavon', 'net', 'netprice'],
            selling_price: ['giaban', 'thu', 'thukhach', 'sell', 'sellingprice'],
        };
        const autoMapped = new Set();
        DB_FIELDS.forEach(f => {
            const aliases = keyAliases[f.key] || [normalize(f.label)];
            for (const col of _excelCols) {
                if (!autoMapped.has(col.idx) && aliases.includes(normalize(col.label))) {
                    _mapping[f.key] = col.idx;
                    autoMapped.add(col.idx);
                    break;
                }
            }
        });

        const unmappedCols = _excelCols.filter(c => !autoMapped.has(c.idx));
        const unmappedFields = DB_FIELDS.filter(f => _mapping[f.key] === null);
        unmappedFields.forEach((f, i) => {
            if (i < unmappedCols.length) {
                _mapping[f.key] = unmappedCols[i].idx;
            }
        });

        renderMapperModal();
    }

    function renderMapperModal() {
        const mappedIdxs = new Set(Object.values(_mapping).filter(v => v !== null));

        const srcBox = document.getElementById('excelColumns');
        srcBox.innerHTML = '';
        document.getElementById('excelColCount').textContent = _excelCols.length + ' cột';
        _excelCols.forEach(col => {
            if (mappedIdxs.has(col.idx)) return;
            const chip = makeChip(col);
            srcBox.appendChild(chip);
        });
        if (!srcBox.children.length) {
            srcBox.innerHTML = '<span class="text-muted small fst-italic">Tất cả cột đã được ánh xạ</span>';
        }

        const slotsBox = document.getElementById('dbFieldSlots');
        slotsBox.innerHTML = '';
        DB_FIELDS.forEach(field => {
            const mappedCol = _excelCols.find(c => c.idx === _mapping[field.key]);
            const col = document.createElement('div');
            col.className = 'col-md-6 col-lg-4';
            col.innerHTML = `
                <div class="db-slot rounded-3 border p-3 h-100 ${ field.required ? 'border-primary-subtle' : 'border-secondary-subtle' }"
                     style="background:${ field.required ? '#eff6ff' : '#f8f9fa' }; min-height:96px;"
                     data-field="${field.key}"
                     ondragover="slotDragOver(event)"
                     ondragleave="slotDragLeave(event)"
                     ondrop="dropToSlot(event, '${field.key}')">
                    <div class="d-flex align-items-center mb-2">
                        <span class="fw-bold small text-dark">${field.label}</span>
                        ${ field.required ? '<span class="text-primary ms-1 small">*</span>' : '' }
                        ${ field.type === 'number' ? '<span class="badge bg-info bg-opacity-15 text-white ms-auto" style="font-size:.6rem;">Số</span>' : '' }
                    </div>
                    <div class="slot-drop-area" id="slot-${field.key}">
                        ${ mappedCol
                            ? `<div class="d-flex align-items-center gap-1">${chipHTML(mappedCol)}<button class="btn btn-link btn-sm p-0 ms-1 text-danger" onclick="unmapField('${field.key}')" title="Bỏ ánh xạ"><i class="fas fa-times-circle"></i></button></div>`
                            : `<div class="drop-placeholder text-muted small fst-italic text-center py-1" style="border:2px dashed #dee2e6; border-radius:8px;">Kéo cột vào đây</div>` }
                    </div>
                </div>`;
            slotsBox.appendChild(col);
        });

        updateNotice();
    }

    const CHIP_COLORS = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#14b8a6', '#f43f5e'];

    function chipColor(idx) {
        return CHIP_COLORS[idx % CHIP_COLORS.length];
    }

    function chipHTML(col) {
        const c = chipColor(col.idx);
        return `<span class="excel-chip badge rounded-pill fw-semibold px-3 py-1"
                    style="background:${c}20; color:${c}; border:1.5px solid ${c}40; font-size:.75rem; white-space:nowrap; max-width:160px; overflow:hidden; text-overflow:ellipsis;"
                    title="${col.label}">${col.label}</span>`;
    }

    function makeChip(col) {
        const c = chipColor(col.idx);
        const span = document.createElement('span');
        span.className = 'excel-chip badge rounded-pill fw-semibold px-3 py-2';
        span.style.cssText =
            `background:${c}20; color:${c}; border:1.5px solid ${c}40; font-size:.78rem; cursor:grab; white-space:nowrap; max-width:180px; overflow:hidden; text-overflow:ellipsis; user-select:none;`;
        span.title = col.label;
        span.textContent = col.label;
        span.draggable = true;
        span.dataset.colIdx = col.idx;
        span.dataset.colLabel = col.label;
        span.addEventListener('dragstart', e => {
            e.dataTransfer.setData('colIdx', col.idx);
            e.dataTransfer.setData('colLabel', col.label);
            span.style.opacity = '0.5';
        });
        span.addEventListener('dragend', () => {
            span.style.opacity = '1';
        });
        return span;
    }

    function slotDragOver(e) {
        e.preventDefault();
        e.currentTarget.style.background = '#dbeafe';
        e.currentTarget.style.borderColor = '#3b82f6';
    }

    function slotDragLeave(e) {
        const field = DB_FIELDS.find(f => f.key === e.currentTarget.dataset.field);
        e.currentTarget.style.background = field?.required ? '#eff6ff' : '#f8f9fa';
        e.currentTarget.style.borderColor = '';
    }

    function dropToSlot(e, fieldKey) {
        e.preventDefault();
        const colIdx = parseInt(e.dataTransfer.getData('colIdx'));
        if (isNaN(colIdx)) return;

        Object.keys(_mapping).forEach(k => {
            if (_mapping[k] === colIdx) _mapping[k] = null;
        });
        _mapping[fieldKey] = colIdx;
        renderMapperModal();
    }

    function dropBackToSource(e) {
        e.preventDefault();
        const colIdx = parseInt(e.dataTransfer.getData('colIdx'));
        if (isNaN(colIdx)) return;
        Object.keys(_mapping).forEach(k => {
            if (_mapping[k] === colIdx) _mapping[k] = null;
        });
        renderMapperModal();
    }

    function unmapField(fieldKey) {
        _mapping[fieldKey] = null;
        renderMapperModal();
    }

    function updateNotice() {
        const missing = DB_FIELDS.filter(f => f.required && _mapping[f.key] === null).map(f => f.label);
        const notice = document.getElementById('mapperNotice');
        const noticeT = document.getElementById('mapperNoticeText');
        const btn = document.getElementById('confirmImportBtn');
        if (missing.length) {
            notice.className = 'alert alert-warning border-0 rounded-3 small py-2 mt-4';
            noticeT.textContent = 'Chưa ánh xạ cột bắt buộc: ' + missing.join(', ');
            btn.disabled = true;
        } else {
            notice.className = 'alert alert-info border-0 rounded-3 small py-2 mt-4';
            noticeT.textContent = 'Ánh xạ hợp lệ! Nhấn "Xác nhận Nhập" để tiến hành import ' + _mapperRows.length +
                ' dòng dữ liệu.';
            btn.disabled = false;
        }
    }

    function cancelColumnMapper() {
        bootstrap.Modal.getInstance(document.getElementById('columnMapperModal'))?.hide();
        _mapperFile = null;
        _mapperRows = [];
        _excelCols = [];
        _mapping = {};
    }

    async function confirmImport() {
        const parseNum = val => {
            if (typeof val === 'number') return val;
            if (!val) return 0;
            let s = String(val).trim().replace(/\s+/g, '');
            if (s.includes(',') && s.includes('.')) {
                s = s.lastIndexOf(',') > s.lastIndexOf('.') ? s.replace(/\./g, '').replace(',', '.') : s
                    .replace(/,/g, '');
            } else if (s.includes(',')) {
                s = (s.match(/,/g).length > 1 || s.length - s.lastIndexOf(',') === 4) ? s.replace(/,/g, '') : s
                    .replace(',', '.');
            }
            return parseFloat(s) || 0;
        };

        const payloadData = [];
        _mapperRows.forEach(r => {
            const getValue = (idx, type, def) => {
                if (idx === null || idx === undefined) return def;
                const v = r[idx];
                if (type === 'number') return parseNum(v) ?? def;
                return (v === undefined || v === null) ? (def ?? '') : String(v).trim();
            };

            const pnr_code = getValue(_mapping.pnr_code, 'text', '');
            const customer_name = getValue(_mapping.customer_name, 'text', '');
            const phone = getValue(_mapping.phone, 'text', '');

            if (!pnr_code && !customer_name) return;

            let flight_date = getValue(_mapping.flight_date, 'text', '');

            payloadData.push({
                pnr_code,
                airline_code: getValue(_mapping.airline_code, 'text', 'VN'),
                customer_name,
                phone,
                itinerary: getValue(_mapping.itinerary, 'text', ''),
                flight_date,
                net_price: getValue(_mapping.net_price, 'number', 0),
                selling_price: getValue(_mapping.selling_price, 'number', 0),
            });
        });

        if (!payloadData.length) {
            Swal.fire('Lỗi', 'Không tìm thấy dòng dữ liệu hợp lệ.', 'warning');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('columnMapperModal'))?.hide();

        Swal.fire({
            title: 'Đang gửi dữ liệu...',
            text: `Sẵn sàng import ${payloadData.length} vé.`,
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const response = await fetch("{{ route('admin.travel-ticket.import-json') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    bookings: payloadData
                })
            });
            const result = await response.json();
            if (result.success || response.ok) {
                Swal.fire('Thành công', result.message || 'Đã import thành công!', 'success').then(() => window
                    .location.reload());
            } else {
                Swal.fire('Lỗi', result.message || 'Có lỗi xảy ra trong quá trình import.', 'error');
            }
        } catch (err) {
            Swal.fire('Lỗi', 'Có lỗi xử lý hoặc route import chưa được cấu hình ở Backend.', 'error');
        }
    }

    function openIssueTicketActionModal(actionUrl, pnrCode) {
        let form = document.getElementById('issueTicketActionForm');
        form.action = actionUrl;
        document.getElementById('issue_pnr_code').value = pnrCode && pnrCode !== 'null' ? pnrCode : '';
    }

    function handlePaymentStatusChange(selectEl, bookingId, pnrCode, netPrice) {
        if (selectEl.value === 'refunded') {
            document.getElementById('refund-booking-id').value = bookingId;
            document.getElementById('refund-pnr-code').innerText = pnrCode && pnrCode !== 'null' ? pnrCode : 'N/A';
            
            var amountInput = document.getElementById('refund-amount-input');
            amountInput.value = '';
            amountInput.max = netPrice;
            document.getElementById('refund-amount-display').value = '';
            document.getElementById('refund-amount-max-text').innerText = Number(netPrice).toLocaleString('vi-VN') + 'đ';
            
            // Show bootstrap modal
            var modalEl = document.getElementById('refundModal');
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
            
            // Reset to original value
            selectEl.value = selectEl.getAttribute('data-prev-val');
        } else {
            selectEl.form.submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var refundForm = document.getElementById('refundForm');
        if (refundForm) {
            refundForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var amountInput = document.getElementById('refund-amount-input');
                var refundAmount = parseFloat(amountInput.value) || 0;
                var maxAmount = parseFloat(amountInput.max) || 0;
                if (refundAmount > maxAmount) {
                    Swal.fire('Lỗi', 'Số tiền hoàn không được vượt quá giá Net của vé (' + maxAmount.toLocaleString('vi-VN') + 'đ)', 'error');
                    return;
                }
                var bookingId = document.getElementById('refund-booking-id').value;
                var actionUrl = "{{ route('admin.travel-ticket.update_status', ':id') }}".replace(':id', bookingId);
                this.action = actionUrl;
                this.submit();
            });
        }

        var amountDisplay = document.getElementById('refund-amount-display');
        if (amountDisplay) {
            amountDisplay.addEventListener('input', function(e) {
                var rawVal = e.target.value.replace(/\D/g, '');
                document.getElementById('refund-amount-input').value = rawVal;
                if (rawVal) {
                    e.target.value = Number(rawVal).toLocaleString('vi-VN');
                } else {
                    e.target.value = '';
                }
            });
        }
    });
</script>

<!-- Issue Ticket Action Modal -->
<div class="modal fade" id="issueTicketActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header px-4 py-3 text-white" style="background-color: #4e73df;">
                <h5 class="modal-title fw-bold mb-0"><i class="fas fa-ticket-alt me-2"></i> Xuất vé</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="issueTicketActionForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <!-- Always set status to issued when issuing ticket -->
                    <input type="hidden" name="status" value="issued">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary text-uppercase">Mã đặt chỗ (PNR) <span class="text-danger">*</span></label>
                        <input type="text" name="pnr_code" id="issue_pnr_code" class="form-control" required placeholder="VD: VN1234">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary text-uppercase">Chọn Quỹ Vé <span class="text-danger">*</span></label>
                        <select name="ticket_fund_id" class="form-select" required>
                            <option value="">-- Vui lòng chọn quỹ --</option>
                            @foreach($ticketFunds ?? [] as $fund)
                                <option value="{{ $fund->id }}">{{ $fund->name }} (Dư: {{ number_format($fund->balance) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4">Xác nhận xuất vé</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<div class="modal fade" id="refundModal" tabindex="-1" aria-labelledby="refundModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header px-4 py-3 text-white bg-danger">
                <h5 class="modal-title fw-bold mb-0" id="refundModalLabel">
                    <i class="fas fa-undo me-2"></i> Nhập tiền hoàn vé - PNR: <span id="refund-pnr-code"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="refundForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="customer_payment_status" value="refunded">
                    <input type="hidden" id="refund-booking-id" name="booking_id">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary text-uppercase">Số tiền hoàn cho khách (VNĐ) <span class="text-danger">*</span> <span class="text-danger fw-bold">(Tối đa: <span id="refund-amount-max-text">0</span>)</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="refund-amount-display" required placeholder="Nhập số tiền hoàn...">
                            <span class="input-group-text fw-bold text-muted">VNĐ</span>
                        </div>
                        <input type="hidden" id="refund-amount-input" name="refund_amount">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger fw-bold px-4">Xác nhận hoàn tiền</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


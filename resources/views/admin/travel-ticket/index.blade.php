@extends('layouts.admin')

@section('title', 'Du lịch & Vé Máy bay')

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

    <div x-data="{
        tab: (new URLSearchParams(window.location.search)).get('tab') || '{{ $tab ?? 'ticketing' }}',
        switchTab(name) {
            this.tab = name;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', name);
            history.replaceState(null, '', url.toString());
        }
    }" class="d-flex flex-column">

        {{-- header --}}
        <div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-0 text-gray-800 fw-bold">Du lịch & Vé Máy bay</h1>
                    <p class="mb-0 text-muted small">
                        Quản lý Booking vé, Điều hành Tour và Doanh thu lữ hành
                    </p>
                </div>

            </div>

            {{-- Tab Switcher --}}
            <div class="mb-3 d-flex flex-wrap gap-4 align-items-center">
                <ul class="nav nav-pills nav-pills-tech" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link mt-2"
                            :class="tab === 'ticketing' ? 'text-white' : 'text-muted bg-transparent'"
                            :style="tab === 'ticketing' ? 'background-color: #4e73df;' : ''" @click="switchTab('ticketing')">
                            <i class="fas fa-ticket-alt me-1"></i> Phòng Vé (Ticketing)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link mt-2"
                            :class="tab === 'tours' ? 'text-white' : 'text-muted bg-transparent'"
                            :style="tab === 'tours' ? 'background-color: #4e73df;' : ''" @click="switchTab('tours')">
                            <i class="fas fa-map-signs me-1"></i> Điều hành Tour
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Content Area --}}
        <div class="flex-grow-1 my-2" style="overflow-y: auto;">
            <div x-show="tab === 'ticketing'" x-cloak>
                @include('admin.travel-ticket.tabs.ticketing')
            </div>

            <div x-show="tab === 'tours'" x-cloak>
                @include('admin.travel-ticket.tabs.tours')
            </div>
        </div>
    </div>

    <style>
        .transition {
            transition: all 0.2s ease;
        }

        .rounded-4 {
            border-radius: 12px !important;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Màu chủ đạo tuỳ chỉnh */
        .bg-system-primary {
            background-color: #0056B3 !important;
        }

        .text-system-primary {
            color: #0056B3 !important;
        }

        .btn-system-primary {
            background-color: #0056B3;
            color: white;
            border: none;
        }

        .btn-system-primary:hover {
            background-color: #004494;
            color: white;
        }

        .btn-outline-system-primary {
            border-color: #0056B3;
            color: #0056B3;
        }

        .btn-outline-system-primary:hover {
            background-color: #0056B3;
            color: white;
        }

        /* Ẩn thanh scroll */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.02);
            border-radius: 10px;
        }

        /* Custom styles for tour costs tabs */
        #tourCostsTabs {
            border-bottom: 2px solid #e5e7eb;
        }
        #tourCostsTabs .nav-link {
            color: #4b5563;
            border: none;
            border-bottom: 3px solid transparent;
            background: transparent;
            transition: all 0.2s ease;
            font-weight: 600;
        }
        #tourCostsTabs .nav-link:hover {
            color: #1e3a8a;
            border-bottom-color: #cbd5e1;
        }
        #tourCostsTabs .nav-link.active {
            color: #1e3a8a;
            border-bottom-color: #1e3a8a;
            background: transparent;
        }
    </style>

    <!-- Modal Xem Chi Tiết Tour (Read-only) -->
    <div class="modal fade" id="viewTourModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
                <div class="modal-header border-bottom px-4 py-3 text-white" style="background-color: #1f2937;">
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-route"></i>
                        Thông Tin Chi Tiết Tour (Xem thông tin)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 bg-white" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-info-circle me-1"></i>Thông tin tổng quan
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <span class="text-secondary small d-block">TÊN TOUR</span>
                            <span id="v_tour_name" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-secondary small d-block">MÃ TOUR</span>
                            <span id="v_tour_code" class="fw-bold text-primary fs-6">-</span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-secondary small d-block">LOẠI TOUR</span>
                            <span id="v_tour_type" class="fw-bold text-dark fs-6">-</span>
                        </div>

                        <div class="col-md-3">
                            <span class="text-secondary small d-block">NGÀY KHỞI HÀNH</span>
                            <span id="v_tour_dep_date" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-secondary small d-block">THỜI LƯỢNG</span>
                            <span id="v_tour_duration" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-secondary small d-block">ĐIỂM ĐẾN</span>
                            <span id="v_tour_destination" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-secondary small d-block">SỐ CHỖ TỐI ĐA</span>
                            <span id="v_tour_max_pax" class="fw-bold text-dark fs-6">-</span>
                        </div>

                        <div class="col-md-6">
                            <span class="text-secondary small d-block">CÁN BỘ PHỤ TRÁCH</span>
                            <span id="v_tour_in_charge" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary small d-block mb-1">TRẠNG THÁI</span>
                            <span id="v_tour_status" class="badge rounded-pill px-3 py-1 mt-1 fs-7">-</span>
                        </div>
                        <div class="col-md-6" id="v_tour_deposit_container" style="display: none;">
                            <span class="text-secondary small d-block">SỐ TIỀN CỌC</span>
                            <span id="v_tour_deposit_amount" class="fw-bold text-info fs-6">-</span>
                        </div>
                        <div class="col-md-6" id="v_tour_remaining_container" style="display: none;">
                            <span class="text-secondary small d-block">SỐ TIỀN CÒN PHẢI THU</span>
                            <span id="v_tour_remaining_amount" class="fw-bold text-danger fs-6">-</span>
                        </div>
                    </div>

                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-coins me-1"></i>Thông tin cấu hình giá
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">GIÁ TOUR (GIÁ GỐC)</span>
                            <span id="v_tour_price" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">GIÁ TRÊN WEBSITE</span>
                            <span id="v_tour_web_price" class="fw-bold text-success fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">GIÁ KHUYẾN MÃI</span>
                            <span id="v_tour_promo_price" class="fw-bold text-danger fs-6">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary small d-block">GIÁ TRẺ EM (2 - 12 TUỔI)</span>
                            <span id="v_tour_children_price" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary small d-block">GIÁ EM BÉ (DƯỚI 2 TUỔI)</span>
                            <span id="v_tour_baby_price" class="fw-bold text-dark fs-6">-</span>
                        </div>
                    </div>

                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase mt-4" style="font-size: 0.9rem;">
                        <i class="fas fa-file-invoice-dollar me-1"></i>Chi phí &amp; Vật tư cấp phát
                    </div>

                    <ul class="nav nav-tabs nav-fill mb-3" id="tourCostsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold text-uppercase py-2" id="mng-costs-tab" data-bs-toggle="tab" data-bs-target="#mng-costs-panel" type="button" role="tab" aria-controls="mng-costs-panel" aria-selected="true" style="font-size: 0.8rem;">
                                <i class="fas fa-tasks me-1"></i> CP Quản lý
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold text-uppercase py-2" id="srv-costs-tab" data-bs-toggle="tab" data-bs-target="#srv-costs-panel" type="button" role="tab" aria-controls="srv-costs-panel" aria-selected="false" style="font-size: 0.8rem;">
                                <i class="fas fa-concierge-bell me-1"></i> CP Dịch vụ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold text-uppercase py-2" id="mat-costs-tab" data-bs-toggle="tab" data-bs-target="#mat-costs-panel" type="button" role="tab" aria-controls="mat-costs-panel" aria-selected="false" style="font-size: 0.8rem;">
                                <i class="fas fa-boxes me-1"></i> Vật tư cấp phát
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="tourCostsTabsContent">
                        <!-- CP Quản lý Panel -->
                        <div class="tab-pane fade show active" id="mng-costs-panel" role="tabpanel" aria-labelledby="mng-costs-tab">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover table-striped align-middle mb-0" style="font-size: 0.85rem;">
                                    <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.75rem;">
                                        <tr>
                                            <th class="ps-3" style="width: 50px;">STT</th>
                                            <th>Tên chi phí</th>
                                            <th class="text-end pe-3" style="width: 200px;">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody id="v_mng_costs_body">
                                        <!-- Will be populated dynamically -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-light fw-bold">
                                            <td colspan="2" class="text-end ps-3">Tổng cộng:</td>
                                            <td id="v_mng_costs_total" class="text-end pe-3 text-primary">-</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- CP Dịch vụ Panel -->
                        <div class="tab-pane fade" id="srv-costs-panel" role="tabpanel" aria-labelledby="srv-costs-tab">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover table-striped align-middle mb-0" style="font-size: 0.85rem;">
                                    <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.75rem;">
                                        <tr>
                                            <th class="ps-3" style="width: 50px;">STT</th>
                                            <th>Tên dịch vụ</th>
                                            <th>Nhà cung cấp</th>
                                            <th>Đơn vị</th>
                                            <th class="text-center">Số lượng</th>
                                            <th class="text-end">Đơn giá</th>
                                            <th class="text-end pe-3">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody id="v_srv_costs_body">
                                        <!-- Will be populated dynamically -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-light fw-bold">
                                            <td colspan="6" class="text-end ps-3">Tổng cộng:</td>
                                            <td id="v_srv_costs_total" class="text-end pe-3 text-primary">-</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Vật tư cấp phát Panel -->
                        <div class="tab-pane fade" id="mat-costs-panel" role="tabpanel" aria-labelledby="mat-costs-tab">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover table-striped align-middle mb-0" style="font-size: 0.85rem;">
                                    <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.75rem;">
                                        <tr>
                                            <th class="ps-3" style="width: 50px;">STT</th>
                                            <th>Kho vật tư</th>
                                            <th>Số phiếu</th>
                                            <th>Người xuất</th>
                                            <th>Chi tiết cấp phát</th>
                                            <th class="text-end pe-3" style="width: 180px;">Tổng tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody id="v_mat_costs_body">
                                        <!-- Will be populated dynamically -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-light fw-bold">
                                            <td colspan="5" class="text-end ps-3">Tổng cộng:</td>
                                            <td id="v_mat_costs_total" class="text-end pe-3 text-primary">-</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-2 border-top">
                    <button type="button" class="btn btn-secondary rounded-3 px-4 fw-medium" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xem Chi Tiết Vé (Read-only) -->
    <div class="modal fade" id="viewTicketModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #ffffff;">
                <div class="modal-header border-bottom px-4 py-3 text-white" style="background-color: #1e3a8a;">
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-ticket-alt"></i>
                        Thông Tin Chi Tiết Vé (Xem thông tin)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 bg-white" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-plane-departure me-1"></i>Thông tin chuyến bay
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">MÃ ĐẶT CHỖ (PNR)</span>
                            <span id="vt_pnr" class="fw-bold text-primary fs-5">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">HÃNG HÀNG KHÔNG</span>
                            <span id="vt_airline" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">HÀNH TRÌNH</span>
                            <span id="vt_itinerary" class="fw-bold text-dark fs-6">-</span>
                        </div>

                        <div class="col-md-4">
                            <span class="text-secondary small d-block">NGÀY BAY</span>
                            <span id="vt_flight_date" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">LOẠI VÉ</span>
                            <span id="vt_trip_type" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">TUYẾN BAY</span>
                            <span id="vt_ticket_type" class="fw-bold text-dark fs-6">-</span>
                        </div>
                    </div>

                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-user-tie me-1"></i>Thông tin mua bán
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">TÊN KHÁCH HÀNG</span>
                            <span id="vt_customer_name" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">SỐ ĐIỆN THOẠI</span>
                            <span id="vt_phone" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block">NGƯỜI BÁN</span>
                            <span id="vt_seller" class="fw-bold text-dark fs-6">-</span>
                        </div>

                        <div class="col-md-4">
                            <span class="text-secondary small d-block">QUỸ VÉ SỬ DỤNG</span>
                            <span id="vt_ticket_fund" class="fw-bold text-dark fs-6">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block mb-1">THANH TOÁN KHÁCH</span>
                            <span id="vt_payment_status" class="badge rounded-pill px-3 py-1 mt-1 fs-7">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-secondary small d-block mb-1">TRẠNG THÁI VÉ</span>
                            <span id="vt_status" class="badge rounded-pill px-3 py-1 mt-1 fs-7">-</span>
                        </div>
                    </div>

                    <div class="fw-bold text-primary mb-3 pb-2 border-bottom text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-hand-holding-usd me-1"></i>Chi tiết tài chính
                    </div>
                    <div class="border rounded-3 p-3 mb-4 bg-light">
                        <div class="row text-center">
                            <div class="col-4 border-end">
                                <span class="text-secondary small d-block">GIÁ NET (VỐN)</span>
                                <span id="vt_net_price" class="fw-bold text-dark fs-5">0đ</span>
                            </div>
                            <div class="col-4 border-end">
                                <span class="text-secondary small d-block">GIÁ BÁN (THU KHÁCH)</span>
                                <span id="vt_selling_price" class="fw-bold text-primary fs-5">0đ</span>
                            </div>
                            <div class="col-4">
                                <span class="text-secondary small d-block">LỢI NHUẬN (LÃI)</span>
                                <span id="vt_profit" class="fw-bold text-success fs-5">0đ</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <span class="text-secondary small d-block">GHI CHÚ</span>
                        <div id="vt_note" class="p-3 border rounded-3 bg-light bg-opacity-50 mt-1" style="font-style: italic; min-height: 50px;">-</div>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-2 border-top">
                    <button type="button" class="btn btn-secondary rounded-3 px-4 fw-medium" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function formatCurrency(value) {
            if (!value) return '0 đ';
            return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
        }

        function showTourViewModal(tour) {
            document.getElementById('v_tour_name').innerText = tour.name || '—';
            document.getElementById('v_tour_code').innerText = tour.tour_code || '—';
            document.getElementById('v_tour_type').innerText = tour.type === 'DOMESTIC' ? 'Trong nước' : 'Nước ngoài';
            
            let depDate = '—';
            if (tour.departure_date) {
                const dateParts = String(tour.departure_date).substring(0, 10).split('-');
                if (dateParts.length === 3) {
                    depDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
                }
            }
            document.getElementById('v_tour_dep_date').innerText = depDate;
            document.getElementById('v_tour_duration').innerText = tour.duration || '—';
            document.getElementById('v_tour_destination').innerText = tour.destination || '—';
            document.getElementById('v_tour_max_pax').innerText = tour.max_participants ? tour.max_participants + ' khách' : 'Không giới hạn';
            
            const inCharge = tour.in_charge || tour.in_charge_relation || null;
            document.getElementById('v_tour_in_charge').innerText = inCharge ? (inCharge.name + (inCharge.code ? ` (${inCharge.code})` : '')) : 'Chưa phân công';
            
            // Status styling
            const status = tour.status || 'open';
            const statusEl = document.getElementById('v_tour_status');
            statusEl.innerText = status === 'open' ? 'ĐANG NHẬN KHÁCH' : 
                                 (status === 'operating' ? 'ĐANG KHỞI HÀNH' : 
                                 (status === 'locked' ? 'ĐÃ CHỐT' : 
                                 (status === 'end' ? 'KẾT THÚC' : 
                                 (status === 'đã cọc' ? 'ĐÃ CỌC' : 
                                 (status === 'cọc chưa đủ' ? 'CỌC CHƯA ĐỦ' : 
                                 (status === 'đã thanh toán' ? 'ĐÃ THANH TOÁN' : 
                                 (status === 'thanh toán chưa đủ' ? 'THANH TOÁN CHƯA ĐỦ' : status.toUpperCase())))))));
            statusEl.className = 'badge rounded-pill px-3 py-1 mt-1 fs-7';
            if (status === 'open') statusEl.classList.add('bg-success', 'text-white');
            else if (status === 'operating') statusEl.classList.add('bg-primary', 'text-white');
            else if (status === 'locked') statusEl.classList.add('bg-warning', 'text-dark');
            else if (status === 'end') statusEl.classList.add('bg-secondary', 'text-white');
            else if (status === 'đã cọc') statusEl.classList.add('bg-info', 'text-white');
            else if (status === 'cọc chưa đủ') statusEl.classList.add('bg-warning', 'text-dark');
            else if (status === 'đã thanh toán') statusEl.classList.add('bg-success', 'text-white');
            else if (status === 'thanh toán chưa đủ') statusEl.classList.add('bg-warning', 'text-dark');
            else statusEl.classList.add('bg-dark', 'text-white');

            const depositContainer = document.getElementById('v_tour_deposit_container');
            const depositAmountEl = document.getElementById('v_tour_deposit_amount');
            const remainingContainer = document.getElementById('v_tour_remaining_container');
            const remainingAmountEl = document.getElementById('v_tour_remaining_amount');
            
            if (status === 'đã cọc' || status === 'cọc chưa đủ') {
                depositContainer.style.display = 'block';
                depositAmountEl.innerText = formatCurrency(tour.deposit_amount);
                
                // Calculate total revenue
                let tourRevenue = 0;
                const tourCustomers = tour.tour_customers || tour.tourCustomers || [];
                tourCustomers.forEach(customer => {
                    let adultCost = (parseFloat(tour.price) || 0) * (parseInt(customer.adult_count) || 0);
                    let childCost = (parseFloat(tour.price) || 0) * (parseInt(customer.child_count) || 0) * (parseInt(tour.children_price) || 0) / 100;
                    let infantCost = (parseFloat(tour.price) || 0) * (parseInt(customer.infant_count) || 0) * (parseInt(tour.baby_price) || 0) / 100;
                    tourRevenue += adultCost + childCost + infantCost;
                });
                
                if (remainingContainer) remainingContainer.style.display = 'block';
                if (remainingAmountEl) remainingAmountEl.innerText = formatCurrency(tourRevenue - (parseFloat(tour.deposit_amount) || 0));
            } else {
                depositContainer.style.display = 'none';
                depositAmountEl.innerText = '—';
                if (remainingContainer) remainingContainer.style.display = 'none';
                if (remainingAmountEl) remainingAmountEl.innerText = '—';
            }

            // Prices formatting
            document.getElementById('v_tour_price').innerText = formatCurrency(tour.price);
            document.getElementById('v_tour_web_price').innerText = formatCurrency(tour.web_price);
            document.getElementById('v_tour_promo_price').innerText = formatCurrency(tour.web_promotional_price);
            
            document.getElementById('v_tour_children_price').innerText = tour.children_price ? tour.children_price + '%' : '—';
            document.getElementById('v_tour_baby_price').innerText = tour.baby_price ? tour.baby_price + '%' : '—';

            // Reset active tab to first tab when opening
            const firstTabEl = document.querySelector('#tourCostsTabs button[data-bs-target="#mng-costs-panel"]');
            if (firstTabEl) {
                const tabTrigger = new bootstrap.Tab(firstTabEl);
                tabTrigger.show();
            }

            // Populate Management Costs
            const mngCosts = tour.management_costs || tour.managementCosts || [];
            const mngBody = document.getElementById('v_mng_costs_body');
            mngBody.innerHTML = '';
            let mngTotal = 0;
            if (mngCosts.length === 0) {
                mngBody.innerHTML = `<tr><td colspan="3" class="text-center text-muted py-3">Không có chi phí quản lý</td></tr>`;
            } else {
                mngCosts.forEach((item, index) => {
                    const price = parseFloat(item.total_price) || 0;
                    mngTotal += price;
                    mngBody.innerHTML += `
                        <tr>
                            <td class="ps-3 text-secondary">${index + 1}</td>
                            <td class="fw-medium text-dark">${item.name || '—'}</td>
                            <td class="text-end pe-3 fw-bold text-dark">${formatCurrency(price)}</td>
                        </tr>
                    `;
                });
            }
            document.getElementById('v_mng_costs_total').innerText = formatCurrency(mngTotal);

            // Populate Service Costs
            const srvCosts = tour.service_costs || tour.serviceCosts || [];
            const srvBody = document.getElementById('v_srv_costs_body');
            srvBody.innerHTML = '';
            let srvTotal = 0;
            if (srvCosts.length === 0) {
                srvBody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-3">Không có chi phí dịch vụ</td></tr>`;
            } else {
                srvCosts.forEach((item, index) => {
                    const qty = parseInt(item.quantity) || 0;
                    const price = parseFloat(item.price) || 0;
                    const total = parseFloat(item.total_price) || (qty * price);
                    srvTotal += total;
                    srvBody.innerHTML += `
                        <tr>
                            <td class="ps-3 text-secondary">${index + 1}</td>
                            <td class="fw-medium text-dark">${item.name || '—'}</td>
                            <td class="text-dark">${item.supplier || '—'}</td>
                            <td class="text-secondary">${item.unit || '—'}</td>
                            <td class="text-center text-dark">${qty}</td>
                            <td class="text-end text-dark">${formatCurrency(price)}</td>
                            <td class="text-end pe-3 fw-bold text-dark">${formatCurrency(total)}</td>
                        </tr>
                    `;
                });
            }
            document.getElementById('v_srv_costs_total').innerText = formatCurrency(srvTotal);

            // Populate Material Costs
            const matCosts = tour.material_costs || tour.materialCosts || [];
            const matBody = document.getElementById('v_mat_costs_body');
            matBody.innerHTML = '';
            let matTotal = 0;
            if (matCosts.length === 0) {
                matBody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-3">Không có vật tư cấp phát</td></tr>`;
            } else {
                matCosts.forEach((item, index) => {
                    const wr = item.warehouse_record || item.warehouseRecord || null;
                    const warehouseName = wr && wr.warehouse ? (wr.warehouse.name || '—') : '—';
                    const voucherNo = wr ? (wr.voucher_no || '—') : '—';
                    const exporter = wr ? (wr.exporter || '—') : '—';
                    const totalPrice = parseFloat(item.total_price) || 0;
                    matTotal += totalPrice;
                    
                    // Parse out_data and prices_data to build issuance details
                    let detailHtml = '<ul class="mb-0 ps-3 text-secondary" style="font-size: 0.8rem;">';
                    let hasDetails = false;
                    if (wr && wr.out_data) {
                        const outData = typeof wr.out_data === 'string' ? JSON.parse(wr.out_data) : wr.out_data;
                        const pricesData = item.prices_data ? (typeof item.prices_data === 'string' ? JSON.parse(item.prices_data) : item.prices_data) : {};
                        
                        Object.keys(outData).forEach(key => {
                            const qty = parseInt(outData[key]) || 0;
                            if (qty > 0) {
                                hasDetails = true;
                                const unitPrice = parseFloat(pricesData[key]) || 0;
                                const subTotal = qty * unitPrice;
                                
                                // Format size label from key
                                let sizeLabel = key;
                                if (key.endsWith('_default')) {
                                    sizeLabel = key.substring(0, key.length - 8);
                                } else if (key.includes('_')) {
                                    const parts = key.split('_');
                                    sizeLabel = `${parts[0]} (${parts[1]})`;
                                }
                                
                                detailHtml += `<li><strong>${sizeLabel}</strong>: ${qty} x ${formatCurrency(unitPrice)} = <span class="text-dark fw-medium">${formatCurrency(subTotal)}</span></li>`;
                            }
                        });
                    }
                    detailHtml += '</ul>';
                    if (!hasDetails) {
                        detailHtml = '<span class="text-muted italic" style="font-size: 0.8rem;">Không có chi tiết</span>';
                    }
                    
                    matBody.innerHTML += `
                        <tr>
                            <td class="ps-3 text-secondary">${index + 1}</td>
                            <td class="fw-medium text-dark">${warehouseName}</td>
                            <td class="text-primary fw-medium">${voucherNo}</td>
                            <td class="text-dark">${exporter}</td>
                            <td>${detailHtml}</td>
                            <td class="text-end pe-3 fw-bold text-dark">${formatCurrency(totalPrice)}</td>
                        </tr>
                    `;
                });
            }
            document.getElementById('v_mat_costs_total').innerText = formatCurrency(matTotal);

            const myModal = new bootstrap.Modal(document.getElementById('viewTourModal'));
            myModal.show();
        }

        function showTicketViewModal(booking) {
            document.getElementById('vt_pnr').innerText = booking.pnr_code || '—';
            document.getElementById('vt_airline').innerText = booking.airline_name || booking.airline_code || '—';
            document.getElementById('vt_itinerary').innerText = booking.itinerary || '—';
            
            let flDate = '—';
            if (booking.flight_date) {
                const date = new Date(booking.flight_date);
                const d = String(date.getDate()).padStart(2, '0');
                const m = String(date.getMonth() + 1).padStart(2, '0');
                const y = date.getFullYear();
                const h = String(date.getHours()).padStart(2, '0');
                const min = String(date.getMinutes()).padStart(2, '0');
                flDate = `${h}:${min} ${d}/${m}/${y}`;
            }
            document.getElementById('vt_flight_date').innerText = flDate;
            document.getElementById('vt_trip_type').innerText = booking.trip_type == 1 ? 'Một chiều' : (booking.trip_type == 2 ? 'Khứ hồi' : '—');
            document.getElementById('vt_ticket_type').innerText = booking.ticket_type === 'domestic' ? 'Nội địa' : 'Quốc tế';
            
            let customerNameText = '—';
            if (Array.isArray(booking.customer_name)) {
                customerNameText = booking.customer_name.map(c => {
                    if (typeof c === 'object' && c !== null) {
                        let text = c.name || '';
                        if (c.cccd) {
                            text += ` (CCCD: ${c.cccd})`;
                        }
                        return text;
                    }
                    return String(c);
                }).join(', ');
            } else if (booking.customer_name) {
                customerNameText = booking.customer_name;
            }
            document.getElementById('vt_customer_name').innerText = customerNameText;
            document.getElementById('vt_phone').innerText = booking.phone || '—';
            document.getElementById('vt_seller').innerText = booking.seller ? booking.seller.name : '—';
            document.getElementById('vt_ticket_fund').innerText = booking.ticket_fund ? booking.ticket_fund.name : 'Không dùng quỹ';
            
            // Customer Payment Status Badge
            const cStatus = booking.customer_payment_status || 'unpaid';
            const cStatusEl = document.getElementById('vt_payment_status');
            cStatusEl.innerText = cStatus === 'paid' ? 'ĐÃ THU TẦN' : (cStatus === 'pending_approval' ? 'CHỜ DUYỆT' : 'CHƯA THU');
            cStatusEl.className = 'badge rounded-pill px-3 py-1 mt-1 fs-7';
            if (cStatus === 'paid') cStatusEl.className += ' bg-success text-white';
            else if (cStatus === 'pending_approval') cStatusEl.className += ' bg-warning text-dark';
            else cStatusEl.className += ' bg-danger text-white';

            // PNR Booking status
            const status = booking.status || 'booked';
            const statusEl = document.getElementById('vt_status');
            statusEl.innerText = status.toUpperCase();
            statusEl.className = 'badge rounded-pill px-3 py-1 mt-1 fs-7';
            if (status === 'issued') statusEl.className += ' bg-success text-white';
            else statusEl.className += ' bg-warning text-dark';

            // Financials
            const net = parseFloat(booking.net_price) || 0;
            const sell = parseFloat(booking.selling_price) || 0;
            const profit = sell - net;
            document.getElementById('vt_net_price').innerText = formatCurrency(net);
            document.getElementById('vt_selling_price').innerText = formatCurrency(sell);
            
            const profitEl = document.getElementById('vt_profit');
            profitEl.innerText = formatCurrency(profit);
            profitEl.className = 'fw-bold fs-5 ' + (profit >= 0 ? 'text-success' : 'text-danger');

            // Notes
            document.getElementById('vt_note').innerText = booking.note || 'Không có ghi chú nào.';

            const myModal = new bootstrap.Modal(document.getElementById('viewTicketModal'));
            myModal.show();
        }
    </script>
@endsection

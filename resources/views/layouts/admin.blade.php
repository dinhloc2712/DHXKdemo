<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị hệ thống') - KBTECH</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Pusher JS -->
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Pro Tech UI CSS -->
    <link href="{{ asset('css/admin-pro-tech.css') }}?v={{ time() }}" rel="stylesheet">

    <!-- PWA / Add to Home Screen -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#003366">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="KBTECH">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <style>
        /* Only Critical Initial Load CSS if needed, otherwise empty as we moved to admin-pro-tech.css */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
    </style>
    @yield('styles')
</head>

<body>
    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <nav class="sidebar" id="sidebar">
        <!-- Header -->
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <img loading="lazy" src="{{ asset('logo.png') }}" alt="Logo"
                    style="width: 48px; height: 48px; object-fit: contain;">
                <span class="fw-bold text-black">
                    KBTECH
                    <small> Quản lý Nội bộ </small>
                </span>
            </a>
        </div>

        <!-- Scrollable Middle Area -->
        <div class="sidebar-scroll-area">
            <!-- Search Bar -->
            <div class="sidebar-search px-3 pt-3 pb-2">
                <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 p-3 rounded-4 fw-bold"
                        id="sidebarSearch" placeholder="Tìm kiếm chức năng..." autocomplete="off"
                        style="border-radius: 20px; font-size: 0.85rem;">
                </div>
            </div>

            <!-- Menu -->
            <ul class="nav flex-column sidebar-menu" id="sidebarAccordion">

                @can('view_chat')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}"
                            href="{{ route('admin.chat.index') }}">
                            <i class="fab fa-facebook-messenger"></i> <span>Trò chuyện</span>
                            <span id="global-unread-chat-count" class="badge rounded-pill bg-danger ms-auto d-none animate__animated animate__pulse animate__infinite" style="font-size: 0.7rem;">0</span>
                        </a>
                    </li>
                @endcan

                @if (auth()->user()->can('view_proposal') || auth()->user()->can('view_inspection_process'))
                    @php
                        $pendingProposalsCount = auth()->user()->can('view_proposal') ? auth()->user()->pendingProposalsCount() : 0;
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.proposals.*') || request()->routeIs('admin.inspection-processes.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#approvalSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.proposals.*') || request()->routeIs('admin.inspection-processes.*') ? 'true' : 'false' }}">
                            <i class="fas fa-file-signature"></i>
                            <span>Phê duyệt</span>
                            @if($pendingProposalsCount > 0)
                                <span class="badge rounded-pill bg-danger ms-auto me-2 animate__animated animate__pulse animate__infinite" style="font-size: 0.7rem;">{{ $pendingProposalsCount }}</span>
                                <i class="fas fa-chevron-down arrow" style="font-size: 0.8rem; width: auto;"></i>
                            @else
                                <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                            @endif
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.proposals.*') || request()->routeIs('admin.inspection-processes.*') ? 'show' : '' }}"
                            id="approvalSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                @can('view_proposal')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.proposals.*') ? 'active' : '' }}"
                                            href="{{ route('admin.proposals.index') }}">
                                            <i class="fas fa-file-contract"></i> <span>Đề xuất &amp; Phê duyệt</span>
                                            @if($pendingProposalsCount > 0)
                                                <span class="badge rounded-pill bg-danger ms-auto animate__animated animate__pulse animate__infinite" style="font-size: 0.7rem;">{{ $pendingProposalsCount }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endcan
                                @can('view_inspection_process')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.inspection-processes.*') ? 'active' : '' }}"
                                            href="{{ route('admin.inspection-processes.index') }}">
                                            <i class="fas fa-tasks"></i> <span>Quy trình mẫu</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endif

                @can('create_gps_attendance')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.work-shifts.*') || request()->routeIs('admin.attendance-locations.*') ? 'active' : '' }}"
                            href="{{ url('admin/work-shifts') }}">
                            <i class="fas fa-calendar-alt"></i> <span>Ca làm & Chấm công</span>
                        </a>
                    </li>
                @endcan

                <!-- Danh sách học viên -->
                @can('view_student_processing')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.education-students.*') ? 'active' : '' }}"
                            href="{{ route('admin.education-students.index') }}">
                            <i class="fas fa-user-graduate"></i>
                            <span>Danh sách học viên</span>
                        </a>
                    </li>
                @endcan

                @can('view_finance')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.finance.*') || request()->routeIs('admin.funds.*') || request()->routeIs('admin.banks.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#financeSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.finance.*') || request()->routeIs('admin.funds.*') || request()->routeIs('admin.banks.*') ? 'true' : 'false' }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Tài chính & Phí</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.finance.*') || request()->routeIs('admin.funds.*') || request()->routeIs('admin.banks.*') ? 'show' : '' }}"
                            id="financeSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.finance.*') ? 'active' : '' }}"
                                        href="{{ route('admin.finance.index') }}">
                                        <i class="fas fa-receipt"></i> <span>Thu & Chi</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.funds.*') ? 'active' : '' }}"
                                        href="{{ route('admin.funds.index') }}">
                                        <i class="fas fa-wallet"></i> <span>Quỹ</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.banks.*') ? 'active' : '' }}"
                                        href="{{ route('admin.banks.index') }}">
                                        <i class="fas fa-university"></i> <span>Ngân hàng</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                {{-- Lương & Thưởng --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.payrolls.*') || request()->routeIs('admin.payroll-transactions.*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#payrollSubmenu" role="button"
                        aria-expanded="{{ request()->routeIs('admin.payrolls.*') || request()->routeIs('admin.payroll-transactions.*') ? 'true' : 'false' }}">
                        <i class="fas fa-money-check-alt"></i>
                        <span>Lương & Thưởng</span>
                        <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.payrolls.*') || request()->routeIs('admin.payroll-transactions.*') ? 'show' : '' }}"
                        id="payrollSubmenu" data-bs-parent="#sidebarAccordion">
                        <ul class="nav flex-column collapse-menu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.payrolls.*') ? 'active' : '' }}"
                                    href="{{ route('admin.payrolls.index') }}">
                                    <i class="fas fa-calculator"></i> <span>Bảng lương tháng</span>
                                </a>
                            </li>
                            @can('view_payroll')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.fine-policies.*') ? 'active' : '' }}"
                                        href="{{ route('admin.fine-policies.index') }}">
                                        <i class="fas fa-gavel"></i> <span>Quy chế phạt</span>
                                    </a>
                                </li>
                            @endcan
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.payroll-transactions.*') ? 'active' : '' }}"
                                    href="{{ route('admin.payroll-transactions.index') }}">
                                    <i class="fas fa-hand-holding-usd"></i> <span>Giao dịch (Phạt/Ứng)</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Nav Item - Media Manager -->
                @can('view_media')
                    <li class="nav-item {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.media.index') }}">
                            <i class="fas fa-fw fa-folder-open"></i>
                            <span>Quản lý tệp tin</span>
                        </a>
                    </li>
                @endcan

                @can('view_orders')
                    <!-- Quản lý đơn hàng -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                            href="{{ route('admin.orders.index') }}">
                            <i class="fa-solid fa-cart-flatbed"></i>
                            <span>Quản lý đơn hàng</span>
                        </a>
                    </li>
                @endcan



                <!-- Quản lý liên hệ -->
                @can('view_crm')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
                            href="{{ route('admin.contacts.index') }}">
                            <i class="fas fa-address-book"></i>
                            <span>Quản lý liên hệ</span>
                        </a>
                    </li>
                @endcan

                <!-- Nav Item - Tin tuc (News) -->
                @can('view_news')
                    @php
                        $unreadNewsCountSide = auth()->user()->unreadNewsCount();
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}"
                            href="{{ route('admin.news.index') }}">
                            <i class="fas fa-fw fa-bullhorn"></i> <span>Tin tức & Thông báo</span>
                            @if ($unreadNewsCountSide > 0)
                                <span class="badge rounded-pill bg-danger ms-auto animate__animated animate__pulse animate__infinite" style="font-size: 0.7rem;">{{ $unreadNewsCountSide }}</span>
                            @endif
                        </a>
                    </li>
                @endcan
                <!-- Đối tác -->
                @can('view_education_partners')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.education-partners.*') || request()->routeIs('admin.factories.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#partnersSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.education-partners.*') || request()->routeIs('admin.factories.*') ? 'true' : 'false' }}">
                            <i class="fas fa-handshake"></i>
                            <span>Đối tác</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.education-partners.*') || request()->routeIs('admin.factories.*') ? 'show' : '' }}"
                            id="partnersSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.education-partners.*') ? 'active' : '' }}"
                                        href="{{ route('admin.education-partners.index') }}">
                                        <i class="fas fa-graduation-cap"></i> <span>Du học</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.factories.index') ? 'active' : '' }}"
                                        href="{{ route('admin.factories.index') }}">
                                        <i class="fas fa-industry"></i> <span>Trong nước</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.factories.export_index') ? 'active' : '' }}"
                                        href="{{ route('admin.factories.export_index') }}">
                                        <i class="fas fa-ship"></i> <span>Xuất khẩu</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                <!-- Xử Lý Hồ Sơ -->
                @if (auth()->user()->can('view_education_admissions') || auth()->user()->can('view_student_processing'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.admissions.*') || request()->routeIs('admin.processing.*') || request()->routeIs('admin.processing.reports') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#processingSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.admissions.*') || request()->routeIs('admin.processing.*') || request()->routeIs('admin.processing.reports') ? 'true' : 'false' }}">
                            <i class="fas fa-file-signature"></i>
                            <span>Xử Lý Hồ Sơ</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.admissions.*') || request()->routeIs('admin.processing.*') || request()->routeIs('admin.processing.reports') ? 'show' : '' }}"
                            id="processingSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                @can('view_education_admissions')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.admissions.index') ? 'active' : '' }}"
                                            href="{{ route('admin.admissions.index') }}">
                                            <i class="fas fa-calendar-alt"></i> <span>Kỳ nhập học</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('view_student_processing')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.processing.*') && !request()->routeIs('admin.processing.reports') ? 'active' : '' }}"
                                            href="{{ route('admin.processing.index') }}">
                                            <i class="fas fa-file-alt"></i> <span>Xử lý hồ sơ</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.processing.reports') ? 'active' : '' }}"
                                            href="{{ route('admin.processing.reports') }}">
                                            <i class="fas fa-chart-bar"></i> <span>Thống kê báo cáo</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Đào tạo -->
                @if (auth()->user()->can('view_classroom') ||
                        auth()->user()->can('view_teaching_template') ||
                        true ||
                        auth()->user()->can('view_student_processing'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.classrooms.*') || request()->routeIs('admin.class-schedules.*') || request()->routeIs('admin.teaching-templates.*') || request()->routeIs('admin.teaching-progresses.*') || request()->routeIs('admin.processing.id-card-config') || request()->routeIs('admin.classroom-grades-configs.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#educationSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.classrooms.*') || request()->routeIs('admin.class-schedules.*') || request()->routeIs('admin.teaching-templates.*') || request()->routeIs('admin.teaching-progresses.*') || request()->routeIs('admin.processing.id-card-config') || request()->routeIs('admin.classroom-grades-configs.*') ? 'true' : 'false' }}">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Đào tạo</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.classrooms.*') || request()->routeIs('admin.class-schedules.*') || request()->routeIs('admin.teaching-templates.*') || request()->routeIs('admin.teaching-progresses.*') || request()->routeIs('admin.processing.id-card-config') || request()->routeIs('admin.classroom-grades-configs.*') ? 'show' : '' }}"
                            id="educationSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                @can('view_classroom')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.classrooms.*') ? 'active' : '' }}"
                                            href="{{ route('admin.classrooms.index') }}">
                                            <i class="fas fa-chalkboard-teacher"></i> <span>Quản lý lớp học</span>
                                        </a>
                                    </li>
                                @endcan
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.class-schedules.*') ? 'active' : '' }}"
                                        href="{{ route('admin.class-schedules.index') }}">
                                        <i class="fas fa-calendar-alt"></i> <span>Lịch khai giảng</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.teaching-progresses.*') ? 'active' : '' }}"
                                        href="{{ route('admin.teaching-progresses.index') }}">
                                        <i class="fas fa-tasks"></i> <span>Tiến độ giảng dạy</span>
                                    </a>
                                </li>
                                @can('view_teaching_template')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.teaching-templates.*') ? 'active' : '' }}"
                                            href="{{ route('admin.teaching-templates.index') }}">
                                            <i class="fas fa-project-diagram"></i> <span>Danh sách đề cương</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('view_student_processing')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.classroom-grades-configs.*') ? 'active' : '' }}"
                                            href="{{ route('admin.classroom-grades-configs.index') }}">
                                            <i class="fas fa-clipboard-list"></i> <span>Cấu hình bảng điểm</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.processing.id-card-config') ? 'active' : '' }}"
                                            href="{{ route('admin.processing.id-card-config') }}">
                                            <i class="fas fa-id-badge"></i> <span>Cấu hình thẻ học viên</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Telesale -->
                @can('view_worker')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.telesale.*') ? 'active' : '' }}"
                            href="{{ route('admin.telesale.index') }}">
                            <i class="fas fa-headset"></i>
                            <span>Telesale (Gọi điện)</span>
                        </a>
                    </li>
                @endcan

                <!-- Lịch sử Cuộc gọi Worldfone -->
                @can('view_worker')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.worldfone.*') ? 'active' : '' }}"
                            href="{{ route('admin.worldfone.call-history') }}">
                            <i class="fas fa-phone-volume"></i>
                            <span>Lịch sử Cuộc gọi</span>
                        </a>
                    </li>
                @endcan

                {{-- quản lý ứng viên --}}
                @can('view_worker')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.telesale.*') || request()->routeIs('admin.du-hoc.*', 'admin.xuat-khau.*', 'admin.khoa-hoc.*', 'admin.all-applicants.*', 'admin.high-school.*') || (request()->routeIs('admin.job-postings.*') && request('scope') === 'abroad') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#telesaleSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.telesale.*') || request()->routeIs('admin.du-hoc.*', 'admin.xuat-khau.*', 'admin.khoa-hoc.*', 'admin.all-applicants.*', 'admin.high-school.*') || (request()->routeIs('admin.job-postings.*') && request('scope') === 'abroad') ? 'true' : 'false' }}">
                            <i class="fas fa-headset"></i>
                            <span>Quản lý ứng viên </span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.du-hoc.*', 'admin.xuat-khau.*', 'admin.khoa-hoc.*', 'admin.all-applicants.*', 'admin.high-school.*') || (request()->routeIs('admin.job-postings.*') && request('scope') === 'abroad') ? 'show' : '' }}"
                            id="telesaleSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.all-applicants.*') ? 'active' : '' }}"
                                        href="{{ route('admin.all-applicants.index') }}">
                                        <i class="fas fa-users"></i> <span>Tất cả</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.du-hoc.*') ? 'active' : '' }}"
                                        href="{{ route('admin.du-hoc.index') }}">
                                        <i class="fas fa-graduation-cap"></i> <span>Du học</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.xuat-khau.*') ? 'active' : '' }}"
                                        href="{{ route('admin.xuat-khau.index') }}">
                                        <i class="fas fa-plane-departure"></i> <span>Xuất khẩu</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.job-postings.*') && request('scope') === 'abroad' ? 'active' : '' }}"
                                        href="{{ route('admin.job-postings.index', ['scope' => 'abroad']) }}">
                                        <i class="fas fa-globe-asia"></i> <span>Chiến dịch ngoài nước</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.khoa-hoc.*') ? 'active' : '' }}"
                                        href="{{ route('admin.khoa-hoc.index') }}">
                                        <i class="fas fa-book"></i> <span>Khóa học</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.high-school.*') ? 'active' : '' }}"
                                        href="{{ route('admin.high-school.index') }}">
                                        <i class="fas fa-school"></i> <span>Trường THPT</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                {{-- Tuyển dụng --}}
                @can('view_job_posting')
                    <li class="nav-item">
                        <a class="nav-link {{ (request()->routeIs('admin.job-postings.*') && request('scope') !== 'abroad') || request()->routeIs('admin.workers.*', 'admin.applicants.*', 'admin.work-shifts-labor.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#jobSubmenu" role="button"
                            aria-expanded="{{ (request()->routeIs('admin.job-postings.*') && request('scope') !== 'abroad') || request()->routeIs('admin.workers.*', 'admin.applicants.*', 'admin.work-shifts-labor.*') ? 'true' : 'false' }}">
                            <i class="fas fa-briefcase"></i>
                            <span>VinaJobs</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ (request()->routeIs('admin.job-postings.*') && request('scope') !== 'abroad') || request()->routeIs('admin.workers.*', 'admin.applicants.*', 'admin.work-shifts-labor.*') ? 'show' : '' }}"
                            id="jobSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.job-postings.*') && request('scope') !== 'abroad' ? 'active' : '' }}"
                                        href="{{ route('admin.job-postings.index', ['scope' => 'domestic']) }}">
                                        <i class="fas fa-clipboard-list"></i> <span>Chiến dịch trong nước</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}"
                                        href="{{ route('admin.applicants.index') }}">
                                        <i class="fas fa-user-tie"></i> <span>Ứng viên</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.workers.*') ? 'active' : '' }}"
                                        href="{{ route('admin.workers.index') }}">
                                        <i class="fas fa-users-cog"></i> <span>Lao động</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.work-shifts-labor.*') ? 'active' : '' }}"
                                        href="{{ route('admin.work-shifts-labor.index') }}">
                                        <i class="fas fa-clock"></i> <span>Cài đặt ca làm</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan

                {{-- Marketing --}}
                @if (auth()->user()->can('view_marketing_budget') || auth()->user()->can('view_worker'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.budgets.*', 'admin.marketing-applicants.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#marketingSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.budgets.*', 'admin.marketing-applicants.*') ? 'true' : 'false' }}">
                            <i class="fas fa-ad"></i>
                            <span>Marketing</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.budgets.*', 'admin.marketing-applicants.*') ? 'show' : '' }}"
                            id="marketingSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                @can('view_marketing_budget')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.budgets.*') ? 'active' : '' }}"
                                            href="{{ route('admin.budgets.index') }}">
                                            <i class="fas fa-wallet"></i> <span>Ngân sách</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('view_worker')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.marketing-applicants.*') ? 'active' : '' }}"
                                            href="{{ route('admin.marketing-applicants.index') }}">
                                            <i class="fas fa-user-tie"></i> <span>Danh sách ứng viên</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endif


                {{-- Warehouse Management --}}
                @can('view_warehouse')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.warehouses.*') ? 'active' : '' }}"
                            href="{{ route('admin.warehouses.index') }}">
                            <i class="fas fa-warehouse"></i> <span>Quản lý kho</span>
                        </a>
                    </li>
                @endcan

                {{-- Dormitory Management (KTX) --}}
                @can('view_dormitory')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dormitories.*') ? 'active' : '' }}"
                            href="{{ route('admin.dormitories.index') }}">
                            <i class="fas fa-hotel"></i> <span>Quản lý KTX</span>
                        </a>
                    </li>
                @endcan

                <!-- CTV -->
                @can('view_ctv')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.ung-vien-ctv.*', 'admin.ctv.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#ctvSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.ung-vien-ctv.*', 'admin.ctv.*') ? 'true' : 'false' }}">
                            <i class="fas fa-handshake"></i>
                            <span>Cộng tác viên</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.ung-vien-ctv.*', 'admin.ctv.*') ? 'show' : '' }}"
                            id="ctvSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.ung-vien-ctv.*') ? 'active' : '' }}"
                                        href="{{ route('admin.ung-vien-ctv.index') }}">
                                        <i class="fas fa-user-clock"></i> <span>Ứng viên CTV</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.ctv.*') ? 'active' : '' }}"
                                        href="{{ route('admin.ctv.index') }}">
                                        <i class="fas fa-user-check"></i> <span>CTV</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endcan


                @can('view_travel')
                    <!-- Du lịch & Vé -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.travel-ticket.*', 'admin.tours.*', 'admin.tour-groups.*', 'admin.ticket-customers.*', 'admin.tour-customers.*', 'admin.tour-sales.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#travelSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.travel-ticket.*', 'admin.tours.*', 'admin.tour-groups.*', 'admin.ticket-customers.*', 'admin.tour-customers.*', 'admin.tour-sales.*') ? 'true' : 'false' }}">
                            <i class="fa-solid fa-plane"></i>
                            <span>Du lịch & Vé</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>

                        <div class="collapse {{ request()->routeIs('admin.travel-ticket.*', 'admin.tours.*', 'admin.tour-groups.*', 'admin.ticket-customers.*', 'admin.tour-customers.*', 'admin.tour-sales.*') ? 'show' : '' }}"
                            id="travelSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.travel-ticket.index') ? 'active' : '' }}"
                                        href="{{ route('admin.travel-ticket.index') }}">
                                        <i class="fas fa-ticket-alt"></i> <span>Dữ liệu Vé và Tours</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.tour-sales.index') ? 'active' : '' }}"
                                        href="{{ route('admin.tour-sales.index') }}">
                                        <i class="fas fa-tags"></i> <span>Tour sale</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.ticket-funds.index') ? 'active' : '' }}"
                                        href="{{ route('admin.ticket-funds.index') }}">
                                        <i class="fas fa-wallet"></i> <span>Quỹ vé</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.ticket-customers.*') ? 'active' : '' }}"
                                        href="{{ route('admin.ticket-customers.index') }}">
                                        <i class="fas fa-user-tag"></i> <span>Khách hàng Vé</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.tour-customers.*') ? 'active' : '' }}"
                                        href="{{ route('admin.tour-customers.index') }}">
                                        <i class="fas fa-map-marked-alt"></i> <span>Khách hàng Tour</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                @endcan

                {{-- Kết quả kinh doanh --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.ticket-commissions.*', 'admin.tour-commissions.*', 'admin.business-results.*') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#businessResultsSubmenu" role="button"
                        aria-expanded="{{ request()->routeIs('admin.ticket-commissions.*', 'admin.tour-commissions.*', 'admin.business-results.*') ? 'true' : 'false' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Kết quả kinh doanh</span>
                        <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.ticket-commissions.*', 'admin.tour-commissions.*', 'admin.business-results.*') ? 'show' : '' }}"
                        id="businessResultsSubmenu" data-bs-parent="#sidebarAccordion">
                        <ul class="nav flex-column collapse-menu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.ticket-commissions.*') ? 'active' : '' }}"
                                    href="{{ route('admin.ticket-commissions.index') }}">
                                    <i class="fas fa-percentage"></i> <span>Vé máy bay</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.tour-commissions.*') ? 'active' : '' }}"
                                    href="{{ route('admin.tour-commissions.index') }}">
                                    <i class="fas fa-route"></i> <span>Tour</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.business-results.abroad') ? 'active' : '' }}"
                                    href="{{ route('admin.business-results.abroad') }}">
                                    <i class="fas fa-globe"></i> <span>Tuyển dụng nước ngoài</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.business-results.domestic') ? 'active' : '' }}"
                                    href="{{ route('admin.business-results.domestic') }}">
                                    <i class="fas fa-home"></i> <span>Tuyển dụng vinajob</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Landing Page Builder --}}
                @if (auth()->user()->can('view_post') || auth()->user()->can('view_post_category'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.posts.*') || request()->routeIs('admin.post-categories.*') || request()->routeIs('admin.site-layout.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#lpSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.posts.*') || request()->routeIs('admin.post-categories.*') || request()->routeIs('admin.site-layout.*') ? 'true' : 'false' }}">
                            <i class="fas fa-magic"></i>
                            <span>Truyền thông</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.posts.*') || request()->routeIs('admin.post-categories.*') || request()->routeIs('admin.site-layout.*') ? 'show' : '' }}"
                            id="lpSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.posts.index') ? 'active' : '' }}"
                                        href="{{ route('admin.posts.index') }}">
                                        <i class="fas fa-pager"></i> <span>Trang & Bài viết</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.post-categories.index') ? 'active' : '' }}"
                                        href="{{ route('admin.post-categories.index') }}">
                                        <i class="fas fa-folder"></i> <span>Chuyên mục</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.site-layout.labor-posts.edit') ? 'active' : '' }}"
                                        href="{{ route('admin.site-layout.labor-posts.edit') }}">
                                        <i class="fas fa-users-cog"></i> <span>Lao động và học viên</span>
                                    </a>
                                </li>
                                @can('view_global_header')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.site-layout.header.*') ? 'active' : '' }}"
                                            href="{{ route('admin.site-layout.header.edit') }}">
                                            <i class="fas fa-grip-lines"></i> <span>Cài Header chung</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('view_global_footer')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.site-layout.footer.*') ? 'active' : '' }}"
                                            href="{{ route('admin.site-layout.footer.edit') }}">
                                            <i class="fas fa-shoe-prints"></i> <span>Cài Footer chung</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Nhân sự -->
                @if (auth()->user()->can('view_branch') ||
                        auth()->user()->can('view_department') ||
                        auth()->user()->can('view_user') ||
                        auth()->user()->can('view_role') ||
                        auth()->user()->can('view_dept_role'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.branches.*', 'admin.departments.*', 'admin.users.*', 'admin.roles.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#orgSubmenu" role="button"
                            aria-expanded="{{ request()->routeIs('admin.branches.*', 'admin.departments.*', 'admin.users.*', 'admin.roles.*') ? 'true' : 'false' }}">
                            <i class="fas fa-sitemap"></i>
                            <span>Nhân sự</span>
                            <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('admin.branches.*', 'admin.departments.*', 'admin.users.*', 'admin.roles.*') ? 'show' : '' }}"
                            id="orgSubmenu" data-bs-parent="#sidebarAccordion">
                            <ul class="nav flex-column collapse-menu">
                                @if (auth()->user()->can('view_user') || auth()->user()->can('view_dept_role'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                            href="{{ route('admin.users.index') }}">
                                            <i class="fas fa-users"></i> <span>Tài khoản</span>
                                        </a>
                                    </li>
                                @endif
                                @can('view_branch')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}"
                                            href="{{ route('admin.branches.index') }}">
                                            <i class="fas fa-building"></i> <span>Chi nhánh</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('view_department')
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}"
                                            href="{{ route('admin.departments.index') }}">
                                            <i class="fas fa-project-diagram"></i> <span>Phòng ban</span>
                                        </a>
                                    </li>
                                @endcan
                                @if (auth()->user()->can('view_role') || auth()->user()->can('view_dept_role'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                                            href="{{ route('admin.roles.index') }}">
                                            <i class="fas fa-user-shield"></i> <span>Phân quyền</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif
            </ul>
        </div>{{-- end sidebar-scroll-area --}}

        <!-- Footer -->
        <div class="sidebar-footer">
            <a href="{{ route('admin.profile.show') }}" class="user-profile">
                <div class="user-avatar" style>
                    {!! auth()->user()->avatar
                        ? '<img style="width: 100%; height: 100%; object-fit: cover; border-radius: 30%;" src="' .
                            asset('storage/' . auth()->user()->avatar) .
                            '" alt="' .
                            auth()->user()->name .
                            '">'
                        : strtoupper(substr(auth()->user()->name, 0, 1)) !!}
                </div>
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">{{ auth()->user()->role->display_name ?? 'N/A' }}</span>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="nav-link w-100 bg-transparent border-0 text-start">
                    <i class="fas fa-sign-out-alt text-danger"></i>
                    <span>Đăng xuất</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm"
            style="height: 60px;">
            <div class="container-fluid">
                <button class="btn btn-link text-primary" onclick="toggleSidebar()">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                {{-- Mobile Brand (visible only on mobile) --}}
                <div class="d-md-none ms-3 fw-bold text-primary">KBTECH</div>



                {{-- Topbar Navbar --}}
                <ul class="navbar-nav ms-auto align-items-center">
                    {{-- Notifications Dropdown --}}
                    @auth
                        @php
                            $unreadNewsCount = auth()->user()->unreadNewsCount();
                            $unreadNewsList = auth()->user()->unreadNews(5);
                        @endphp
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle position-relative" href="#" id="alertsDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg text-primary"></i>
                                @if ($unreadNewsCount > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                        style="font-size: 0.6rem; margin-top: 10px; margin-left: -10px;">
                                        {{ $unreadNewsCount > 9 ? '9+' : $unreadNewsCount }}
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                @endif
                            </a>
                            <div class="dropdown-list dropdown-menu dropdown-menu-end shadow animated--grow-in p-0 border-0"
                                aria-labelledby="alertsDropdown" style="width: 320px; max-height: 450px;">
                                <h6 class="dropdown-header text-white p-3 fw-bold rounded-top align-items-center d-flex justify-content-between"
                                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                                    <div><i class="fas fa-bell me-1"></i> Thông báo & Tin tức</div>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($unreadNewsCount > 0)
                                            <span class="badge bg-white text-primary rounded-pill">{{ $unreadNewsCount }}</span>
                                        @endif
                                    </div>
                                </h6>

                                <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                                    {{-- News --}}
                                    @forelse($unreadNewsList as $news)
                                        <a class="list-group-item list-group-item-action border-bottom p-3"
                                            href="{{ route('admin.news.show', $news->id) }}">
                                            <div class="d-flex align-items-start">
                                                <div class="mr-3 me-3">
                                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width: 36px; height: 36px;">
                                                        <i class="fas fa-file-alt"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="small text-muted mb-1">
                                                        {{ $news->created_at->diffForHumans() }}</div>
                                                    <span class="fw-bold text-dark d-block text-truncate"
                                                        style="max-width: 200px; font-size: 0.9rem;">{{ $news->title }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="p-4 text-center text-muted">
                                            <i class="fas fa-check-circle fa-2x mb-2 text-success opacity-50"></i>
                                            <p class="mb-0 small">Bạn đã xem hết thông báo.</p>
                                        </div>
                                    @endforelse
                                </div>

                                <a class="dropdown-item text-center small text-primary fw-bold p-3 bg-light border-top"
                                    style="border-radius: 0 0 0.5rem 0.5rem;" href="{{ route('admin.news.index') }}">
                                    Xem tất cả tin tức
                                </a>
                            </div>
                        </li>
                    @endauth
                </ul>
            </div>
        </nav>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Sidebar Search Logic
        document.getElementById('sidebarSearch')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();
            const sidebarItems = document.querySelectorAll('.sidebar-menu .nav-item');
            const submenus = document.querySelectorAll('.collapse');

            // Reset if empty
            if (searchTerm === '') {
                sidebarItems.forEach(item => item.style.display = '');
                submenus.forEach(submenu => {
                    // Only collapse if it wasn't active
                    if (!submenu.classList.contains('show') && !submenu.parentElement.querySelector(
                            '.active')) {
                        new bootstrap.Collapse(submenu, {
                            toggle: false
                        }).hide();
                    }
                });
                return;
            }

            sidebarItems.forEach(item => {
                const link = item.querySelector('.nav-link');
                if (!link) return;

                const text = link.textContent.toLowerCase();
                const isMatch = text.includes(searchTerm);

                if (isMatch) {
                    item.style.display = '';

                    // If matched item is inside a submenu, expand the submenu
                    const parentCollapse = item.closest('.collapse');
                    if (parentCollapse) {
                        // Ensure parent li is visible
                        const parentLi = parentCollapse.closest('.nav-item');
                        if (parentLi) parentLi.style.display = '';

                        // Expand
                        if (!parentCollapse.classList.contains('show')) {
                            new bootstrap.Collapse(parentCollapse, {
                                toggle: false
                            }).show();
                        }
                    }
                } else {
                    // Start by hiding, but check if children match
                    item.style.display = 'none';

                    // If current item creates a submenu, checks if any CHILDREN match
                    const subMenu = item.querySelector('.collapse');
                    if (subMenu) {
                        const hasVisibleChild = Array.from(subMenu.querySelectorAll('.nav-item')).some(
                            child => {
                                return child.textContent.toLowerCase().includes(searchTerm);
                            });

                        if (hasVisibleChild) {
                            item.style.display = ''; // Show parent
                            if (!subMenu.classList.contains('show')) {
                                new bootstrap.Collapse(subMenu, {
                                    toggle: false
                                }).show();
                            }
                        }
                    }
                }
            });
        });

        // Sidebar Close Logic (for Mobile Overlay)
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar && overlay) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.remove('mobile-show');
                overlay.classList.remove('show');
            }
        }

        // Sidebar Toggle Logic
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;

            // Khớp chính xác 100% với CSS Media Query
            const isMobile = window.matchMedia('(max-width: 768px)').matches;

            if (isMobile) {
                sidebar.classList.remove('collapsed'); // Tránh bị co nhỏ trên mobile
                sidebar.classList.toggle('mobile-show');
                overlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                // Save state only for desktop
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            }
        }

        // Initialize state
        document.addEventListener('DOMContentLoaded', () => {
            const isMobile = window.innerWidth <= 768;
            if (!isMobile) {
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                const sidebar = document.getElementById('sidebar');
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                }
            }

            // ── Cuộn sidebar đến item đang active ──
            const scrollArea = document.querySelector('.sidebar-scroll-area');
            const activeLink = scrollArea?.querySelector('.nav-link.active');
            if (scrollArea && activeLink) {
                // Dùng setTimeout để chờ Bootstrap collapse mở xong trước khi scroll
                setTimeout(() => {
                    const linkTop = activeLink.getBoundingClientRect().top;
                    const areaTop = scrollArea.getBoundingClientRect().top;
                    const offset = linkTop - areaTop;
                    // Căn giữa item trong vùng scroll
                    scrollArea.scrollTop += offset - (scrollArea.clientHeight / 2) + (activeLink
                        .offsetHeight / 2);
                }, 200);
            }

            // Keyboard shortcut for toggle (optional)
            document.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.key === 'b') {
                    toggleSidebar();
                }
            });
        });

        // SweetAlert2 Toast Mixin
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Handle Session Messages
        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif

        @if ($errors->any())
            Toast.fire({
                icon: 'error',
                title: "Vui lòng kiểm tra lại dữ liệu nhập vào."
            });
        @endif
    </script>
    @yield('scripts')
    @stack('scripts')

    {{-- Global Chat Notification Script --}}
    @auth
    <script>
        (function() {
            const pusherKey = '{{ config('broadcasting.connections.pusher.key', env('PUSHER_APP_KEY', '3f5e901ef78ec4565929')) }}';
            const pusherCluster = '{{ config('broadcasting.connections.pusher.options.cluster', env('PUSHER_APP_CLUSTER', 'ap1')) }}';
            const currentUserId = {{ auth()->id() }};
            const isOnChatPage = window.location.pathname.includes('/admin/chat');

            const unreadBadge = document.getElementById('global-unread-chat-count');
            
            function updateGlobalUnreadCount(count) {
                if (unreadBadge) {
                    if (count > 0) {
                        unreadBadge.textContent = count > 99 ? '99+' : count;
                        unreadBadge.classList.remove('d-none');
                    } else {
                        unreadBadge.classList.add('d-none');
                    }
                }
            }

            // Fetch initial count
            fetch('{{ route('admin.chat.unread_count') }}')
                .then(r => r.json())
                .then(data => {
                    updateGlobalUnreadCount(data.unread_count);
                });

            // Chỉ subscribe Pusher ở các trang KHÔNG phải chat
            // (trang chat đã tự subscribe kênh user và xử lý mọi thứ)
            if (!isOnChatPage) {
                const globalPusher = new Pusher(pusherKey, {
                    cluster: pusherCluster,
                    forceTLS: true,
                    authEndpoint: '/broadcasting/auth',
                    auth: {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    }
                });

                const userChannel = globalPusher.subscribe('private-App.Models.User.' + currentUserId);
                userChannel.bind('message.sent', function(payload) {
                    fetch('{{ route('admin.chat.unread_count') }}')
                        .then(r => r.json())
                        .then(data => {
                            updateGlobalUnreadCount(data.unread_count);
                            
                            // Hiển thị thông báo nhỏ (Toast)
                            if (typeof Toast !== 'undefined') {
                                Toast.fire({
                                    icon: 'info',
                                    title: 'Tin nhắn mới từ ' + payload.user?.name,
                                    text: payload.body?.substring(0, 50) + (payload.body?.length > 50 ? '...' : ''),
                                    footer: '<a href="/admin/chat">Xem ngay</a>'
                                });
                            }
                        });
                });
            }
        })();
    </script>
    @endauth
</body>

</html>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Học viên') - KBTECH</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Pro Tech UI CSS -->
    <link href="{{ asset('css/admin-pro-tech.css') }}" rel="stylesheet">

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
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
    </style>
    @yield('styles')
</head>

<body>
    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <nav class="sidebar" id="sidebar">
        <!-- Header -->
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <img loading="lazy" src="{{ asset('logo.png') }}" alt="Logo"
                    style="width: 48px; height: 48px; object-fit: contain;">
                <span class="fw-bold text-black">
                    KBTECH
                    <small> Học viên </small>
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
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.program') ? 'active' : '' }}"
                        href="{{ route('student.program') }}">
                        <i class="fas fa-graduation-cap"></i> <span>Chương trình</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.schedule') || request()->routeIs('student.grades') ? 'active' : '' }}"
                        data-bs-toggle="collapse" href="#studySubmenu" role="button"
                        aria-expanded="{{ request()->routeIs('student.schedule') || request()->routeIs('student.grades') ? 'true' : 'false' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Học tập</span>
                        <i class="fas fa-chevron-down ms-auto arrow" style="font-size: 0.8rem; width: auto;"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('student.schedule') || request()->routeIs('student.grades') ? 'show' : '' }}"
                        id="studySubmenu" data-bs-parent="#sidebarAccordion">
                        <ul class="nav flex-column collapse-menu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.schedule') ? 'active' : '' }}"
                                    href="{{ route('student.schedule') }}">
                                    <i class="fas fa-calendar"></i> <span>Lịch học</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.grades') ? 'active' : '' }}"
                                    href="{{ route('student.grades') }}">
                                    <i class="fas fa-star"></i> <span>Điểm số</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.profile.*') || request()->routeIs('student.profile') ? 'active' : '' }}"
                        href="{{ route('student.profile') }}">
                        <i class="fas fa-user"></i> <span>Hồ sơ cá nhân</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Footer -->
        <form action="{{ route('logout-student') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="nav-link btn-danger w-100 bg-transparent border-0 text-start">
                <i class="fas fa-sign-out-alt text-danger"></i>
                <span>Đăng xuất</span>
            </button>
        </form>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-link text-dark" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 fw-bold">{{ auth()->user()->name ?? 'Học viên' }}</span>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isMobile = window.innerWidth <= 768;

            if (isMobile) {
                sidebar.classList.toggle('mobile-show');
                overlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const isMobile = window.innerWidth <= 768;
            if (!isMobile) {
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                const sidebar = document.getElementById('sidebar');
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                }
            }
        });
    </script>
    @yield('scripts')
</body>

</html>

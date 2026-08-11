@php
    $navId = 'header-nav-' . ($block->id ?? uniqid());
    $hasButtons = !empty($content['buttons']);
    $hasLogo = !empty($content['logo']) || !empty($content['logo_text']);

    $firstBtnTextColor = !empty($content['buttons'][0]['text_color']) ? $content['buttons'][0]['text_color'] : null;
    $headerTextColor = $firstBtnTextColor ?: (!empty($content['text_color']) ? $content['text_color'] : '#000000');
    $headerBgColor = !empty($content['bg_color']) ? $content['bg_color'] : '#ffffff';

    // NavSub selection: per-navigation button group, with default fallback
    $navsubDefaultButtons = $content['navsub_buttons'] ?? [];
    $navsubGroups = $content['navsub_groups'] ?? [];

    $activeBtnIndex = null;
    foreach (($content['buttons'] ?? []) as $i => $btn) {
        if (($btn['visible'] ?? true) === false) {
            continue;
        }
        $linkUrl = $btn['link'] ?? '#';
        if ($linkUrl !== '#' && $linkUrl !== '') {
            $parsedPath = parse_url($linkUrl, PHP_URL_PATH) ?? '/';
            if (trim($parsedPath, '/') === trim(request()->getPathInfo(), '/')) {
                $activeBtnIndex = $i;
                break;
            }
        }
    }

    $selectedGroup = null;
    if ($activeBtnIndex !== null && isset($navsubGroups[$activeBtnIndex]) && is_array($navsubGroups[$activeBtnIndex])) {
        $selectedGroup = $navsubGroups[$activeBtnIndex];
    }

    $selectedButtons = [];
    if (is_array($selectedGroup) && !empty($selectedGroup['buttons']) && is_array($selectedGroup['buttons'])) {
        $selectedButtons = $selectedGroup['buttons'];
    } else {
        $selectedButtons = $navsubDefaultButtons;
    }

    $navsubBg = !empty($selectedGroup['bg_color'])
        ? $selectedGroup['bg_color']
        : (!empty($content['navsub_bg_color']) ? $content['navsub_bg_color'] : 'transparent');
    $navsubHeight = !empty($selectedGroup['height'])
        ? ($selectedGroup['height'] . 'px')
        : (!empty($content['navsub_height']) ? $content['navsub_height'] . 'px' : 'auto');
    $navsubFontSize = !empty($selectedGroup['font_size'])
        ? ($selectedGroup['font_size'] . 'px')
        : (!empty($content['navsub_font_size']) ? $content['navsub_font_size'] . 'px' : '0.85rem');
@endphp

<header class="shadow-sm"
    style="min-height: 70px;
           background-color: {{ $headerBgColor }} !important;
           border-bottom: 1px solid rgba(0,0,0,0.05);
           @if ($content['font_family'] ?? null) font-family: {{ $content['font_family'] }}; @endif">
    <nav class="navbar navbar-expand-lg navbar-light w-100 py-2 py-lg-0" style="min-height: 70px;">
        <div
            class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }} position-relative d-flex flex-wrap align-items-center">

            {{-- Logo: Hàng 1 (Desktop) --}}
            @if ($hasLogo)
                <a class="navbar-brand py-0 text-decoration-none order-2 position-absolute top-50 start-50 translate-middle mx-0 d-lg-none"
                    href="{{ $content['logo_link'] ?? '/' }}" style="color: {{ $headerTextColor }} !important;">
                    @if (!empty($content['logo']))
                        <img loading="lazy" src="{{ $content['logo'] }}" alt="Logo"
                            style="max-height: 50px; width: auto; object-fit: contain;">
                    @else
                        <span class="fw-bold fs-5">{{ $content['logo_text'] }}</span>
                    @endif
                </a>
                <a class="navbar-brand py-0 text-decoration-none order-1 me-0 d-none d-lg-block"
                    href="{{ $content['logo_link'] ?? '/' }}" style="color: {{ $headerTextColor }} !important;">
                    @if (!empty($content['logo']))
                        <img loading="lazy" src="{{ $content['logo'] }}" alt="Logo"
                            style="max-height: 50px; width: auto; object-fit: contain;">
                    @else
                        <span class="fw-bold fs-5">{{ $content['logo_text'] }}</span>
                    @endif
                </a>
            @endif

            {{-- Login Dropdown: Góc phải nav --}}
            @php
                $isLoggedIn = false;
                $userLink = '#';
                $userName = '';

                if (auth()->check()) {
                    $isLoggedIn = true;
                    $userLink = url('admin/profile');
                    $userName = auth()->user()->name;
                } elseif (session()->has('student_profile_id')) {
                    $student = \App\Models\StudentProfile::find(session('student_profile_id'));
                    if ($student) {
                        $isLoggedIn = true;
                        $userLink = url('student/program');
                        $userName = $student->full_name;
                    }
                } elseif (session()->has('labor_worker_id')) {
                    $worker = \App\Models\Worker::find(session('labor_worker_id'));
                    if ($worker) {
                        $isLoggedIn = true;
                        $userLink = url('labor/program');
                        $userName = $worker->name;
                    }
                }
            @endphp

            @if ($isLoggedIn)
                <div class="ms-auto order-3">
                    <a href="{{ $userLink }}" class="btn d-inline-flex align-items-center gap-1 gap-lg-2 shadow-sm px-2 px-lg-4 py-2"
                        style="background-color: {{ $content['login_dropdown_bg_color'] ?? '#4e73df' }};
                               color: {{ $content['login_dropdown_text_color'] ?? '#ffffff' }};
                               border-radius: {{ ($content['login_dropdown_border_radius'] ?? 20) . 'px' }};
                               font-weight: 600;
                               text-decoration: none;
                               white-space: nowrap;">
                        <i class="fas fa-user-circle" style="font-size: 1.25rem;"></i>
                        <span class="d-none d-lg-inline">{{ $userName }}</span>
                    </a>
                </div>
            @elseif (!empty($content['show_login_dropdown']))
                <div class="dropdown ms-auto order-3">
                    <button class="btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="background-color: {{ $content['login_dropdown_bg_color'] ?? '#4e73df' }};
                               color: {{ $content['login_dropdown_text_color'] ?? '#ffffff' }};
                               border-radius: {{ ($content['login_dropdown_border_radius'] ?? 20) . 'px' }};
                               font-weight: 600;
                               padding: 8px 20px;
                               white-space: nowrap;">
                        <i class="fas fa-user d-lg-none"></i>
                        <span class="d-none d-lg-inline">{{ $content['login_dropdown_text'] ?? 'Đăng nhập' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @foreach (($content['login_dropdown_options'] ?? []) as $option)
                            @php
                                $optLabel = $option['label'] ?? '';
                                $optLink = $option['link'] ?? '#';
                            @endphp
                            @if (!empty($optLabel))
                                <li>
                                    <a class="dropdown-item" href="{{ $optLink }}">
                                        {{ $optLabel }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Hamburger: Chỉ hiện Mobile (order-1) --}}
            @if ($hasButtons || !empty($selectedButtons))
                <button class="navbar-toggler border-0 shadow-none px-2 order-1"
                    type="button" data-bs-toggle="offcanvas" data-bs-target="#{{ $navId }}"
                    aria-controls="{{ $navId }}" aria-label="Toggle navigation"
                    style="color: {{ $headerTextColor }} !important;">
                    <i class="fas fa-bars" style="font-size: 1.5rem;"></i>
                </button>

                <!-- Sidebar Offcanvas / Desktop Main Nav (order-lg-2) -->
                <div class="offcanvas offcanvas-start pe-2 order-lg-2" tabindex="-1" id="{{ $navId }}"
                    aria-labelledby="{{ $navId }}Label"
                    style="background-color: {{ $headerBgColor }} !important; color: {{ $headerTextColor }} !important; flex-grow: 1;">
                    <div class="offcanvas-header p-2 border-bottom d-lg-none"
                        style="border-color: rgba(128,128,128,0.2) !important;">
                        <div class="offcanvas-title ms-1" id="{{ $navId }}Label">
                            @if (!empty($content['logo']))
                                <img loading="lazy" src="{{ $content['logo'] }}" alt="Logo"
                                    style="max-height: 54px; width: auto; object-fit: contain;">
                            @elseif(!empty($content['logo_text']))
                                <span class="fw-bold fs-5"
                                    style="color: {{ $headerTextColor }} !important;">{{ $content['logo_text'] }}</span>
                            @else
                                <h5 class="fw-bold mb-0" style="color: {{ $headerTextColor }} !important;">Menu</h5>
                            @endif
                        </div>
                        <button type="button" class="btn bg-transparent border-0 shadow-none p-1 me-1"
                            data-bs-dismiss="offcanvas" aria-label="Close"
                            style="color: {{ $headerTextColor }} !important;">
                            <i class="fas fa-times" style="font-size: 1.5rem;"></i>
                        </button>
                    </div>
                    <div class="offcanvas-body p-2 d-flex flex-column flex-lg-row align-items-lg-center">
                        {{-- Main Navigation --}}
                        <ul class="navbar-nav d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-lg-evenly mb-0 pt-3 pt-lg-0 w-100"
                            style="gap: 0;">
                            @foreach ($content['buttons'] ?? [] as $btn)
                                @if (($btn['visible'] ?? true) !== false)
                                    @php
                                        $linkUrl = $btn['link'] ?? '#';
                                        $isActive = false;
                                        if ($linkUrl !== '#' && $linkUrl !== '') {
                                            $parsedPath = parse_url($linkUrl, PHP_URL_PATH) ?? '/';
                                            if (trim($parsedPath, '/') === trim(request()->getPathInfo(), '/')) {
                                                $isActive = true;
                                            }
                                        }
                                    @endphp
                                    <li class="nav-item w-100 w-lg-auto">
                                        <a href="{{ $linkUrl }}"
                                            class="nav-link btn d-flex align-items-center justify-content-start justify-content-lg-center px-1 px-lg-3 py-2 text-start text-lg-center"
                                            style="background-color: {{ $btn['bg_color'] ?? 'transparent' }};
                                                 color: {{ $headerTextColor }} !important;
                                                 border-radius: {{ ($btn['border_radius'] ?? 0) . 'px' }};
                                                 font-weight: 600;
                                                 font-size: inherit;
                                                 white-space: nowrap;
                                                 transition: all 0.3s;">
                                            <span class="d-inline-flex align-items-center gap-2 position-relative"
                                                style="{{ $isActive ? 'border-bottom: 3px solid currentColor; padding-bottom: 4px;' : '' }}">
                                                @if (!empty($btn['image_url']))
                                                    <img loading="lazy" src="{{ $btn['image_url'] }}" height="60"
                                                        style="height: 60px; width: auto; object-fit: contain;">
                                                @elseif(!empty($btn['icon']))
                                                    <i class="{{ $btn['icon'] }}"></i>
                                                @endif
                                                {{ $btn['label'] ?? '' }}
                                            </span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>

                        {{-- NavSub Navigation (Chỉ hiện trong Offcanvas trên Mobile) --}}
                        @if (!empty($selectedButtons))
                            <ul class="navbar-nav d-flex flex-column mb-0 d-lg-none"
                                style="gap: 0;">
                                @foreach ($selectedButtons as $btn)
                                    @if (($btn['visible'] ?? true) !== false)
                                        @php
                                            $linkUrl = $btn['link'] ?? '#';
                                            $isActive = false;
                                            if ($linkUrl !== '#' && $linkUrl !== '') {
                                                $parsedPath = parse_url($linkUrl, PHP_URL_PATH) ?? '/';
                                                if (trim($parsedPath, '/') === trim(request()->getPathInfo(), '/')) {
                                                    $isActive = true;
                                                }
                                            }
                                        @endphp
                                        <li class="nav-item w-100">
                                            <a href="{{ $linkUrl }}"
                                                class="nav-link btn d-flex align-items-center justify-content-start px-1 py-2 text-start"
                                                style="background-color: transparent !important;
                                                     color: {{ $headerTextColor }} !important;
                                                     border: none !important;
                                                     box-shadow: none !important;
                                                     border-radius: {{ ($btn['border_radius'] ?? 0) . 'px' }};
                                                     font-weight: 600;
                                                     font-size: {{ $navsubFontSize }};
                                                     white-space: nowrap;">
                                                <span class="d-inline-flex align-items-center gap-2 position-relative"
                                                    style="{{ $isActive ? 'border-bottom: 3px solid currentColor; padding-bottom: 4px;' : '' }}">
                                                    @if (!empty($btn['image_url']))
                                                        <img loading="lazy" src="{{ $btn['image_url'] }}"
                                                            height="40"
                                                            style="height: 40px; width: auto; object-fit: contain;">
                                                    @elseif(!empty($btn['icon']))
                                                        <i class="{{ $btn['icon'] }}"></i>
                                                    @endif
                                                    {{ $btn['label'] ?? '' }}
                                                </span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>


            @endif

        </div>
    </nav>
    {{-- NavSub: Hàng 2 (Chỉ hiện Desktop, w-100) --}}
    @if (!empty($selectedButtons))
        @php
            $containerClass = !empty($content['full_width']) ? 'container-fluid px-0' : 'container';
        @endphp
        <div class="w-100 d-none d-lg-block"
            style="background-color: {{ $navsubBg }}; border-top: 1px solid rgba(128,128,128,0.08);">
            <div class="{{ $containerClass }} d-flex align-items-center justify-content-center" style="min-height: {{ $navsubHeight }};">
                <ul class="navbar-nav d-flex flex-row align-items-center justify-content-evenly mb-0 w-100"
                    style="gap: 15px; padding: 10px 0;">
                    @foreach ($selectedButtons as $btn)
                        @if (($btn['visible'] ?? true) !== false)
                            @php
                                $linkUrl = $btn['link'] ?? '#';
                                $isActive = false;
                                if ($linkUrl !== '#' && $linkUrl !== '') {
                                    $parsedPath = parse_url($linkUrl, PHP_URL_PATH) ?? '/';
                                    if (trim($parsedPath, '/') === trim(request()->getPathInfo(), '/')) {
                                        $isActive = true;
                                    }
                                }
                            @endphp
                            <li class="nav-item">
                                <a href="{{ $linkUrl }}"
                                    class="nav-link btn d-flex align-items-center justify-content-center px-3 py-1"
                                    style="background-color: {{ $btn['bg_color'] ?? 'transparent' }};
                                             color: {{ $btn['text_color'] ?? ($content['text_color'] ?? '#000000') }};
                                             border-radius: {{ ($btn['border_radius'] ?? 0) . 'px' }};
                                             font-weight: 500;
                                             font-size: {{ $navsubFontSize }};
                                             white-space: nowrap;
                                             transition: all 0.3s;
                                             opacity: 0.9;">
                                    <span class="d-inline-flex align-items-center gap-2 position-relative"
                                        style="{{ $isActive ? 'border-bottom: 2px solid currentColor; padding-bottom: 2px;' : '' }}">
                                        @if (!empty($btn['image_url']))
                                            <img loading="lazy" src="{{ $btn['image_url'] }}" height="35"
                                                style="height: 35px; width: auto; object-fit: contain;">
                                        @elseif(!empty($btn['icon']))
                                            <i class="{{ $btn['icon'] }}" style="font-size: 0.8rem;"></i>
                                        @endif
                                        {{ $btn['label'] ?? '' }}
                                    </span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</header>

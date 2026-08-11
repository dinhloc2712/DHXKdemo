<div class="globe-3d-container py-5 d-flex flex-column justify-content-center align-items-center reveal"
    style="--user-size: {{ $content['size'] ?? 300 }}px; position: relative; z-index: 10;">

    <div class="globe-wrapper position-relative d-flex justify-content-center align-items-center">

        {{-- Dashed Orbit Ring --}}
        <div class="globe-orbit-ring position-absolute d-flex justify-content-center align-items-center">
            {{-- Orbiting Satellites --}}
            @if (!empty($content['orbit_items']))
                @php $totalItems = count($content['orbit_items']); @endphp
                @foreach ($content['orbit_items'] as $idx => $item)
                    <div class="satellite-item position-absolute"
                        style="--item-angle: {{ ($idx * 360) / $totalItems }}deg;">
                        {{-- Xoay ngược góc ban đầu để item đứng thẳng --}}
                        <div style="transform: rotate(calc(-1 * var(--item-angle)));">
                            {{-- Xoay ngược liên tục để giữ item đứng thẳng khi quỹ đạo quay --}}
                            <div class="satellite-counter-rotate">
                                <a href="{{ $item['url'] ?? '#' }}"
                                    class="d-flex flex-column align-items-center text-decoration-none group">
                                    <div
                                        class="satellite-icon-box bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center overflow-hidden border border-white border-2">
                                        @if (!empty($item['icon']))
                                            <img loading="lazy" src="{{ $item['icon'] }}"
                                                style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="fas fa-star text-warning"></i>
                                        @endif
                                    </div>
                                    @if (!empty($item['label']))
                                        <span class="text-white satellite-label">{{ $item['label'] }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                    {{-- Airplane flying directly between satellites --}}
                    @if (!isset($content['show_airplane']) || filter_var($content['show_airplane'], FILTER_VALIDATE_BOOLEAN))
                        <div class="airplane-item position-absolute"
                            style="--item-angle: {{ ($idx * 360) / $totalItems + 180 / $totalItems }}deg; z-index: 5;">
                            <img loading="lazy" src="{{ asset('globe-plane.png') }}" class="airplane-icon"
                                alt="Airplane">
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        {{-- Inner Globe Element --}}
        <div class="globe-element position-relative d-flex justify-content-center align-items-center">

            {{-- The Rotating Earth --}}
            <div class="earth-3d shadow-lg" style="animation-duration: {{ $content['rotation_speed'] ?? 15 }}s;">
            </div>

            {{-- Center Image / Logo --}}
            @if (!empty($content['center_image']))
                <div class="globe-center-overlay position-absolute top-50 start-50 translate-middle reveal"
                    style="transition-delay: 0.3s;">
                    <img loading="lazy" src="{{ $content['center_image'] }}"
                        style="width: 100%; height: auto; object-fit: contain; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));">
                </div>
            @endif
        </div>
    </div>

    {{-- Title if any --}}
    @if (!empty($content['title']))
        <div class="mt-4 globe-title-box">
            <h3 class="fw-bold text-center mb-0">
                {{ $content['title'] }}
            </h3>
        </div>
    @endif
</div>

<style>
    /* Prevent horizontal overflow on mobile */
    .block-globe,
    .globe-3d-container {
        width: 100%;
        max-width: 100%;
        overflow: hidden !important;
    }

    .globe-3d-container {
        /* Default Responsive Size Calculation */
        --base-size: var(--user-size, 380px);
        --orbit-size: calc(var(--base-size) * 2);
        --icon-size: 160px;
        --label-font: 0.65rem;
        min-height: calc(var(--orbit-size) + var(--icon-size) * 2);
    }

    @media (max-width: 768px) {
        .globe-3d-container {
            --base-size: clamp(140px, 45vw, 220px);
            --orbit-size: min(calc(var(--base-size) * 1.7), 92vw);
            --icon-size: 45px;
            --label-font: 0.55rem;
        }
    }

    .globe-wrapper {
        width: var(--orbit-size);
        height: var(--orbit-size);
        max-width: 92vw;
        max-height: 92vw;
    }

    .globe-orbit-ring {
        width: 100%;
        height: 100%;
        border: 1.5px dashed rgba(255, 255, 255, 0.4);
        border-radius: 50%;
        pointer-events: none;
        z-index: 1;
        animation: rotate-ring 60s linear infinite;
    }

    .satellite-item {
        --dist: var(--base-size);
        transform: rotate(var(--item-angle)) translateY(calc(-1 * var(--dist)));
        pointer-events: auto;
    }

    .satellite-counter-rotate {
        animation: rotate-ring-reverse 60s linear infinite;
    }

    .satellite-icon-box {
        width: var(--icon-size);
        height: var(--icon-size);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .airplane-item {
        --dist: var(--base-size);
        transform: rotate(var(--item-angle)) translateY(calc(-1 * var(--dist)));
        pointer-events: none;
    }

    .airplane-icon {
        width: 180px;
        height: auto;
        transform: rotate(0deg);
        /* Adjust rotation to make plane face the path */
        filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.4));
    }

    .satellite-label {
        font-family: {{ $content['font_family'] ?? 'Arial' }} !important;
        color: {{ $content['text_color'] ?? '#000' }} !important;
        font-size: {{ $content['font_size'] ?? 12 }}px !important;
        font-weight: bold;
        white-space: pre-line;
        text-align: center;
        line-height: 1.2;
        margin-top: 15px !important;
        display: inline-block;
        width: auto;
        min-width: 0;
        max-width: min(150px, 42vw);
        padding: 0 !important;
        overflow-wrap: anywhere;
    }

    @media (max-width: 768px) {
        .block-globe {
            padding: 0 !important;
        }

        .globe-3d-container {
            --base-size: clamp(120px, 40vw, 180px);
            --orbit-size: min(calc(var(--base-size) * 1.7), 92vw);
            --icon-size: 45px;
            --label-font: 0.55rem;
        }

        .satellite-item,
        .airplane-item {
            --dist: calc(var(--base-size) * 0.85);
        }

        .airplane-icon {
            width: 70px;
            height: auto;
            transform: rotate(0deg);
            /* Adjust rotation to make plane face the path */
            filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.4));
        }

        .satellite-label {
            font-size: calc({{ $content['font_size'] ?? 12 }}px / 2) !important;
        }

        .globe-title-box h3 {
            font-size: 0.8rem !important;
        }


    }

    .globe-element {
        width: var(--base-size);
        height: var(--base-size);
        z-index: 2;
    }

    .earth-3d {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 4px solid #ffffffff;
        background: url('{{ asset('earth-map.png') }}');
        background-size: cover;
        background-repeat: repeat-x;
        box-shadow: inset 0 0 10px rgba(120, 0, 0, 0.95),
            inset -20px -20px 10px rgba(0, 0, 0, 0.8),
            inset 20px 20px 10px rgba(255, 255, 255, 0.25),
            0 0 10px rgba(255, 255, 255, 0.4);
        animation: rotate-earth linear infinite;
        position: relative;
        overflow: hidden;
    }

    .earth-3d::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.8) 0%, transparent 80%);
        box-shadow: inset 0 0 40px rgba(0, 0, 0, 1), inset 0 0 60px rgba(71, 71, 71, 1);
        border-radius: 50%;
        pointer-events: none;
    }

    .globe-center-overlay {
        width: 75%;
        z-index: 10;
    }

    .globe-title-box h3 {
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    @keyframes rotate-earth {
        0% {
            background-position: 0 0;
        }

        100% {
            background-position: 200% 0;
        }
    }

    @keyframes rotate-ring {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes rotate-ring-reverse {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(-360deg);
        }
    }
</style>

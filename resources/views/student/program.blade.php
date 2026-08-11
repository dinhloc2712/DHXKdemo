@extends('layouts.student')

@section('title', 'Chương trình Du học & Xuất khẩu')

@section('styles')
    @once
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @endonce
    
    <style>
        /* Swiper slider custom styling for premium looks */
        .swiper-button-next::after, .swiper-button-prev::after {
            font-size: 1.1rem !important;
            font-weight: bold;
        }
        .swiper-button-next, .swiper-button-prev {
            color: #0077b6 !important;
            width: 40px !important;
            height: 40px !important;
            background: #ffffff;
            border-radius: 50%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            top: 50% !important;
            margin-top: -20px !important;
            transition: all 0.2s ease;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            background-color: #f8fafc;
            transform: scale(1.08);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .swiper-pagination-bullet-active {
            background: #0077b6 !important;
        }
        
        /* Card styles matching premium aesthetics */
        .premium-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            text-decoration: none !important;
        }

        .premium-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #cbd5e1;
        }

        .premium-card .card-thumb-wrap {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
            background-color: #cbd5e1;
        }

        .premium-card .card-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .premium-card:hover .card-thumb-wrap img {
            transform: scale(1.08);
        }

        .premium-card .card-body-wrap {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .premium-card .card-tag {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0077b6;
            margin-bottom: 8px;
        }

        .premium-card .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 1.4;
            color: #0f172a;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 2.8em;
            transition: color 0.2s ease;
        }

        .premium-card:hover .card-title {
            color: #0077b6;
        }

        .premium-card .card-summary {
            font-size: 0.88rem;
            line-height: 1.5;
            color: #64748b;
            margin-bottom: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .premium-card .card-footer-wrap {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .premium-card .read-more-btn {
            font-size: 0.82rem;
            font-weight: 700;
            color: #0077b6;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: gap 0.2s;
        }

        .premium-card:hover .read-more-btn {
            gap: 10px;
        }

        /* Empty state styling */
        .empty-box {
            padding: 40px 20px;
            text-align: center;
            background: #ffffff;
            border-radius: 16px;
            border: 2px dashed #cbd5e1;
        }

        /* Marquee notification */
        .marquee-box {
            background-color: rgba(0, 119, 182, 0.06);
            border-radius: 12px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            overflow: hidden;
            border: 1px solid rgba(0, 119, 182, 0.15);
        }

        .marquee-icon {
            color: #0077b6;
            font-size: 1.1rem;
            margin-right: 12px;
            z-index: 2;
            flex-shrink: 0;
            animation: pulse-icon 1.5s infinite;
        }

        @keyframes pulse-icon {
            0% { transform: scale(1); }
            50% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }

        .marquee-text-wrap {
            overflow: hidden;
            width: 100%;
            display: flex;
        }

        .marquee-content {
            display: flex;
            width: max-content;
            animation: marquee-seamless 25s linear infinite;
        }

        .marquee-item {
            white-space: nowrap;
            padding-right: 100px; /* Space between the text loops */
            font-weight: 600;
            color: #0077b6;
            font-size: 0.9rem;
            line-height: 20px;
        }

        .marquee-box:hover .marquee-content {
            animation-play-state: paused;
        }

        @keyframes marquee-seamless {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        @media (max-width: 768px) {
            .swiper-button-next, .swiper-button-prev {
                display: none !important;
            }
        }
    </style>
@endsection

@section('content')
<div class="container-fluid py-4 animate__animated animate__fadeIn">
    {{-- Running text marquee --}}
    @if(!empty($marqueeText))
    <div class="marquee-box mb-4">
        <i class="fas fa-bullhorn marquee-icon"></i>
        <div class="marquee-text-wrap">
            <div class="marquee-content">
                <div class="marquee-item">{{ $marqueeText }}</div>
                <div class="marquee-item">{{ $marqueeText }}</div>
            </div>
        </div>
    </div>
    @endif

    {{-- Header title inside dashboard --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold text-dark"><i class="fas fa-graduation-cap me-2 text-primary"></i>Chương trình Du học & Xuất khẩu</h4>
            <div class="text-muted small">Xem thông tin chi tiết về các chương trình du học và cơ hội làm việc quốc tế uy tín.</div>
        </div>
    </div>

    {{-- Block 1: Du học --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3 d-flex align-items-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-university me-2"></i>Chương Trình Du Học
            </h5>
        </div>
        <div class="card-body position-relative">
            @if ($studyAbroadPosts->count() > 0)
                <div class="position-relative px-md-4">
                    <div class="swiper study-abroad-slider overflow-hidden">
                        <div class="swiper-wrapper">
                            @foreach ($studyAbroadPosts as $p)
                                <div class="swiper-slide h-auto d-flex pb-4">
                                    <a href="{{ route('posts.show', $p->slug ?: $p->id) }}" target="_blank" class="premium-card">
                                        <div class="card-thumb-wrap">
                                            @if ($p->thumbnail)
                                                <img src="{{ asset($p->thumbnail) }}" alt="{{ $p->title }}" loading="lazy">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                                    <i class="far fa-image fa-2x"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-body-wrap">
                                            <div class="card-tag">Du học</div>
                                            <h4 class="card-title">{{ $p->title }}</h4>
                                            @if (!empty($p->summary))
                                                <p class="card-summary">{{ \Illuminate\Support\Str::limit(strip_tags($p->summary), 120) }}</p>
                                            @endif
                                            <div class="card-footer-wrap">
                                                <span class="read-more-btn">
                                                    Xem chi tiết <i class="fas fa-arrow-right"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-next study-abroad-slider-next bg-white shadow-sm rounded-circle text-primary border"></div>
                    <div class="swiper-button-prev study-abroad-slider-prev bg-white shadow-sm rounded-circle text-primary border"></div>
                    <div class="swiper-pagination study-abroad-slider-pagination mt-3"></div>
                </div>
            @else
                <div class="empty-box">
                    <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                    <h6 class="fw-bold text-dark">Chưa có bài viết nào</h6>
                    <p class="text-muted small mb-0">Các chương trình tuyển sinh du học đang được cập nhật liên tục.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Block 2: Xuất khẩu --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 d-flex align-items-center">
            <h5 class="mb-0 fw-bold text-success">
                <i class="fas fa-plane-departure me-2"></i>Xuất Khẩu Lao Động & Kỹ Sư
            </h5>
        </div>
        <div class="card-body position-relative">
            @if ($exportPosts->count() > 0)
                <div class="position-relative px-md-4">
                    <div class="swiper export-slider overflow-hidden">
                        <div class="swiper-wrapper">
                            @foreach ($exportPosts as $p)
                                <div class="swiper-slide h-auto d-flex pb-4">
                                    <a href="{{ route('posts.show', $p->slug ?: $p->id) }}" target="_blank" class="premium-card">
                                        <div class="card-thumb-wrap">
                                            @if ($p->thumbnail)
                                                <img src="{{ asset($p->thumbnail) }}" alt="{{ $p->title }}" loading="lazy">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                                    <i class="far fa-image fa-2x"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-body-wrap">
                                            <div class="card-tag">Xuất khẩu</div>
                                            <h4 class="card-title">{{ $p->title }}</h4>
                                            @if (!empty($p->summary))
                                                <p class="card-summary">{{ \Illuminate\Support\Str::limit(strip_tags($p->summary), 120) }}</p>
                                            @endif
                                            <div class="card-footer-wrap">
                                                <span class="read-more-btn">
                                                    Xem chi tiết <i class="fas fa-arrow-right"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-next export-slider-next bg-white shadow-sm rounded-circle text-primary border"></div>
                    <div class="swiper-button-prev export-slider-prev bg-white shadow-sm rounded-circle text-primary border"></div>
                    <div class="swiper-pagination export-slider-pagination mt-3"></div>
                </div>
            @else
                <div class="empty-box">
                    <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                    <h6 class="fw-bold text-dark">Chưa có bài viết nào</h6>
                    <p class="text-muted small mb-0">Các chương trình xuất khẩu lao động & kỹ sư đang được chuẩn bị cập nhật.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                // Init Study Abroad Slider
                new Swiper('.study-abroad-slider', {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    loop: {{ $studyAbroadPosts->count() > 3 ? 'true' : 'false' }},
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    pagination: {
                        el: '.study-abroad-slider-pagination',
                        clickable: true,
                        dynamicBullets: true
                    },
                    navigation: {
                        nextEl: '.study-abroad-slider-next',
                        prevEl: '.study-abroad-slider-prev',
                    },
                    breakpoints: {
                        768: {
                            slidesPerView: 2,
                        },
                        992: {
                            slidesPerView: 3,
                        }
                    }
                });

                // Init Export Slider
                new Swiper('.export-slider', {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    loop: {{ $exportPosts->count() > 3 ? 'true' : 'false' }},
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    pagination: {
                        el: '.export-slider-pagination',
                        clickable: true,
                        dynamicBullets: true
                    },
                    navigation: {
                        nextEl: '.export-slider-next',
                        prevEl: '.export-slider-prev',
                    },
                    breakpoints: {
                        768: {
                            slidesPerView: 2,
                        },
                        992: {
                            slidesPerView: 3,
                        }
                    }
                });
            }
        });
    </script>
@endsection

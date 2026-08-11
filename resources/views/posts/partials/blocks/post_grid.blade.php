@php
    $blockId = $block->id ?? rand(1000, 9999);
    $categoryId = $content['category_id'] ?? null;
    $itemsPerPage = $content['items_per_page'] ?? null;
    $itemsLimit = $content['items_limit'] ?? null;
    $ajaxPagination = !empty($content['ajax_pagination']);
    $layoutType = $content['layout_type'] ?? 'grid';
    $isSlider = $layoutType === 'slider';
    $sliderId = 'post-slider-' . $blockId;
    $columns = (int) ($content['columns'] ?? 3);
    if ($columns < 1) $columns = 3;
    $sliderAutoplay = !empty($content['slider_autoplay']);
    $sliderAutoplaySpeed = (int) ($content['slider_autoplay_speed'] ?? 3000);
    if ($sliderAutoplaySpeed < 500) $sliderAutoplaySpeed = 3000;

    $postsQuery = \App\Models\Post::with('blocks')
        ->where('status', 'published')
        ->where(function($q) {
            $q->where('hide_in_list', false)->orWhereNull('hide_in_list');
        })
        ->latest();

    if (!empty($categoryId)) {
        // Thu thập ID của danh mục được chọn VÀ tất cả danh mục con (đệ quy)
        $collectDescendantIds = function (int $parentId) use (&$collectDescendantIds): array {
            $ids = [$parentId];
            $children = \App\Models\PostCategory::where('parent_id', $parentId)->pluck('id');
            foreach ($children as $childId) {
                $ids = array_merge($ids, $collectDescendantIds($childId));
            }
            return $ids;
        };
        $categoryIds = $collectDescendantIds((int) $categoryId);
        $postsQuery->whereIn('category_id', $categoryIds);
    }

    if (!empty($itemsLimit)) {
        $postsQuery->limit($itemsLimit);
    }

    $pageName = 'page_' . $blockId;
    if (!empty($itemsPerPage) && $itemsPerPage > 0) {
        $postsList = $postsQuery
            ->paginate($itemsPerPage, ['*'], $pageName)
            ->withQueryString()
            ->fragment('post-grid-' . $blockId);
    } else {
        $postsList = $postsQuery->get();
    }
@endphp

<div id="post-grid-{{ $blockId }}" class="post-grid-container" data-ajax="{{ $ajaxPagination ? 'true' : 'false' }}">
    <div class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }}">
        @if ($postsList->count() > 0)
            @php
                $mobileLayout = $content['mobile_layout'] ?? '';
                
                // Calculate Bootstrap columns (only support standard values)
                $lgCol = 4; // Default 3 columns
                if ($columns == 1) $lgCol = 12;
                elseif ($columns == 2) $lgCol = 6;
                elseif ($columns == 3) $lgCol = 4;
                elseif ($columns == 4) $lgCol = 3;
                elseif ($columns == 6) $lgCol = 2;
                elseif ($columns == 5) $lgCol = 2; // Fallback for 5 cols in Bootstrap grid (will be slightly off or need custom CSS)
                
                $rowClasses = 'row g-4 mb-5';
                $colClasses = "col-12 col-md-6 col-lg-{$lgCol} d-flex";
                
                if ($mobileLayout === 'scroll') {
                    $rowClasses .= ' custom-mobile-scroll';
                }
            @endphp

            @if($mobileLayout === 'scroll')
                <style>
                    @media (max-width: 767.98px) {
                        .custom-mobile-scroll {
                            display: flex !important;
                            flex-wrap: nowrap !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                            -webkit-overflow-scrolling: touch;
                            scroll-snap-type: x mandatory;
                            padding-bottom: 1rem;
                            scrollbar-width: none;
                        }
                        .custom-mobile-scroll::-webkit-scrollbar {
                            display: none;
                        }
                        .custom-mobile-scroll > .d-flex {
                            flex: 0 0 85% !important;
                            max-width: 85% !important;
                            scroll-snap-align: center;
                        }
                    }
                </style>
            @endif

            @if($isSlider)
                @once
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
                    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
                @endonce
                <style>
                    .swiper-button-next::after, .swiper-button-prev::after { font-size: 1rem !important; font-weight: bold; }
                    .post-grid-container .swiper-pagination-bullet-active { background: #004a80 !important; }
                    .post-grid-container .swiper-slide { height: auto; }
                </style>
                <div class="position-relative mb-5 px-md-4">
                    <div class="swiper {{ $sliderId }}">
                        <div class="swiper-wrapper">
            @else
                <div class="{{ $rowClasses }}">
            @endif
                @foreach ($postsList as $p)
                    @php
                        $displayType = $content['display_type'] ?? '';

                        // Lấy course_info block của bài viết này
                        $pCourseInfo = $p->blocks->firstWhere('type', 'course_info')?->content ?? [];
                        $ciMeta = $pCourseInfo['meta_items'] ?? [];

                        // Lấy job_detail block của bài viết này
                        $pJobDetail = $p->blocks->firstWhere('type', 'job_detail')?->content ?? [];
                        $job = null;
                        if ($displayType === 'job' && !empty($pJobDetail['job_posting_id'])) {
                            $job = \App\Models\JobPosting::with('salaries')->find($pJobDetail['job_posting_id']);
                        }

                        $langItem = collect($ciMeta)->first(
                            fn($m) => str_contains(strtolower($m['icon'] ?? ''), 'language') ||
                                str_contains(strtolower($m['label'] ?? ''), 'ngôn ngữ') ||
                                str_contains(strtolower($m['label'] ?? ''), 'language'),
                        );
                        $otherMeta = collect($ciMeta)->reject(
                            fn($m) => str_contains(strtolower($m['icon'] ?? ''), 'language') ||
                                str_contains(strtolower($m['label'] ?? ''), 'ngôn ngữ') ||
                                str_contains(strtolower($m['label'] ?? ''), 'language'),
                        );
                    @endphp
                    <div class="{{ $isSlider ? 'swiper-slide h-auto d-flex' : $colClasses }}">
                        @if ($displayType === 'tour')
                            @php
                                $pText = $p->blocks->firstWhere('type', 'text')?->content ?? [];
                                $tour = !empty($pText['sidebar_booking_tour_id']) ? \App\Models\Tour::find($pText['sidebar_booking_tour_id']) : null;
                                
                                $tourImages = [];
                                if ($p->thumbnail) $tourImages[] = str_starts_with($p->thumbnail, 'http') ? $p->thumbnail : asset($p->thumbnail);
                                
                                foreach ($p->blocks as $b) {
                                    if ($b->type === 'image' && !empty($b->content['url'])) {
                                        $url = $b->content['url'];
                                        $tourImages[] = str_starts_with($url, 'http') ? $url : asset($url);
                                    } elseif ($b->type === 'slider' && !empty($b->content['slides'])) {
                                        foreach ($b->content['slides'] as $slide) {
                                            if (!empty($slide['image'])) {
                                                $url = $slide['image'];
                                                $tourImages[] = str_starts_with($url, 'http') ? $url : asset($url);
                                            }
                                        }
                                    }
                                }
                                $tourImages = array_values(array_unique($tourImages));
                                $mainImage = $tourImages[0] ?? asset('images/placeholder.jpg');
                                $subImages = array_slice($tourImages, 1, 3);
                                
                                $discount = 0;
                                if ($tour && $tour->web_price > 0 && $tour->web_promotional_price > 0 && $tour->web_price > $tour->web_promotional_price) {
                                    $discount = round((($tour->web_price - $tour->web_promotional_price) / $tour->web_price) * 100);
                                }
                            @endphp
                            <a href="{{ route('posts.show', $p->slug ?: $p->id) }}"
                                class="text-decoration-none d-block w-100 bg-white rounded-4 border p-3 d-flex flex-column shadow-sm"
                                style="transition: all 0.3s ease; height: 100%;">
                                
                                {{-- Images Area --}}
                                <div class="d-flex gap-2 mb-3 w-100" style="height: 280px;">
                                    <div class="position-relative h-100 {{ count($subImages) > 0 ? 'w-65' : 'w-100' }}" style="{{ count($subImages) > 0 ? 'width: 65%;' : 'width: 100%;' }}">
                                        @if(empty($tourImages))
                                            <div class="w-100 h-100 rounded-3 bg-secondary opacity-25"></div>
                                        @else
                                            <img src="{{ $mainImage }}" class="w-100 h-100 rounded-3" style="object-fit: cover;">
                                        @endif
                                        @if ($discount > 0)
                                            <span class="position-absolute top-0 start-0 m-2 px-3 py-1 text-white rounded-pill fw-bold" style="background-color: #004a80; font-size: 0.85rem;">{{ $discount }}% Off</span>
                                        @endif
                                    </div>
                                    
                                    @if (count($subImages) > 0)
                                    <div class="d-flex flex-column gap-2 h-100" style="width: 35%;">
                                        @foreach($subImages as $subImg)
                                        <img src="{{ $subImg }}" class="w-100 rounded-3" style="flex: 1; min-height: 0; object-fit: cover;">
                                        @endforeach
                                        @for($i = count($subImages); $i < 3; $i++)
                                        <div class="w-100 rounded-3 bg-light" style="flex: 1; min-height: 0;"></div>
                                        @endfor
                                    </div>
                                    @endif
                                </div>
                                
                                {{-- Body Area --}}
                                <div class="d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="fw-bold" style="color: #004a80; font-size: 0.95rem;">
                                            <i class="far fa-clock me-1"></i> {{ $tour->duration ?? '3 ngày 2 đêm' }}
                                        </div>
                                        <div class="text-warning small d-flex align-items-center">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <span class="text-dark fw-bold ms-2" style="font-size: 0.85rem;">5.0</span>
                                        </div>
                                    </div>
                                    
                                    <h5 class="fw-bold lh-base mb-3 mt-1" style="color: {{ $content['text_color'] ?? '#034166' }}; font-size: 1.25rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $p->title }}
                                    </h5>
                                    
                                    <div class="mb-3 fw-semibold" style="color: #00b4d4; font-size: 1rem;">
                                        <i class="fas fa-map-marker-alt me-1"></i> {{ $tour->destination ?? 'Đang cập nhật' }}
                                    </div>
                                    
                                    <div class="mt-auto pt-2 d-flex align-items-end justify-content-between">
                                        <div>
                                            @if ($tour && $tour->web_promotional_price > 0)
                                                <div class="fw-bold" style="color: #d32f2f; font-size: 1.6rem; line-height: 1.1;">{{ number_format($tour->web_promotional_price, 0, ',', '.') }}đ</div>
                                                @if ($tour->web_price > $tour->web_promotional_price)
                                                    <div class="text-secondary text-decoration-line-through mt-1" style="font-size: 1rem;">{{ number_format($tour->web_price, 0, ',', '.') }}đ</div>
                                                @else
                                                    <div class="mt-1" style="height: 1.5rem;"></div>
                                                @endif
                                            @elseif ($tour && $tour->web_price > 0)
                                                <div class="fw-bold" style="color: #d32f2f; font-size: 1.6rem; line-height: 1.1;">{{ number_format($tour->web_price, 0, ',', '.') }}đ</div>
                                                <div class="mt-1" style="height: 1.5rem;"></div>
                                            @else
                                                <div class="fw-bold" style="color: #d32f2f; font-size: 1.6rem; line-height: 1.1;">Liên hệ</div>
                                            @endif
                                        </div>
                                        <div class="btn text-white fw-bold px-4 py-2" style="background-color: #004a80; border-radius: 10px; font-size: 1.1rem; flex-shrink: 0;">
                                            Khám phá
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @else
                            <a href="{{ route('posts.show', $p->slug ?: $p->id) }}"
                                class="text-decoration-none group rounded-4 overflow-hidden d-block article-related-item shadow-sm w-100 d-flex flex-column"
                                style="background-color: #fafafa; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                
                                @if ($p->thumbnail)
                                    <img src="{{ asset($p->thumbnail) }}" alt="{{ $p->title }}" class="w-100 m-0"
                                        style="height: 220px; object-fit: cover; display: block; filter: brightness(0.98);">
                                @else
                                    <div class="w-100 m-0 bg-secondary" style="height: 220px;"></div>
                                @endif

                                <div class="p-4 d-flex flex-column flex-grow-1"
                                    style="border: 1px solid #f0f0f0; border-top: none; border-radius: 0 0 16px 16px;">

                                    @if ($displayType === 'job' && $job)
                                        {{-- Tuyển dụng --}}
                                        <h6 class="fw-bold lh-base mb-4"
                                            style="color: {{ $content['text_color'] ?? '#034166' }}; font-size: 18px; text-transform: none; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.8em;">
                                            {{ $p->title }}
                                        </h6>

                                        <div class="mt-auto pt-3 border-top border-light">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-center bg-light rounded-circle"
                                                    style="width: 36px; height: 36px;">
                                                    <i class="fas fa-coins" style="color: #034166;"></i>
                                                </div>
                                                <span class="fw-bold" style="color: #333; font-size: 15px;">
                                                    @if ($job->salaries->count() > 0)
                                                        {{ $job->salaries->first()->amount }}
                                                    @else
                                                        Thỏa thuận
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-center bg-light rounded-circle"
                                                    style="width: 36px; height: 36px;">
                                                    <i class="fas fa-map-marker-alt" style="color: #034166;"></i>
                                                </div>
                                                <span class="fw-bold"
                                                    style="color: #333; font-size: 15px;">{{ $job->region }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="d-flex align-items-center justify-content-center bg-light rounded-circle"
                                                    style="width: 36px; height: 36px;">
                                                    <i class="fas fa-history" style="color: #034166;"></i>
                                                </div>
                                                <span class="fw-bold" style="color: #333; font-size: 15px;">Hạn cuối:
                                                    {{ $job->end_date ? $job->end_date->format('d/m/Y') : 'Chưa cập nhật' }}</span>
                                            </div>
                                        </div>
                                    @elseif($displayType === 'course')
                                        {{-- Khóa học --}}
                                        {{-- Meta items: thời gian học, số học viên... --}}
                                        @if ($otherMeta->count() > 0 || !empty($pCourseInfo['student_count']))
                                            <div class="d-flex align-items-center justify-content-between mb-2"
                                                style="font-size: 13px; color: #666;">
                                                <div class="d-flex align-items-center gap-3">
                                                    @foreach ($otherMeta as $meta)
                                                        <span class="d-flex align-items-center gap-1">
                                                            @if (!empty($meta['icon']))
                                                                <i class="{{ $meta['icon'] }}"
                                                                    style="font-size: 13px;"></i>
                                                            @endif
                                                            {{ $meta['value'] ?? '' }}
                                                        </span>
                                                    @endforeach
                                                </div>

                                                @if (!empty($pCourseInfo['student_count']))
                                                    <span class="d-flex align-items-center gap-1 text-nowrap">
                                                        <i class="fas fa-users" style="font-size: 13px;"></i>
                                                        {{ $pCourseInfo['student_count'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        @if ($langItem)
                                            <div class="mb-2">
                                                <span class="badge rounded-pill px-3 py-1 fw-semibold"
                                                    style="background-color: {{ $pCourseInfo['bg_color'] ?? '#1a3a5c' }}; color: {{ $pCourseInfo['title_color'] ?? '#fff' }}; font-size: 12px;">
                                                    {{ $langItem['value'] ?? '' }}
                                                </span>
                                            </div>
                                        @endif

                                        <h6 class="fw-bold lh-base mb-2"
                                            style="color: {{ $content['text_color'] ?? '#004a80' }}; font-size: 16px; text-transform: uppercase;">
                                            {{ $p->title }}
                                        </h6>
                                        @if (!empty($p->summary))
                                            <p class="text-secondary mb-0 mt-2"
                                                style="font-size: 14.5px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-transform: none;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($p->summary), 150) }}
                                            </p>
                                        @endif
                                    @else
                                        {{-- Hiển thị mặc định bài viết --}}
                                        <h6 class="fw-bold lh-base mb-2"
                                            style="color: {{ $content['text_color'] ?? '#004a80' }}; font-size: 16px; text-transform: uppercase;">
                                            {{ $p->title }}
                                        </h6>
                                        @if (!empty($p->summary))
                                            <p class="text-secondary mb-0 mt-2"
                                                style="font-size: 14.5px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-transform: none;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($p->summary), 150) }}
                                            </p>
                                        @endif
                                    @endif
                                </div>
                            </a>
                        @endif
                    </div>
                @endforeach
            @if($isSlider)
                        </div>
                    </div>
                    <div class="swiper-button-next {{ $sliderId }}-next bg-white shadow-sm rounded-circle text-primary border" style="width: 40px; height: 40px; margin-top: -20px;"></div>
                    <div class="swiper-button-prev {{ $sliderId }}-prev bg-white shadow-sm rounded-circle text-primary border" style="width: 40px; height: 40px; margin-top: -20px;"></div>
                    <div class="swiper-pagination {{ $sliderId }}-pagination mt-4"></div>
                </div>
            @else
                </div>
            @endif

            @if (method_exists($postsList, 'hasPages') && $postsList->hasPages())
                <style>
                    /* Ẩn dòng chữ "Showing 1 to 10 of... " của Laravel Bootstrap 5 Pagination mặc định */
                    #post-grid-{{ $blockId }} .pagination-wrapper nav>div.d-sm-flex {
                        justify-content: center !important;
                    }

                    #post-grid-{{ $blockId }} .pagination-wrapper nav>div.d-sm-flex>div:first-child {
                        display: none !important;
                    }

                    /* Bỏ nền, bỏ viền của các nút phân trang */
                    #post-grid-{{ $blockId }} .pagination-wrapper .page-link {
                        border: none !important;
                        background: transparent !important;
                        color: #6c757d;
                        font-weight: 500;
                    }

                    /* Nổi bật số trang hiện tại */
                    #post-grid-{{ $blockId }} .pagination-wrapper .page-item.active .page-link {
                        background: transparent !important;
                        color: #034166 !important;
                        font-weight: bold;
                    }

                    /* Ẩn hoàn toàn các nút bị vô hiệu hóa (Trang 1 thì ẩn lùi, Trang cuối thì ẩn tới) */
                    #post-grid-{{ $blockId }} .pagination-wrapper .page-item.disabled {
                        display: none !important;
                    }
                </style>
                <div class="d-flex justify-content-center mt-4 mb-3 pagination-wrapper">
                    {{ $postsList->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="text-center py-5 text-muted">
                <i class="fas fa-folder-open mb-3 fs-3 text-secondary opacity-50"></i>
                <p class="mb-0">Chưa có bài viết nào trong mục này.</p>
            </div>
        @endif
    </div>
</div>

@if ($isSlider)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                new Swiper('.{{ $sliderId }}', {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    loop: {{ $postsList->count() > $columns ? 'true' : 'false' }},
                    pagination: {
                        el: '.{{ $sliderId }}-pagination',
                        clickable: true,
                        dynamicBullets: true
                    },
                    navigation: {
                        nextEl: '.{{ $sliderId }}-next',
                        prevEl: '.{{ $sliderId }}-prev',
                    },
                    @if($sliderAutoplay)
                    autoplay: {
                        delay: {{ $sliderAutoplaySpeed }},
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    },
                    @endif
                    breakpoints: {
                        768: {
                            slidesPerView: {{ min(2, $columns) }},
                        },
                        992: {
                            slidesPerView: {{ $columns }},
                        }
                    }
                });
            }
        });
    </script>
@endif

@if ($ajaxPagination)
    <script>
        (function() {
            const container = document.getElementById('post-grid-{{ $blockId }}');
            if (!container) return;

            container.addEventListener('click', function(e) {
                const link = e.target.closest('.pagination a');
                if (link) {
                    e.preventDefault();
                    const url = link.href;

                    // Thêm hiệu ứng loading đơn giản
                    container.style.opacity = '0.5';
                    container.style.pointerEvents = 'none';

                    fetch(url)
                        .then(r => r.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newContainer = doc.getElementById('post-grid-{{ $blockId }}');
                            if (newContainer) {
                                container.innerHTML = newContainer.innerHTML;
                                container.style.opacity = '1';
                                container.style.pointerEvents = 'auto';

                                // Cuộn lên đầu khối nếu cần
                                window.scrollTo({
                                    top: container.getBoundingClientRect().top + window.scrollY -
                                        100,
                                    behavior: 'smooth'
                                });
                            }
                        })
                        .catch(err => {
                            console.error('AJAX Pagination Error:', err);
                            window.location.href = url; // Fallback
                        });
                }
            });
        })();
    </script>
@endif

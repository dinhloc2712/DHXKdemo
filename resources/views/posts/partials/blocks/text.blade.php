<div class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }} pt-4 pb-5">
    <div class="rich-text-content position-relative">
        @php
            $body = $content['body'] ?? '';
            $showToc = $content['show_toc'] ?? false;
            $tocPosition = $content['toc_position'] ?? 'top'; // top, left, right
            $isArticleLayout = $content['is_article_layout'] ?? false;
            $relatedCategoryId = $content['related_category_id'] ?? null;
            $postTitle = $post->title ?? '';
            $postThumbnail = $post->thumbnail ?? '';
            $tocHtml = '';

            $globalTourId = null;
            $globalTour = null;

            if ($isArticleLayout && ($content['sidebar_style'] ?? 'posts') === 'booking') {
                $globalTourId = $content['sidebar_booking_tour_id'] ?? null;
                if ($globalTourId) {
                    $globalTour = \App\Models\Tour::with('itineraries')->find($globalTourId);
                    if ($globalTour) {
                        $tourHtml = '';

                        if ($globalTour->itineraries->count() > 0) {
                            $uid = uniqid('tour_');
                            $tourHtml .=
                                '<style>
                                .custom-tour-accordion-' .
                                $uid .
                                ' .accordion-button { background-color: #004a80 !important; color: #ffffff !important; font-weight: 800 !important; box-shadow: none !important; }
                                .custom-tour-accordion-' .
                                $uid .
                                ' .accordion-button:not(.collapsed) { background-color: #004a80 !important; color: #ffffff !important; }
                                .custom-tour-accordion-' .
                                $uid .
                                ' .accordion-button::after, .custom-tour-accordion-' .
                                $uid .
                                ' .accordion-button:not(.collapsed)::after { filter: brightness(0) invert(1) !important; }
                            </style>';
                            $tourHtml .=
                                '<h2 class="fw-bold fs-4 mt-5 mb-3" style="color: #0088cc; text-decoration: underline; text-underline-offset: 4px;">Lịch trình tour</h2>';
                            $tourHtml .=
                                '<div class="accordion custom-tour-accordion-' .
                                $uid .
                                ' mb-4" id="itineraryAccordion-' .
                                $uid .
                                '">';
                            foreach ($globalTour->itineraries as $index => $itinerary) {
                                $isFirst = $index === 0;
                                $collapseClass = $isFirst ? 'show' : '';
                                $btnClass = $isFirst ? '' : 'collapsed';
                                $ariaExpanded = $isFirst ? 'true' : 'false';

                                $tourHtml .=
                                    '<div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm">';
                                $tourHtml .=
                                    '<h3 class="accordion-header m-0" id="heading-' . $uid . '-' . $index . '">';
                                $tourHtml .=
                                    '<button class="accordion-button ' .
                                    $btnClass .
                                    '" type="button" aria-expanded="' .
                                    $ariaExpanded .
                                    '" onclick="let target = document.getElementById(\'collapse-' .
                                    $uid .
                                    '-' .
                                    $index .
                                    '\'); if(target.classList.contains(\'show\')){ target.classList.remove(\'show\'); this.classList.add(\'collapsed\'); this.setAttribute(\'aria-expanded\', \'false\'); }else{ target.classList.add(\'show\'); this.classList.remove(\'collapsed\'); this.setAttribute(\'aria-expanded\', \'true\'); }">';
                                $tourHtml .= htmlspecialchars($itinerary->title);
                                $tourHtml .= '</button>';
                                $tourHtml .= '</h3>';
                                $tourHtml .=
                                    '<div id="collapse-' .
                                    $uid .
                                    '-' .
                                    $index .
                                    '" class="accordion-collapse collapse ' .
                                    $collapseClass .
                                    '" aria-labelledby="heading-' .
                                    $uid .
                                    '-' .
                                    $index .
                                    '">';
                                $tourHtml .=
                                    '<div class="accordion-body border border-top-0 rounded-bottom-3" style="border-color: #004a80 !important; background-color: #fff; font-size: 0.95rem; line-height: 1.6;">';
                                $tourHtml .= $itinerary->description;
                                $tourHtml .= '</div>';
                                $tourHtml .= '</div>';
                                $tourHtml .= '</div>';
                            }
                            $tourHtml .= '</div>';
                        }

                        if (!empty($globalTour->price_includes)) {
                            $tourHtml .=
                                '<h2 class="fw-bold fs-4 mt-5 mb-3" style="color: #0088cc; text-decoration: underline; text-underline-offset: 4px;">Giá bao gồm</h2>';
                            $tourHtml .=
                                '<div class="mb-4 text-dark" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #004a80;">' .
                                $globalTour->price_includes .
                                '</div>';
                        }

                        if (!empty($globalTour->price_excludes)) {
                            $tourHtml .=
                                '<h2 class="fw-bold fs-4 mt-5 mb-3" style="color: #0088cc; text-decoration: underline; text-underline-offset: 4px;">Giá không bao gồm</h2>';
                            $tourHtml .=
                                '<div class="mb-4 text-dark" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #dc3545;">' .
                                $globalTour->price_excludes .
                                '</div>';
                        }

                        if (!empty($globalTour->child_policy)) {
                            $tourHtml .=
                                '<h2 class="fw-bold fs-4 mt-5 mb-3" style="color: #0088cc; text-decoration: underline; text-underline-offset: 4px;">Giá vé cho trẻ em</h2>';
                            $tourHtml .=
                                '<div class="mb-4 text-dark" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;">' .
                                $globalTour->child_policy .
                                '</div>';
                        }

                        $body .= $tourHtml;
                    }
                }
            }

            if ($showToc && !empty($body)) {
                // Sử dụng \App\Services\TOCGenerator
                $options = [
                    'list_type' => 'ul',
                    'toc_class' => 'toc-list list-unstyled mb-0',
                    'toc_item_class' => 'mb-2',
                    'toc_link_class' => 'text-decoration-none text-dark toc-link hover-primary small d-block',
                    'min_level' => 2,
                    'max_level' => 4,
                    'enable_toggle' => true,
                    'display_style' => 'none',
                ];

                $generator = new \App\Services\TOCGenerator($body, $options);
                $tocListHtml = $generator->generateTOC();

                if (!empty($tocListHtml)) {
                    $tocHtml .=
                        '<div class="custom-toc-container p-4 rounded-4 bg-light border ' .
                        ($tocPosition === 'top' ? 'mb-4' : '') .
                        '">';
                    $tocHtml .= $tocListHtml;
                    $tocHtml .= '</div>';

                    // Lấy nội dung body đã được gán id
                    $body = $generator->getProcessedHtml();
                }
            }

            $headerHtml = '';
            if ($isArticleLayout) {
                if ($postThumbnail) {
                    $headerHtml .=
                        '<img src="' .
                        asset($postThumbnail) .
                        '" alt="' .
                        htmlspecialchars($postTitle) .
                        '" class="w-100 mb-4" style="border-radius: 12px; object-fit: cover; max-height: 500px;">';
                }
                if ($postTitle) {
                    // Xác định màu sắc: dùng màu từ mảng $content hoặc mặc định là '#004a80'
                    $textColor = $content['text_color'] ?? '#004a80';

                    $headerHtml .=
                        '<h1 class="fw-bold mb-4 fs-4" style="color: ' .
                        $textColor .
                        ';">' .
                        htmlspecialchars($postTitle) .
                        '</h1>';
                }
            }
        @endphp

        @if ($isArticleLayout)
            @php
                $sidebarStyle = $content['sidebar_style'] ?? 'posts';
                $sidebarPosition = $content['sidebar_position'] ?? 'right';
                $mainColClass = $sidebarPosition === 'left' ? 'order-lg-2' : 'order-lg-1';
                $sideColClass = $sidebarPosition === 'left' ? 'order-lg-1' : 'order-lg-2';
            @endphp
            <div class="row gx-lg-5">
                {{-- Main content --}}
                <div class="col-lg-8 {{ $mainColClass }}">
                    {!! $headerHtml !!}

                    @if (!empty($tocHtml))
                        @if ($tocPosition === 'top')
                            {!! $tocHtml !!}
                            <div class="content-body">
                                {!! $body !!}
                            </div>
                        @else
                            <div class="row {{ $tocPosition === 'left' ? 'flex-row' : 'flex-row-reverse' }}">
                                <div class="col-md-5 mb-4 mb-md-0 d-none d-md-block">
                                    <div class="sticky-toc" style="top: 100px; position: sticky;">
                                        {!! $tocHtml !!}
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="d-block d-md-none mb-4">
                                        {!! $tocHtml !!}
                                    </div>
                                    <div class="content-body">
                                        {!! $body !!}
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="content-body">
                            {!! $body !!}
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4 mt-5 mt-lg-0 {{ $sideColClass }}">
                    <div class="sticky-sidebar" style="top: 100px; position: sticky;">

                        @if ($sidebarStyle === 'card')
                            @php
                                $sbImage = $content['sidebar_image'] ?? '';
                                $sbMenuTitle = $content['sidebar_menu_title'] ?? '';
                                $sbMenuItems = array_filter(
                                    array_map('trim', explode("\n", $content['sidebar_menu_items'] ?? '')),
                                );
                                $sbBtn1Text = $content['sidebar_btn1_text'] ?? '';
                                $sbBtn1Link = $content['sidebar_btn1_link'] ?? '#';
                                $sbBtn2Text = $content['sidebar_btn2_text'] ?? '';
                                $sbBtn2Link = $content['sidebar_btn2_link'] ?? '#';
                                $sbHeaderColor = $content['sidebar_header_color'] ?? '#004a80';
                                $sbBtn2Color = $content['sidebar_btn2_color'] ?? '#004a80';
                            @endphp

                            {{-- Card Sidebar --}}
                            <div class="sidebar-card"
                                style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                                {{-- Circular image --}}
                                @if ($sbImage)
                                    <div class="d-flex justify-content-center align-items-center py-4"
                                        style="background:#f7f8fa;">
                                        <img src="{{ asset($sbImage) }}" alt="Sidebar image"
                                            style="width: 160px; height: 160px; object-fit: cover; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 4px 16px rgba(0,0,0,0.12);">
                                    </div>
                                @endif

                                {{-- Menu list --}}
                                <div>
                                    @if ($sbMenuTitle)
                                        <div class="fw-bold px-4 py-3 text-white"
                                            style="background-color: {{ $sbHeaderColor }}; font-size: 0.95rem;">
                                            {{ $sbMenuTitle }}
                                        </div>
                                    @endif
                                    @foreach ($sbMenuItems as $item)
                                        <div class="px-4 py-3 border-bottom" style="font-size: 0.9rem; color: #2d3748;">
                                            {{ $item }}
                                        </div>
                                    @endforeach
                                </div>

                                {{-- CTA Buttons --}}
                                <div class="d-flex flex-column gap-2 p-4" style="background:#f7f8fa;">
                                    @if ($sbBtn1Text)
                                        <a href="{{ $sbBtn1Link }}" class="btn fw-bold w-100"
                                            style="border: 2px solid {{ $sbHeaderColor }}; color: {{ $sbHeaderColor }}; border-radius: 8px; padding: 10px;">
                                            {{ $sbBtn1Text }}
                                        </a>
                                    @endif
                                    @if ($sbBtn2Text)
                                        <a href="{{ $sbBtn2Link }}" class="btn fw-bold text-white w-100"
                                            style="background-color: {{ $sbBtn2Color }}; border-radius: 8px; padding: 10px;">
                                            {{ $sbBtn2Text }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @elseif ($sidebarStyle === 'booking')
                            @php
                                $tourId = $globalTourId ?? ($content['sidebar_booking_tour_id'] ?? null);
                                $tour = $globalTour ?? ($tourId ? \App\Models\Tour::find($tourId) : null);

                                $sbPrice =
                                    $tour && $tour->web_promotional_price
                                        ? number_format($tour->web_promotional_price, 0, ',', '.') . 'đ'
                                        : 'Liên hệ';
                                $sbPriceLabel = 'Giá / người';
                                $sbTitle = $tour ? 'Đặt tour ' . $tour->name : 'Đặt Tour';
                                $sbBtnText = 'ĐẶT NGAY';
                                $sbHeaderColor = '#004a80';
                                $sbLink = '#';
                            @endphp

                            {{-- Booking Sidebar --}}
                            <div class="booking-sidebar shadow-sm bg-white mb-5"
                                style="border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden;">
                                {{-- Header with Price --}}
                                <div class="px-3 py-3 d-flex align-items-center gap-3"
                                    style="background-color: {{ $sbHeaderColor }}; color: white;">
                                    <div class="booking-icon d-flex align-items-center justify-content-center"
                                        style="width: 54px; height: 54px; flex-shrink: 0; font-size: 32px">
                                        <i class="fa-solid fa-coins"></i>
                                    </div>
                                    <div>
                                        <div class="small opacity-75" style="font-size: 0.75rem;">{{ $sbPriceLabel }}
                                        </div>
                                        <div class="fw-bold fs-5 lh-1 mt-1">{{ $sbPrice }}</div>
                                    </div>
                                </div>

                                {{-- Form body --}}
                                <form action="{{ route('tour-group-bookings.store') }}" method="POST" class="p-4 d-flex flex-column gap-3">
                                    @csrf
                                    <input type="hidden" name="tour_id" value="{{ $tourId }}">
                                    
                                    <div class="fw-bold" style="color: {{ $sbHeaderColor }};">{{ $sbTitle }}
                                    </div>
                                    
                                    {{-- Thông tin khách hàng --}}
                                    <div class="d-flex flex-column gap-2">
                                        <div class="px-3 py-2 bg-light rounded-2 border">
                                            <input type="text" name="customer_name" placeholder="Họ và tên" required
                                                class="form-control form-control-sm border-0 bg-transparent p-0"
                                                style="font-size: 0.85rem; height: auto;">
                                        </div>
                                        <div class="px-3 py-2 bg-light rounded-2 border">
                                            <input type="text" name="phone" placeholder="Số điện thoại" required
                                                class="form-control form-control-sm border-0 bg-transparent p-0"
                                                style="font-size: 0.85rem; height: auto;">
                                        </div>
                                    </div>
                                    
                                    {{-- Ngày đi --}}
                                    <div class="px-3 py-2 bg-light rounded-2 border d-flex align-items-center">
                                        <div class="small fw-bold text-dark opacity-75 me-2" style="white-space: nowrap;">Ngày đi:</div>
                                        <input type="text" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'" placeholder="Chọn ngày"
                                            name="travel_date" required
                                            class="form-control form-control-sm border-0 bg-transparent p-0 shadow-none text-end"
                                            style="font-size: 0.85rem; height: auto; color: #0dcaf0;">
                                    </div>
                                    
                                    {{-- Nơi đi --}}
                                    <div class="px-3 py-2 bg-light rounded-2 border d-flex align-items-center">
                                        <div class="small fw-bold text-dark opacity-75 me-2" style="white-space: nowrap;">Nơi đi:</div>
                                        <input type="text" name="pickup_location" placeholder="Nhập nơi đi"
                                            class="form-control form-control-sm border-0 bg-transparent p-0 shadow-none text-end"
                                            style="font-size: 0.85rem; height: auto; color: #0dcaf0;">
                                    </div>
                                    
                                    {{-- Categories --}}
                                    <div class="mt-2">
                                        <div class="small fw-bold mb-3">Vé:</div>
                                        
                                        {{-- Adult --}}
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div class="small text-muted">Người lớn (18+)</div>
                                            <div class="qty-selector d-flex align-items-center gap-3">
                                                <input type="hidden" name="adult_count" value="1">
                                                <button type="button"
                                                    class="btn-qty-minus border-0 bg-transparent text-info fw-bold"
                                                    onclick="let s = this.parentElement.querySelector('.qty-val'); let v = Math.max(0, parseInt(s.innerText) - 1); s.innerText = v; this.parentElement.querySelector('input').value = v;">−</button>
                                                <span class="px-3 py-1 bg-light rounded fw-bold qty-val"
                                                    style="min-width: 40px; text-align: center;">1</span>
                                                <button type="button"
                                                    class="btn-qty-plus border-0 bg-transparent text-info fw-bold"
                                                    onclick="let s = this.parentElement.querySelector('.qty-val'); let v = parseInt(s.innerText) + 1; s.innerText = v; this.parentElement.querySelector('input').value = v;">+</button>
                                            </div>
                                        </div>
                                        <hr class="my-3 opacity-10">
                                        
                                        {{-- Teen --}}
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div class="small text-muted">trẻ từ 5 - 10 tuổi</div>
                                            <div class="qty-selector d-flex align-items-center gap-3">
                                                <input type="hidden" name="child_count" value="0">
                                                <button type="button"
                                                    class="btn-qty-minus border-0 bg-transparent text-info fw-bold"
                                                    onclick="let s = this.parentElement.querySelector('.qty-val'); let v = Math.max(0, parseInt(s.innerText) - 1); s.innerText = v; this.parentElement.querySelector('input').value = v;">−</button>
                                                <span class="px-3 py-1 bg-light rounded fw-bold qty-val"
                                                    style="min-width: 40px; text-align: center;">0</span>
                                                <button type="button"
                                                    class="btn-qty-plus border-0 bg-transparent text-info fw-bold"
                                                    onclick="let s = this.parentElement.querySelector('.qty-val'); let v = parseInt(s.innerText) + 1; s.innerText = v; this.parentElement.querySelector('input').value = v;">+</button>
                                            </div>
                                        </div>
                                        <hr class="my-3 opacity-10">
                                        
                                        {{-- Child --}}
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="small text-muted">Trẻ em dưới 5 tuổi</div>
                                            <div class="qty-selector d-flex align-items-center gap-3">
                                                <input type="hidden" name="infant_count" value="0">
                                                <button type="button"
                                                    class="btn-qty-minus border-0 bg-transparent text-info fw-bold"
                                                    onclick="let s = this.parentElement.querySelector('.qty-val'); let v = Math.max(0, parseInt(s.innerText) - 1); s.innerText = v; this.parentElement.querySelector('input').value = v;">−</button>
                                                <span class="px-3 py-1 bg-light rounded fw-bold qty-val"
                                                    style="min-width: 40px; text-align: center;">0</span>
                                                <button type="button"
                                                    class="btn-qty-plus border-0 bg-transparent text-info fw-bold"
                                                    onclick="let s = this.parentElement.querySelector('.qty-val'); let v = parseInt(s.innerText) + 1; s.innerText = v; this.parentElement.querySelector('input').value = v;">+</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- Submit button --}}
                                    <div class="mt-3 text-center">
                                        <button type="submit"
                                            class="btn text-white fw-bold px-5 py-2 rounded-2"
                                            style="background-color: {{ $sbHeaderColor }}; border: none;">
                                            {{ $sbBtnText }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @else
                            {{-- Default: Posts sidebar --}}
                            @php
                                $relatedPostsQuery = \App\Models\Post::where('status', 'published')
                                    ->where(function($q) {
                                        $q->where('hide_in_list', false)->orWhereNull('hide_in_list');
                                    });
                                if (isset($post) && $post->id) {
                                    $relatedPostsQuery->where('id', '!=', $post->id);
                                }
                                if (!empty($relatedCategoryId)) {
                                    $relatedPostsQuery->where('category_id', $relatedCategoryId);
                                }
                                $recentPosts = $relatedPostsQuery->latest()->take(5)->get();
                            @endphp

                            <h5 class="fw-bold text-uppercase mb-2"
                                style="color: {{ $content['text_color'] ?? '#004a80' }}; font-size: 1.25rem;">Bài viết
                                mới nhất</h5>
                            <div style="width: 40px; height: 4px; background-color: #d1d5db; margin-bottom: 1.5rem;">
                            </div>

                            <div class="related-posts d-flex flex-column gap-4">
                                @foreach ($recentPosts as $p)
                                    <a href="{{ route('posts.show', $p->slug ?: $p->id) }}"
                                        class="text-decoration-none group rounded-4 overflow-hidden d-block article-related-item shadow-sm"
                                        style="background-color: #fafafa; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        @if ($p->thumbnail)
                                            <img src="{{ asset($p->thumbnail) }}" alt="{{ $p->title }}"
                                                class="w-100 m-0"
                                                style="height: 220px; object-fit: cover; display: block; filter: brightness(0.98);">
                                        @endif
                                        <div class="p-4"
                                            style="border: 1px solid #f0f0f0; border-top: none; border-radius: 0 0 16px 16px;">
                                            <div class="text-secondary small mb-2 d-flex align-items-center"
                                                style="font-size: 13px;">
                                                <i class="far fa-calendar-alt me-1"></i>:
                                                {{ $p->created_at->format('d/m/Y') }}
                                            </div>
                                            <h6 class="fw-bold lh-base"
                                                style="color: {{ $content['text_color'] ?? '#004a80' }}; font-size: 16px; text-transform: uppercase;">
                                                {{ $p->title }}</h6>
                                            @if (!empty($p->summary))
                                                <p class="text-secondary mb-0 mt-3"
                                                    style="font-size: 14.5px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-transform: none;">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($p->summary), 150) }}
                                                </p>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @else
            @if (!empty($tocHtml))
                @if ($tocPosition === 'top')
                    {!! $tocHtml !!}
                    <div class="content-body">
                        {!! $body !!}
                    </div>
                @else
                    <div class="row gx-lg-5 {{ $tocPosition === 'left' ? 'flex-row' : 'flex-row-reverse' }}">
                        <div class="col-lg-3 mb-4 mb-lg-0 d-none d-lg-block">
                            <div class="sticky-toc" style="top: 100px; position: sticky;">
                                {!! $tocHtml !!}
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="d-block d-lg-none mb-4">
                                {!! $tocHtml !!}
                            </div>
                            <div class="content-body">
                                {!! $body !!}
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="content-body">
                    {!! $body !!}
                </div>
            @endif
        @endif
    </div>
</div>

<style>
    .rich-text-content h1,
    .rich-text-content h2,
    .rich-text-content h3 {
        margin-top: 2rem;
        margin-bottom: 1.25rem;
        color: #1a202c;
    }

    .rich-text-content h1:first-child,
    .rich-text-content h2:first-child {
        margin-top: 0;
    }

    .rich-text-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 1.5rem 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .rich-text-content p {
        margin-bottom: 1.25rem;
    }


    /* TOC Styles */
    .custom-toc-container {
        width: 100%;
    }

    .sticky-toc {
        max-height: calc(100vh - 120px);
        overflow-y: auto;
    }

    .sticky-toc::-webkit-scrollbar {
        width: 4px;
    }

    .sticky-toc::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 4px;
    }

    .toc-link {
        transition: color 0.2s;
        display: block;
        line-height: 1.4;
    }

    .toc-link:hover,
    .hover-primary:hover {
        color: #0d6efd !important;
    }

    .custom-toc-container ul ul {
        padding-left: 1.5rem;
        list-style: none;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .custom-toc-container ul ul li {
        margin-bottom: 0.5rem;
    }

    /* Style for marker lines using CSS pseudo-elements (Optional) */
    .custom-toc-container>ul>li {
        position: relative;
    }

    .toc-header:hover h6 {
        color: #0d6efd !important;
    }

    .toc-header.active .toc-toggle-icon {
        transform: rotate(180deg);
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Toggle TOC function defined globally to be used by onclick
        window.toggleTOC = function(header) {
            const $header = $(header);
            const $body = $header.next('.toc-body');

            if ($header.hasClass('active')) {
                // Đóng: trượt lên + mờ dần
                $header.removeClass('active');
                $body.animate({
                    height: 'hide',
                    opacity: 0
                }, 350);
            } else {
                // Mở: trượt xuống + rõ dần
                $header.addClass('active');
                $body.animate({
                    height: 'show',
                    opacity: 1
                }, 350);
            }
        };

        // Smooth scroll for TOC links
        document.querySelectorAll('.toc-link').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetEl = document.querySelector(targetId);

                if (targetEl) {
                    // Offset cho fixed header nếu có 
                    const headerOffset = 80;
                    const elementPosition = targetEl.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth"
                    });
                }
            });
        });
    });
</script>

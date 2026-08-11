@php
    $mode = $content['mode'] ?? 'tour';
    $search_url = $content['search_url'] ?? ($mode === 'tour' ? '/tours' : '/jobs');
    $tour_types = array_filter(array_map('trim', explode("\n", $content['tour_types'] ?? '')));
    $job_title = $content['job_title'] ?? 'TÌM KIẾM VIỆC LÀM TRONG NƯỚC - NGOÀI NƯỚC';
@endphp

<div class="search-bar-block py-5 {{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }}">
    @if ($mode === 'tour')
        {{-- ──────────────────────────────────────────────────────────
             STYLE 1: TOUR SEARCH BAR (White Rounded)
             ────────────────────────────────────────────────────────── --}}
        <div class="tour-search-wrapper mx-auto">
            <form action="{{ $search_url }}" method="GET" class="tour-search-inner shadow-lg">
                <div class="search-item flex-fill">
                    <div class="search-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="search-info">
                        <label>Bạn đi đâu?</label>
                        <input type="text" name="destination" placeholder="{{ $content['tour_placeholder'] ?? 'Điểm đến' }}" class="search-input">
                    </div>
                </div>

                <div class="search-divider d-none d-lg-block"></div>

                <div class="search-item flex-fill">
                    <div class="search-icon"><i class="fas fa-flag"></i></div>
                    <div class="search-info">
                        <label>Loại Tour</label>
                        <select name="type" class="search-select">
                            <option value="">Tất cả</option>
                            @foreach ($tour_types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="search-divider d-none d-lg-block"></div>

                <div class="search-item flex-fill">
                    <div class="search-icon"><i class="fas fa-clock"></i></div>
                    <div class="search-info">
                        <label>Ngày khởi hành</label>
                        <input type="text" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'" name="date" placeholder="dd/mm/yyyy" class="search-input">
                    </div>
                </div>

                <div class="search-divider d-none d-lg-block"></div>

                <div class="search-item flex-fill">
                    <div class="search-icon"><i class="fas fa-user"></i></div>
                    <div class="search-info">
                        <label>Số lượng</label>
                        <input type="number" name="guests" placeholder="0 Khách" class="search-input" min="0">
                    </div>
                </div>

                <div class="search-btn-wrap">
                    <button type="submit" class="btn-search">
                        <i class="fas fa-search me-2"></i> TÌM KIẾM
                    </button>
                </div>
            </form>
        </div>
    @else
        {{-- ──────────────────────────────────────────────────────────
             STYLE 2: JOB SEARCH BAR (With Title)
             ────────────────────────────────────────────────────────── --}}
        <div class="job-search-wrapper mx-auto">
            <h2 class="job-search-title mb-3">{{ $job_title }}</h2>
            <form action="{{ $search_url }}" method="GET" class="job-search-inner shadow">
                <div class="search-item flex-grow-1">
                    <div class="search-icon"><i class="fas fa-search text-info"></i></div>
                    <input type="text" name="q" placeholder="{{ $content['tour_placeholder'] ?? 'Nhập từ khóa, công việc' }}" class="search-input py-3">
                </div>

                <div class="search-divider vertical d-none d-lg-block"></div>

                <div class="search-item location-item">
                    <div class="search-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <select name="location" class="search-select py-3">
                        <option value="">Tất cả địa điểm</option>
                        @foreach ($tour_types as $loc)
                            <option value="{{ $loc }}">{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="search-btn-wrap ps-lg-3">
                    <button type="submit" class="btn-search-job px-5">
                        TÌM VIỆC
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

<style>
    /* Global Styles for Search Bar Block */
    .search-bar-block {
        font-family: 'Inter', 'Montserrat', sans-serif;
    }

    /* Style 1: Tour Search */
    .tour-search-wrapper {
        max-width: 1100px;
        width: 100%;
        padding: 0 15px;
    }
    .tour-search-inner {
        background: #fff;
        border-radius: 25px;
        display: flex;
        flex-direction: column;
        padding: 20px;
        border: 1px solid rgba(0, 74, 128, 0.1);
        width: 100%;
        gap: 15px;
    }
    @media (min-width: 992px) {
        .tour-search-inner {
            border-radius: 100px;
            display: grid;
            grid-template-columns: 1fr 1px 1fr 1px 1fr 1px 1fr auto;
            align-items: center;
            padding: 5px 5px 5px 30px;
            gap: 0;
        }
    }
    .tour-search-inner .search-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 5px 0;
        min-width: 0;
    }
    @media (min-width: 992px) {
        .tour-search-inner .search-item {
            padding: 5px 15px;
        }
    }
    .tour-search-inner .search-icon {
        font-size: 1.25rem;
        color: #004a80;
        flex-shrink: 0;
        width: 24px;
        text-align: center;
    }
    .tour-search-inner .search-info {
        display: flex;
        flex-direction: column;
        flex: 1;
        overflow: hidden;
        min-width: 0;
    }
    .tour-search-inner label {
        font-size: 0.75rem;
        font-weight: 800;
        color: #004a80;
        margin-bottom: 2px;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .tour-search-inner .search-input,
    .tour-search-inner .search-select {
        border: none;
        outline: none;
        font-size: 1rem;
        color: #00a8cc;
        background: transparent;
        padding: 0;
        width: 100%;
        font-weight: 500;
        line-height: 1.2;
    }
    .tour-search-inner .search-input::placeholder {
        color: #00a8cc;
        opacity: 0.7;
    }
    .search-divider {
        display: none;
    }
    @media (min-width: 992px) {
        .search-divider {
            display: block;
            width: 1px;
            height: 40px;
            background: #e2e8f0;
            flex-shrink: 0;
            align-self: center;
        }
    }
    .search-btn-wrap {
        width: 100%;
    }
    @media (min-width: 992px) {
        .search-btn-wrap {
            width: auto;
            padding-left: 10px;
        }
    }
    .btn-search {
        background: #004a80;
        color: #fff !important;
        border: none;
        padding: 14px 28px;
        border-radius: 100px;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        white-space: nowrap;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }
    @media (min-width: 992px) {
        .btn-search {
            width: auto;
            font-size: 0.95rem;
        }
    }
    .btn-search:hover {
        background: #003359;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 74, 128, 0.3);
    }

    /* Style 2: Job Search */
    .job-search-wrapper {
        max-width: 1000px;
        padding: 0 15px;
    }
    .job-search-title {
        color: #fff;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 1.25rem;
        letter-spacing: 1px;
    }
    .job-search-inner {
        background: #fff;
        border-radius: 15px;
        display: flex;
        align-items: center;
        padding: 5px 15px;
        flex-wrap: wrap;
    }
    .job-search-inner .search-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 10px;
    }
    .job-search-inner .search-input,
    .job-search-inner .search-select {
        border: none;
        outline: none;
        width: 100%;
        font-size: 1rem;
        color: #334155;
    }
    .job-search-inner .location-item {
        min-width: 250px;
    }
    .btn-search-job {
        background: #054c73;
        color: #fff;
        border: none;
        padding: 12px 0;
        border-radius: 50px;
        font-weight: 700;
        width: 100%;
        min-width: 160px;
        transition: all 0.3s ease;
    }
    .btn-search-job:hover {
        background: #043a59;
        transform: scale(1.02);
    }

    /* Mobile adjustments */
    @media (max-width: 991.98px) {
        .tour-search-inner, .job-search-inner {
            flex-direction: column;
            align-items: stretch;
            padding: 20px;
            border-radius: 20px;
        }
        .tour-search-inner .search-item, .job-search-inner .search-item {
            width: 100%;
            border-bottom: 1px solid #f1f5f9;
            padding: 15px 0;
        }
        .search-btn-wrap {
            margin-top: 20px;
            width: 100%;
        }
        .btn-search, .btn-search-job {
            width: 100%;
            padding: 15px;
        }
    }
</style>

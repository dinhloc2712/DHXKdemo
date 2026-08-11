@php
    $metaItems = !empty($content['meta_items']) && is_array($content['meta_items']) ? $content['meta_items'] : [];
    $bgColor    = $content['bg_color']    ?? '#1a3a5c';
    $titleColor = $content['title_color'] ?? '#ffffff';
    $metaColor  = $content['meta_color']  ?? '#ffffff';
@endphp

<div class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }}">
    <div class="course-info-banner d-flex flex-column flex-md-row align-items-center justify-content-between gap-4 px-4 py-3 rounded-3"
        style="background-color: {{ $bgColor }};">

        {{-- Tiêu đề khoá học --}}
        @if(!empty($content['title']))
            <div class="course-info-title fw-bold text-{{ $content['title_align'] ?? 'start' }}" style="color: {{ $titleColor }}; font-size: 1.05rem; max-width: 55%; flex-grow: 1;">
                {{ $content['title'] }}
            </div>
        @endif

        {{-- Meta items --}}
        @if(count($metaItems) > 0 || !empty($content['student_count']))
            <div class="d-flex flex-wrap gap-4 align-items-center">
                {{-- Thông tin nổi bật (Học viên hoặc Thời gian tour...) --}}
                @if(!empty($content['student_count']))
                    <div class="d-flex align-items-center gap-2" style="color: {{ $metaColor }};">
                        <div class="course-info-icon-wrap d-flex align-items-center justify-content-center rounded-circle border border-2"
                            style="width:38px;height:38px;border-color:{{ $metaColor }}!important;flex-shrink:0;">
                            <i class="{{ $content['featured_icon'] ?? 'fas fa-users' }}" style="font-size:1rem;"></i>
                        </div>
                        <div style="line-height:1.2;">
                            <div style="font-size:0.7rem;opacity:0.75;">{{ $content['featured_label'] ?? 'Học viên' }}</div>
                            <div class="fw-semibold" style="font-size:0.9rem;">{{ $content['student_count'] }}</div>
                        </div>
                    </div>
                @endif

                @foreach($metaItems as $item)
                    @if(!empty($item['label']))
                        <div class="d-flex align-items-center gap-2" style="color: {{ $metaColor }};">
                            @if(!empty($item['icon']))
                                <div class="course-info-icon-wrap d-flex align-items-center justify-content-center rounded-circle border border-2"
                                    style="width:38px;height:38px;border-color:{{ $metaColor }}!important;flex-shrink:0;">
                                    <i class="{{ $item['icon'] }}" style="font-size:1rem;"></i>
                                </div>
                            @endif
                            <div style="line-height:1.2;">
                                <div style="font-size:0.7rem;opacity:0.75;">{{ $item['label'] }}</div>
                                <div class="fw-semibold" style="font-size:0.9rem;">{{ $item['value'] ?? '' }}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

    </div>
</div>

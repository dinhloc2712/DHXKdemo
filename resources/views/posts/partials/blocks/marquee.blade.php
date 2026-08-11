<div class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }}">
    @php
        $items = $content['items'] ?? [];
        $reverse = !empty($content['reverse']) ? $content['reverse'] : false;
        $speed = !empty($content['speed']) ? (int) $content['speed'] : 30;
        $marqueeId = 'marquee-' . uniqid();
    @endphp

    @if (count($items) > 0)
        <style>
            .marquee-container-{{ $marqueeId }} {
                overflow: hidden;
                white-space: nowrap;
                position: relative;
                width: 100%;
                display: flex;
            }

            .marquee-content-{{ $marqueeId }} {
                display: flex;
                flex-shrink: 0;
                align-items: center;
                animation: marquee-{{ $marqueeId }} {{ $speed }}s linear infinite;
                {{ $reverse ? 'animation-direction: reverse;' : '' }}
            }

            @keyframes marquee-{{ $marqueeId }} {
                from {
                    transform: translateX(0);
                }

                to {
                    transform: translateX(-100%);
                }
            }

            .marquee-item {
                display: flex;
                align-items: center;
                padding: 10px 30px 10px 12px;
                margin: 0 10px;
                flex-shrink: 0;
            }

            .img-marquee-circle {
                border-radius: 50%;
                object-fit: cover;
            }

            .img-marquee-square {
                border-radius: 8px;
                object-fit: cover;
            }

            .img-marquee-natural {
                object-fit: contain;
            }
        </style>

        <div class="marquee-wrapper">
            <div class="marquee-container-{{ $marqueeId }} overflow-hidden">
                {{-- Nhân bản items 2 lần để đảm bảo lặp mượt mà (infinite loop) --}}
                @for ($i = 0; $i < 3; $i++)
                    <div class="marquee-content-{{ $marqueeId }}">
                        @foreach ($items as $item)
                            <div class="marquee-item {{ !empty($item['rounded']) ? 'rounded-pill' : 'rounded-3' }}"
                                style="{{ !empty($item['border']) ? 'border: 1px solid ' . ($item['border_color'] ?? '#dee2e6') . ';' : '' }} background-color: transparent;">

                                @if (!empty($item['image']))
                                    @php
                                        $imgHeight = !empty($content['image_height'])
                                            ? (int) $content['image_height']
                                            : 40;
                                        $imgStyle = '';
                                        if ($item['image_style'] == 'circle' || $item['image_style'] == 'square') {
                                            $imgStyle = "width: {$imgHeight}px; height: {$imgHeight}px;";
                                        } else {
                                            $imgStyle = "max-height: {$imgHeight}px; width: auto;";
                                        }
                                        $imgClass = 'img-marquee-' . ($item['image_style'] ?? 'natural');
                                    @endphp
                                    <img loading="lazy" src="{{ $item['image'] }}"
                                        class="{{ $imgClass }} {{ !empty($item['text']) ? 'me-3' : '' }}"
                                        style="{{ $imgStyle }}">
                                @endif

                                @if (!empty($item['text']))
                                    <span class="fw-bold"
                                        style="color: {{ $content['text_color'] ?? 'inherit' }}; font-size: 1.1rem;">
                                        @if (!empty($item['link']))
                                            <a href="{{ $item['link'] }}" class="text-decoration-none"
                                                style="color: inherit;">{{ $item['text'] }}</a>
                                        @else
                                            {{ $item['text'] }}
                                        @endif
                                    </span>
                                @endif

                                @if (empty($item['text']) && !empty($item['link']) && !empty($item['image']))
                                    <a href="{{ $item['link'] }}" class="stretched-link"></a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    @endif
</div>

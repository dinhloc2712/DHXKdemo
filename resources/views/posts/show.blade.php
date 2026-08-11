@extends('layouts.app')

@section('meta_title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description)
@section('meta_keywords', $post->meta_keywords)
@section('meta_image', $post->thumbnail ? asset($post->thumbnail) : null)

@section('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $post->meta_title ?: $post->title }}",
  "image": [
    "{{ $post->thumbnail ? asset($post->thumbnail) : asset('img/og-image.jpg') }}"
  ],
  "datePublished": "{{ $post->created_at ? $post->created_at->toIso8601String() : '' }}",
  "dateModified": "{{ $post->updated_at ? $post->updated_at->toIso8601String() : '' }}",
  "author": [{
      "@type": "Organization",
      "name": "{{ config('app.name', 'KBTECH') }}",
      "url": "{{ url('/') }}"
  }],
  "publisher": {
    "@type": "Organization",
    "name": "{{ config('app.name', 'KBTECH') }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('img/logo.png') }}"
    }
  },
  "description": "{{ $post->meta_description }}"
}
</script>
@endsection

@section('content')
    @php
        $blocks = $post->blocks ?? collect();
        $mainBlocks = $blocks->reject(fn($b) => in_array($b->type, ['header', 'footer']))->values();
        $courseInfoContent = $blocks->firstWhere('type', 'course_info')?->content ?? [];

        $defaultHeaderContent = [
            'logo' => '',
            'logo_text' => config('app.name', 'KBTECH'),
            'logo_link' => '/',
            'buttons' => [],
            'navsub_buttons' => [],
            'navsub_groups' => [],
            'navsub_bg_color' => '',
            'navsub_height' => '',
            'navsub_font_size' => '',
            'bg_color' => '#ffffff',
            'text_color' => '#000000',
            'font_family' => 'inherit',
            'full_width' => false,
        ];

        $defaultFooterContent = [
            'logo_url' => '',
            'about_text' => config('app.name', 'KBTECH') . ' - Landing page builder',
            'copyright' => 'Copyright © ' . now()->year . ' ' . config('app.name', 'KBTECH'),
            'columns' => [],
            'socials' => [],
            'bg_color' => '#2D3748',
            'text_color' => '#ffffff',
            'full_width' => false,
        ];

        $globalHeaderRaw = \App\Models\SiteSetting::get('global_header_content');
        $globalHeaderContent = is_string($globalHeaderRaw) ? json_decode($globalHeaderRaw, true) : null;
        if (!is_array($globalHeaderContent)) $globalHeaderContent = [];
        $globalHeaderContent = array_merge($defaultHeaderContent, $globalHeaderContent);

        $globalFooterRaw = \App\Models\SiteSetting::get('global_footer_content');
        $globalFooterContent = is_string($globalFooterRaw) ? json_decode($globalFooterRaw, true) : null;
        if (!is_array($globalFooterContent)) $globalFooterContent = [];
        $globalFooterContent = array_merge($defaultFooterContent, $globalFooterContent);
    @endphp

    {{-- Always render header (even if builder didn't add it) --}}
    <section id="block-header-global"
        class="block-section block-header sticky-top"
        style="z-index: 1020; top: 0;">
        @includeIf('posts.partials.blocks.header', ['content' => $globalHeaderContent, 'block' => (object) ['id' => null]])
    </section>

    {{-- Main blocks (builder content) --}}
    @foreach ($mainBlocks as $block)
        @php
            $content = $block->content;
        @endphp
        <section id="block-{{ $block->id }}"
            class="block-section block-{{ $block->type }} reveal"
            style="{{ $block->style }};">
            @if (!in_array($block->type, ['footer', 'hero_content']))
                @includeIf('posts.partials.blocks.shared_title', ['content' => $content])
            @endif
            @if ($block->type === 'post_grid')
                @includeIf('posts.partials.blocks.post_grid', [
                    'content' => $content,
                    'courseInfoContent' => $courseInfoContent,
                ])
            @else
                @includeIf('posts.partials.blocks.' . $block->type, ['content' => $content])
            @endif
        </section>
    @endforeach

    {{-- Always render footer (even if builder didn't add it) --}}
    <section id="block-footer-global"
        class="block-section block-footer reveal">
        @includeIf('posts.partials.blocks.footer', ['content' => $globalFooterContent, 'block' => (object) ['id' => null]])
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var offcanvasElements = document.querySelectorAll('.offcanvas');
            offcanvasElements.forEach(function(el) {
                el.addEventListener('show.bs.offcanvas', function() {
                    var section = this.closest('section.block-header');
                    if (section) {
                        section.dataset.originalZIndex = section.style.zIndex;
                        section.style.setProperty('z-index', '1060', 'important');
                    }
                });
                el.addEventListener('hidden.bs.offcanvas', function() {
                    var section = this.closest('section.block-header');
                    if (section) {
                        if (section.dataset.originalZIndex) {
                            section.style.zIndex = section.dataset.originalZIndex;
                        } else {
                            section.style.removeProperty('z-index');
                        }
                    }
                });
            });
        });
    </script>

    {{-- ══════════════ FLOATING CONTACT WIDGET ══════════════ --}}
    <div id="floatContact" class="float-contact-wrap">
        {{-- Toggle Button --}}
        <button class="float-contact-toggle" id="floatContactToggle" title="Liên hệ với chúng tôi">
            <span class="fc-icon-open"><i class="fas fa-headset"></i></span>
            <span class="fc-icon-close"><i class="fas fa-times"></i></span>
        </button>

        {{-- Menu Items --}}
        <div class="float-contact-menu" id="floatContactMenu">
            <a href="tel:+84566671111" class="fc-item fc-phone" title="Gọi điện">
                <span class="fc-label">Điện thoại</span>
                <span class="fc-btn"><i class="fas fa-phone-alt"></i></span>
            </a>
            <a href="mailto:[EMAIL_ADDRESS]" class="fc-item fc-email" title="Gửi Email">
                <span class="fc-label">Email</span>
                <span class="fc-btn"><i class="fas fa-envelope"></i></span>
            </a>
            <a href="https://zalo.me/0566671111" target="_blank" class="fc-item fc-zalo" title="Chat Zalo">
                <span class="fc-label">Zalo</span>
                <span class="fc-btn fc-zalo-btn">Zalo</span>
            </a>
            <a href="https://www.facebook.com/KBTECHduhoc/?locale=vi_VN" target="_blank" class="fc-item fc-messenger"
                title="Chat Messenger">
                <span class="fc-label">Messenger</span>
                <span class="fc-btn"><i class="fab fa-facebook-messenger"></i></span>
            </a>
        </div>
    </div>

    <style>
        /* ── Float Contact Widget ── */
        .float-contact-wrap {
            position: fixed;
            bottom: 32px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column-reverse;
            align-items: flex-end;
            gap: 10px;
        }

        /* Toggle Button */
        .float-contact-toggle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            border: none;
            color: #fff;
            font-size: 1.3rem;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(13, 71, 161, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .25s, box-shadow .25s;
            position: relative;
            z-index: 2;
        }

        .float-contact-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 24px rgba(13, 71, 161, 0.55);
        }

        .fc-icon-close {
            display: none;
        }

        .float-contact-wrap.open .fc-icon-open {
            display: none;
        }

        .float-contact-wrap.open .fc-icon-close {
            display: flex;
        }

        /* Pulse ring trên nút toggle (khi chưa mở) */
        .float-contact-toggle::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 2px solid rgba(25, 118, 210, .5);
            animation: fcPulse 2s ease-out infinite;
        }

        .float-contact-wrap.open .float-contact-toggle::before {
            animation: none;
            opacity: 0;
        }

        @keyframes fcPulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(1.55);
                opacity: 0;
            }
        }

        /* Menu */
        .float-contact-menu {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            pointer-events: none;
            opacity: 0;
            transform: translateY(12px) scale(.95);
            transform-origin: bottom center;
            transition: opacity .25s, transform .25s;
        }

        .float-contact-wrap.open .float-contact-menu {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        /* Each item */
        .fc-item {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            cursor: pointer;
        }

        .fc-item:hover .fc-label {
            opacity: 1;
            transform: translateX(0);
        }

        .fc-item:hover .fc-btn {
            transform: scale(1.12);
        }

        /* Label tooltip */
        .fc-label {
            background: #fff;
            color: #1565c0;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .12);
            white-space: nowrap;
            opacity: 0;
            transform: translateX(8px);
            transition: opacity .2s, transform .2s;
            pointer-events: none;
        }

        /* Circle button */
        .fc-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            box-shadow: 0 3px 12px rgba(13, 71, 161, .35);
            transition: transform .2s, box-shadow .2s;
            flex-shrink: 0;
        }

        .fc-phone .fc-btn {
            background: linear-gradient(135deg, #1e88e5, #0d47a1);
        }

        .fc-email .fc-btn {
            background: linear-gradient(135deg, #29b6f6, #0277bd);
        }

        .fc-zalo .fc-btn {
            background: linear-gradient(135deg, #0068ff, #004cbf);
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: .5px;
        }

        .fc-messenger .fc-btn {
            background: linear-gradient(135deg, #42a5f5, #1565c0);
        }

        .fc-btn:hover {
            box-shadow: 0 5px 18px rgba(13, 71, 161, .5);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrap = document.getElementById('floatContact');
            const toggle = document.getElementById('floatContactToggle');
            if (!wrap || !toggle) return;

            toggle.addEventListener('click', function() {
                wrap.classList.toggle('open');
            });

            // Đóng khi click ra ngoài
            document.addEventListener('click', function(e) {
                if (!wrap.contains(e.target)) {
                    wrap.classList.remove('open');
                }
            });
        });
    </script>
@endsection

@extends('layouts.admin')

@section('title', 'Cấu hình Header chung')

@section('content')
    @php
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
            'show_login_dropdown' => false,
            'login_dropdown_text' => 'Đăng nhập',
            'login_dropdown_options' => [
                ['label' => 'Nhân viên KBTECH', 'link' => '/login'],
                ['label' => 'Lao động Vinajod', 'link' => '/login-vinajod'],
                ['label' => 'Học viên', 'link' => '/login-student'],
            ],
            'login_dropdown_bg_color' => '#4e73df',
            'login_dropdown_text_color' => '#ffffff',
            'login_dropdown_border_radius' => 20,
        ];
        $initial = array_merge($defaultHeaderContent, is_array($content ?? null) ? $content : []);
    @endphp

    <div class="container-fluid" x-data='globalHeaderEditor(@json($initial))' x-init="init()">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0 fw-bold">Header chung</h4>
                <div class="text-muted small">Áp dụng cho tất cả bài viết.</div>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('admin.site-layout.header.destroy') }}"
                    onsubmit="return confirm('Khôi phục Header về mặc định?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        Khôi phục mặc định
                    </button>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        {{-- Reuse builder header block editor --}}
                        @include('admin.posts.partials.edit.blocks.header')
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Lưu cấu hình</h6>
                        <form method="POST" action="{{ route('admin.site-layout.header.update') }}">
                            @csrf
                            <input type="hidden" name="content_json" :value="JSON.stringify(block.content)">
                            <button type="submit" class="btn btn-primary w-100" :disabled="saving">
                                <span x-show="!saving">Lưu Header chung</span>
                                <span x-show="saving">Đang lưu...</span>
                            </button>
                        </form>

                        <hr class="my-3">
                        <details>
                            <summary class="small text-muted">Xem JSON</summary>
                            <textarea class="form-control form-control-sm mt-2" rows="10" readonly
                                x-text="JSON.stringify(block.content, null, 2)"></textarea>
                        </details>
                    </div>
                </div>
            </div>
        </div>

        <x-admin.media-picker-modal id="mediaPickerModal" />
    </div>
@endsection

@section('scripts')
    <script>
        function globalHeaderEditor(initialContent) {
            return {
                index: 'global',
                saving: false,
                activePickerTarget: null,
                block: {
                    type: 'header',
                    content: initialContent || {}
                },

                openMediaPicker(index, field, append = false) {
                    this.activePickerTarget = {
                        index,
                        field,
                        append
                    };
                    window.dispatchEvent(new CustomEvent('open-media-picker', {
                        detail: {
                            eventName: 'on-global-header-media-selected'
                        }
                    }));
                },

                init() {
                    window.addEventListener('on-global-header-media-selected', (e) => {
                        if (!this.activePickerTarget) return;
                        const {
                            field,
                            append
                        } = this.activePickerTarget;
                        this.activePickerTarget = null;

                        const setDeepValue = (obj, path, value) => {
                            let parts = path.split('.');
                            let current = obj;
                            for (let i = 0; i < parts.length - 1; i++) {
                                if (current[parts[i]] === undefined) current[parts[i]] = {};
                                current = current[parts[i]];
                            }
                            const last = parts[parts.length - 1];
                            if (append) {
                                current[last] = current[last] ? (current[last] + '\n' + value) : value;
                            } else {
                                current[last] = value;
                            }
                        };

                        setDeepValue(this.block.content, field, e.detail.url);
                    });
                }
            }
        }

        document.addEventListener('alpine:init', () => {
            // no-op: ensures Alpine is ready
        });
    </script>
@endsection


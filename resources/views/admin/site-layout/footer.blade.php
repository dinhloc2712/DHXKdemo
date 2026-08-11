@extends('layouts.admin')

@section('title', 'Cấu hình Footer chung')

@section('content')
    @php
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
        $initial = array_merge($defaultFooterContent, is_array($content ?? null) ? $content : []);
    @endphp

    <div class="container-fluid" x-data='globalFooterEditor(@json($initial))' x-init="init()">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0 fw-bold">Footer chung</h4>
                <div class="text-muted small">Áp dụng cho tất cả bài viết.</div>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('admin.site-layout.footer.destroy') }}"
                    onsubmit="return confirm('Khôi phục Footer về mặc định?')">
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
                        {{-- Reuse builder footer block editor --}}
                        @include('admin.posts.partials.edit.blocks.footer')
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Lưu cấu hình</h6>
                        <form method="POST" action="{{ route('admin.site-layout.footer.update') }}">
                            @csrf
                            <input type="hidden" name="content_json" :value="JSON.stringify(block.content)">
                            <button type="submit" class="btn btn-primary w-100" :disabled="saving">
                                <span x-show="!saving">Lưu Footer chung</span>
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
        function globalFooterEditor(initialContent) {
            return {
                index: 'global',
                saving: false,
                activePickerTarget: null,
                block: {
                    type: 'footer',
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
                            eventName: 'on-global-footer-media-selected'
                        }
                    }));
                },

                init() {
                    window.addEventListener('on-global-footer-media-selected', (e) => {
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
    </script>
@endsection


@extends('layouts.admin')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Tạo mới Landing Page / Bài viết</h1>
            <p class="text-muted small mb-0">Sau khi tạo, bạn sẽ có thể thiết kế nội dung chi tiết bằng công cụ builder.</p>
        </div>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-tech-outline">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <form action="{{ route('admin.posts.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="tech-card mb-4">
                    <div class="tech-header">
                        <i class="fas fa-file-invoice me-2"></i>
                        Thông tin chung
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tiêu đề bài viết <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control form-control-lg @error('title') is-invalid @enderror"
                                placeholder="Nhập tiêu đề..." value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback fw-bold text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Slug (Đường dẫn) <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
                                placeholder="ví dụ: giới-thiệu-KBTECH" value="{{ old('slug') }}" required>
                            @error('slug')
                                <div class="invalid-feedback fw-bold text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tóm tắt ngắn (SEO)</label>
                            <textarea name="summary" class="form-control @error('summary') is-invalid @enderror" rows="4" placeholder="Nhập tóm tắt thu hút người xem...">{{ old('summary') }}</textarea>
                            @error('summary')
                                <div class="invalid-feedback fw-bold text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="tech-card">
                    <div class="tech-header">
                        <i class="fas fa-file-invoice me-2"></i>
                        Cấu hình bài viết
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Chuyên mục</label>
                            <select name="category_id" id="post-category-select" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">-- Không có --</option>
                                @php
                                    $selectedId = old('category_id');
                                    $traverse = function ($categories, $parentId = null, $prefix = '') use (&$traverse, $selectedId) {
                                        $html = '';
                                        $filtered = $categories->where('parent_id', $parentId);
                                        foreach ($filtered as $category) {
                                            $selected = (string) $selectedId === (string) $category->id ? 'selected' : '';
                                            $html .= '<option value="' . $category->id . '" data-slug="' . $category->slug . '" ' . $selected . '>' . $prefix . $category->name . '</option>';
                                            $html .= $traverse($categories, $category->id, $prefix . '— ', $selectedId);
                                        }
                                        return $html;
                                    };
                                    echo $traverse($categories);
                                @endphp
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback fw-bold text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Trạng thái ban đầu</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Công khai</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback fw-bold text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="hide-in-list" name="hide_in_list" value="1" {{ old('hide_in_list') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold small text-uppercase text-muted" for="hide-in-list">Ẩn khỏi danh sách bài viết</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm rounded-pill">
                            <i class="fas fa-magic me-1"></i> Tiếp tục thiết kế
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        function generateSlug(str) {
            return str.toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^0-9a-z-\s])/g, '-')
                .replace(/(\s+)/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        let isManuallyEdited = {{ old('slug') ? 'true' : 'false' }};

        function updateSlug() {
            if (isManuallyEdited) return;
            const titleVal = document.getElementById('title').value;
            const titleSlug = generateSlug(titleVal);
            
            const categorySelect = document.getElementById('post-category-select');
            let categorySlug = '';
            if (categorySelect && categorySelect.value) {
                const selectedOpt = categorySelect.options[categorySelect.selectedIndex];
                if (selectedOpt && selectedOpt.getAttribute('data-slug')) {
                    categorySlug = selectedOpt.getAttribute('data-slug');
                }
            }
            
            let finalSlug = titleSlug;
            if (categorySlug && titleSlug) {
                finalSlug = categorySlug + '/' + titleSlug;
            }
            document.getElementById('slug').value = finalSlug;
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('post-category-select')) {
                const ts = new TomSelect('#post-category-select', {
                    create: false,
                    sortField: {
                        field: "$order",
                        direction: "asc"
                    }
                });
                ts.on('change', function() {
                    updateSlug();
                });
            }

            const slugInput = document.getElementById('slug');
            if (slugInput) {
                slugInput.addEventListener('input', function() {
                    isManuallyEdited = true;
                });
            }
        });

        document.getElementById('title').addEventListener('input', updateSlug);
    </script>
@endsection

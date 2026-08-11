{{-- Post Settings & SEO Modal --}}
<div class="modal fade" id="settingsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-cog me-2 text-primary"></i>Cài đặt bài viết & SEO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="post-settings-form" action="{{ route('admin.posts.update', $post->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        {{-- General Info --}}
                        <div class="col-12">
                            <div class="bg-white p-3 rounded-4 shadow-sm border">
                                <h6 class="fw-bold mb-3 text-primary small text-uppercase">Thông tin cơ bản</h6>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Tiêu đề bài
                                            viết</label>
                                        <input type="text" name="title" id="post-settings-title" class="form-control border-0 bg-light @error('title') is-invalid @enderror"
                                            value="{{ old('title', $post->title) }}" required>
                                        @error('title')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label class="form-label small fw-bold text-muted text-uppercase mb-0">Đường dẫn tự chọn (Slug)</label>
                                            <a href="javascript:void(0)" id="btn-sync-slug" class="text-primary small fw-semibold" style="text-decoration: none; font-size: 0.75rem;">
                                                <i class="fas fa-sync-alt me-1"></i>Tự động tạo lại
                                            </a>
                                        </div>
                                        <input type="text" name="slug" id="post-settings-slug" class="form-control border-0 bg-light @error('slug') is-invalid @enderror"
                                            value="{{ old('slug', $post->slug) }}" required>
                                        @error('slug')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Chuyên
                                            mục</label>
                                        <select name="category_id" id="post-category-select" class="form-select border-0 bg-light @error('category_id') is-invalid @enderror">
                                            <option value="">-- Chọn chuyên mục --</option>
                                            @php
                                                $selectedId = $post->category_id;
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
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Mô tả ngắn
                                            (Summary)</label>
                                        <textarea name="summary" class="form-control border-0 bg-light @error('summary') is-invalid @enderror" rows="2">{{ old('summary', $post->summary) }}</textarea>
                                        @error('summary')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Ảnh đại diện
                                            (Thumbnail)</label>
                                        <div
                                            class="input-group input-group-sm shadow-sm rounded-3 overflow-hidden border @error('thumbnail') border-danger @enderror">
                                            <button type="button" class="btn btn-white border-end text-primary"
                                                @click="openMediaPicker('post', 'thumbnail')">
                                                <i class="fas fa-image"></i> Chọn ảnh
                                            </button>
                                            <input type="text" name="thumbnail" id="post_thumbnail_input"
                                                class="form-control border-0 bg-white @error('thumbnail') is-invalid @enderror" value="{{ old('thumbnail', $post->thumbnail) }}"
                                                placeholder="URL ảnh...">
                                        </div>
                                        @error('thumbnail')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Trạng
                                            thái</label>
                                        <select name="status" class="form-select border-0 bg-light">
                                            <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Bản
                                                nháp</option>
                                            <option value="published"
                                                {{ $post->status == 'published' ? 'selected' : '' }}>Công khai</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input" id="post-settings-hide-in-list" name="hide_in_list" value="1" {{ $post->hide_in_list ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-bold text-muted text-uppercase" for="post-settings-hide-in-list">Ẩn khỏi danh sách bài viết</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SEO Info --}}
                        <div class="col-12">
                            <div class="bg-white p-3 rounded-4 shadow-sm border">
                                <h6 class="fw-bold mb-3 text-success small text-uppercase">Cấu hình SEO</h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-muted text-uppercase">SEO Meta
                                            Title</label>
                                        <input type="text" name="meta_title" class="form-control border-0 bg-light @error('meta_title') is-invalid @enderror"
                                            value="{{ old('meta_title', $post->meta_title) }}"
                                            placeholder="Mặc định dùng Tiêu đề bài viết">
                                        @error('meta_title')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-muted text-uppercase">SEO Meta
                                            Keywords</label>
                                        <input type="text" name="meta_keywords"
                                            class="form-control border-0 bg-light @error('meta_keywords') is-invalid @enderror" value="{{ old('meta_keywords', $post->meta_keywords) }}"
                                            placeholder="Từ khóa chính">
                                        @error('meta_keywords')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-muted text-uppercase">SEO Meta
                                            Description</label>
                                        <textarea name="meta_description" class="form-control border-0 bg-light @error('meta_description') is-invalid @enderror" rows="3">{{ old('meta_description', $post->meta_description) }}</textarea>
                                        @error('meta_description')
                                            <div class="invalid-feedback fw-bold text-danger mt-1 small" style="display: block;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 pb-4">
                <button type="button" class="btn btn-white rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="post-settings-form"
                    class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fas fa-save me-1"></i> Lưu thay đổi
                </button>
            </div>
        </div>
    </div>
</div>

@if ($errors->has('title') || $errors->has('slug') || $errors->has('category_id') || $errors->has('summary') || $errors->has('thumbnail') || $errors->has('meta_title') || $errors->has('meta_keywords') || $errors->has('meta_description'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var settingsModal = new bootstrap.Modal(document.getElementById('settingsModal'));
        settingsModal.show();
    });
</script>
@endif

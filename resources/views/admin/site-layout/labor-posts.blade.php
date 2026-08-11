@extends('layouts.admin')

@section('title', 'Bài viết lao động và học viên')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-users-cog me-2 text-primary"></i>Bài viết lao động và học viên</h4>
                <div class="text-muted small">Cài đặt danh mục bài viết hiển thị trên trang chương trình du học & xuất khẩu.</div>
            </div>
            @if(Route::has('labor.program'))
                <a href="{{ route('labor.program') }}" target="_blank" class="btn btn-outline-primary rounded-pill px-3 small fw-bold">
                    <i class="fas fa-external-link-alt me-1"></i>Xem trang chương trình
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3 border-light">
                        <h5 class="card-title fw-bold mb-0 text-dark small text-uppercase">Cấu hình danh mục</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('admin.site-layout.labor-posts.update') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="study_abroad_category_id" class="form-label fw-bold text-secondary small text-uppercase">Chuyên mục bài viết khối Du học</label>
                                <select name="study_abroad_category_id" id="study_abroad_category_id" class="form-select select2-basic">
                                    <option value="">-- Chọn chuyên mục --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $studyAbroadCategoryId == $category->id ? 'selected' : '' }}>
                                            {{ str_repeat('— ', $category->depth ?? 0) }}{{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">Các bài viết thuộc chuyên mục này (hoặc chuyên mục con của nó) sẽ hiển thị ở khối Du học.</div>
                            </div>

                            <div class="mb-4">
                                <label for="export_category_id" class="form-label fw-bold text-secondary small text-uppercase">Chuyên mục bài viết khối Xuất khẩu lao động</label>
                                <select name="export_category_id" id="export_category_id" class="form-select select2-basic">
                                    <option value="">-- Chọn chuyên mục --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $exportCategoryId == $category->id ? 'selected' : '' }}>
                                            {{ str_repeat('— ', $category->depth ?? 0) }}{{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">Các bài viết thuộc chuyên mục này (hoặc chuyên mục con của nó) sẽ hiển thị ở khối Xuất khẩu.</div>
                            </div>

                            <div class="mb-4">
                                <label for="marquee_text" class="form-label fw-bold text-secondary small text-uppercase">Dòng chữ chạy đầu trang Chương trình</label>
                                <textarea name="marquee_text" id="marquee_text" rows="3" class="form-control" placeholder="Nhập nội dung dòng chữ thông báo chạy ở đầu trang...">{{ $marqueeText }}</textarea>
                                <div class="form-text text-muted">Nội dung của thông báo chạy từ phải sang trái ở trên cùng trang chương trình. Để trống nếu muốn ẩn hoàn toàn dòng chữ chạy này.</div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="fas fa-save me-1"></i> Lưu cấu hình
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10 border-0 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-info-circle me-1"></i> Hướng dẫn cấu hình</h6>
                        <p class="small text-secondary mb-2" style="line-height: 1.6;">
                            Trang <strong>Chương trình du học & xuất khẩu</strong> sẽ hiển thị danh sách bài viết theo chuyên mục cấu hình tại đây.
                        </p>
                        <p class="small text-secondary mb-2" style="line-height: 1.6;">
                            Hệ thống sẽ lấy tất cả bài viết có trạng thái <span class="badge text-bg-success">published</span> thuộc chuyên mục đã chọn và các chuyên mục con trực thuộc.
                        </p>
                        <p class="small text-secondary mb-0" style="line-height: 1.6;">
                            Giao diện hiển thị được thiết kế chuyên nghiệp, hỗ trợ cuộn mượt mà trên di động, hiển thị đầy đủ tiêu đề, tóm tắt và hình ảnh đại diện của bài viết tương tự khối Grid bài viết trong landing page builder.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<template x-if="block.type === 'search_bar'">
    <div class="mt-2">
        @include('admin.posts.partials.edit.blocks.shared_styles')

        <div class="row g-3 px-3 pb-3">
            {{-- Chọn Chế độ --}}
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Kiểu hiển thị (Mode)</label>
                <select x-model="block.content.mode" class="form-select border-0 bg-light shadow-none">
                    <option value="tour">Tìm kiếm Tour (Ngang - Trắng)</option>
                    <option value="job">Tìm kiếm Việc làm (Ngang - Có Title)</option>
                </select>
            </div>

            {{-- Search URL --}}
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">URL Tìm kiếm (Form Action)</label>
                <input type="text" x-model="block.content.search_url"
                    class="form-control border-0 bg-light shadow-none"
                    placeholder="Ví dụ: /tours hoặc /blogs/viec-lam">
            </div>

            {{-- Title cho Job Mode --}}
            <div class="col-12" x-show="block.content.mode === 'job'">
                <label class="form-label small fw-bold text-muted mb-1">Tiêu đề (Chỉ dành cho kiểu Việc làm)</label>
                <input type="text" x-model="block.content.job_title"
                    class="form-control border-0 bg-light shadow-none"
                    placeholder="Ví dụ: TÌM KIẾM VIỆC LÀM TRONG NƯỚC - NGOÀI NƯỚC">
            </div>

            {{-- Cấu hình Placeholder/Labels --}}
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Placeholder Điểm đến / Từ khóa</label>
                <input type="text" x-model="block.content.tour_placeholder"
                    class="form-control border-0 bg-light shadow-none"
                    placeholder="Ví dụ: Điểm đến hoặc Nhập từ khóa...">
            </div>

            {{-- Danh sách Loại Tour / Địa điểm (Textarea) --}}
            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Lựa chọn Dropdown (Mỗi dòng một mục)</label>
                <textarea x-model="block.content.tour_types"
                    class="form-control border-0 bg-light shadow-none" rows="3"
                    placeholder="Nhập các lựa chọn, cách nhau bằng dấu xuống dòng"></textarea>
            </div>
        </div>

        <div class="alert alert-info border-0 bg-info bg-opacity-10 mx-3 small">
            <i class="fas fa-info-circle me-1"></i>
            <strong>Gợi ý:</strong> Kiểu <strong>Tour</strong> thường dùng trên nền ảnh hoặc nền có màu. Kiểu <strong>Việc làm</strong> có tiêu đề đi kèm.
        </div>
    </div>
</template>

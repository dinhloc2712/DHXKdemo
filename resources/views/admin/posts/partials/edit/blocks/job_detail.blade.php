<template x-if="block.type === 'job_detail'">
    <div class="mt-2" x-init="if (!block.content.header_bg_color) block.content.header_bg_color = '#054c73';
    if (!block.content.apply_label) block.content.apply_label = 'Ứng tuyển';">
        <div class="row g-3">
            {{-- Shared Block Styling --}}
            @include('admin.posts.partials.edit.blocks.shared_styles')

            {{-- Selection Section --}}
            <div class="col-12" x-data="{ jobSearch: '' }">
                <div class="bg-white p-3 rounded-4 border shadow-sm">
                    <h6 class="mb-3 fw-bold text-primary text-uppercase small"><i class="fas fa-search me-2"></i>Chọn Tin
                        Tuyển dụng từ Hệ thống</h6>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="small text-muted fw-bold mb-1">Tìm kiếm & Chọn tin tuyển dụng</label>
                            <input type="text" x-model="jobSearch"
                                class="form-control form-control-sm border-0 bg-light shadow-sm mb-2"
                                placeholder="Gõ để lọc tên tin tuyển dụng...">
                            <select x-model="block.content.job_posting_id"
                                class="form-select form-select-sm border-0 bg-light shadow-sm">
                                <option value="">-- Chọn tin tuyển dụng --</option>
                                <template
                                    x-for="job in jobPostings.filter(j => j.name.toLowerCase().includes(jobSearch.toLowerCase()))"
                                    :key="job.id">
                                    <option :value="job.id" x-text="job.name"
                                        :selected="block.content.job_posting_id == job.id"></option>
                                </template>
                            </select>
                            <div class="form-text small text-muted mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Các thông tin Chi tiết, Yêu cầu, Quyền lợi... sẽ được tự động lấy từ tin tuyển dụng đã
                                chọn.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 1. Customization Section --}}
            <div class="col-12">
                <div class="bg-white p-3 rounded-4 border shadow-sm">
                    <h6 class="mb-3 fw-bold text-success text-uppercase small"><i class="fas fa-palette me-2"></i>Tùy
                        chỉnh giao diện</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="small text-muted fw-bold mb-1">Màu nền Header</label>
                            <div class="d-flex gap-2">
                                <input type="color" x-model="block.content.header_bg_color"
                                    class="form-control-color border-0 p-0 shadow-sm rounded bg-transparent"
                                    style="width: 32px; height: 32px;">
                                <input type="text" x-model="block.content.header_bg_color"
                                    class="form-control form-control-sm border-0 bg-light shadow-sm"
                                    placeholder="#054c73">
                            </div>
                        </div>

                        <div class="col-md-8">
                            <label class="small text-muted fw-bold mb-1">Ảnh minh họa tùy chỉnh (Nếu muốn thay đổi so
                                với mặc định)</label>
                            <div class="input-group input-group-sm rounded-3 overflow-hidden shadow-sm">
                                <button type="button" class="btn btn-light border-end text-primary p-1 px-2"
                                    @click="openMediaPicker(index, 'image')" title="Chọn ảnh">
                                    <i class="fas fa-image"></i>
                                </button>
                                <input type="text" x-model="block.content.image"
                                    class="form-control border-0 bg-white small"
                                    placeholder="Bỏ trống để dùng ảnh mặc định của tin tuyển dụng...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. Apply Button --}}
            <div class="col-12">
                <div class="bg-white p-3 rounded-4 border shadow-sm">
                    <h6 class="mb-3 fw-bold text-info text-uppercase small"><i class="fas fa-mouse-pointer me-2"></i>Nút
                        Ứng tuyển</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted fw-bold mb-1">Nhãn nút</label>
                            <input type="text" x-model="block.content.apply_label"
                                class="form-control form-control-sm border-0 bg-light shadow-sm"
                                placeholder="Ứng tuyển ngay">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

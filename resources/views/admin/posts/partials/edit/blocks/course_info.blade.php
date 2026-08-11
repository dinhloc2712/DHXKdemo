<template x-if="block.type === 'course_info'">
    <div class="mt-2">
        @include('admin.posts.partials.edit.blocks.shared_styles')

        {{-- Lựa chọn loại thông tin --}}
        <div class="bg-light p-3 rounded-4 border mb-2">
            <label class="form-label small fw-bold text-muted text-uppercase mb-2" style="font-size: 0.65rem;">Loại thông tin</label>
            <div class="d-flex bg-white border border-light rounded-pill p-1 shadow-sm mb-2" style="max-width: 300px;">
                <button type="button" class="btn btn-sm flex-fill border-0 rounded-pill py-1"
                    style="transition: all 0.2s; font-size: 0.85rem; font-weight: 600;"
                    :class="(!block.content.info_type || block.content.info_type === 'course') ? 'bg-primary text-white shadow-sm' : 'text-muted'"
                    @click="block.content.info_type = 'course'; block.content.tour_id = '';">
                    Khóa học
                </button>
                <button type="button" class="btn btn-sm flex-fill border-0 rounded-pill py-1"
                    style="transition: all 0.2s; font-size: 0.85rem; font-weight: 600;"
                    :class="block.content.info_type === 'tour' ? 'bg-primary text-white shadow-sm' : 'text-muted'"
                    @click="block.content.info_type = 'tour'">
                    Tour du lịch
                </button>
            </div>

            {{-- Chọn Tour du lịch --}}
            <template x-if="block.content.info_type === 'tour'">
                <div class="mt-3 pt-3 border-top">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2"
                        style="font-size: 0.65rem;">Chọn Tour du lịch (Đang nhận khách)</label>
                    <select class="form-select border-0 bg-white" x-model="block.content.tour_id"
                        @change="
                            const selectedTour = tours.find(t => t.id == block.content.tour_id);
                            if (selectedTour) {
                                block.content.title = selectedTour.name;
                                block.content.student_count = selectedTour.duration;
                                block.content.featured_label = 'Thời gian tour';
                                block.content.featured_icon = 'fas fa-calendar-alt';
                            }
                        ">
                        <option value="">-- Chọn Tour thích hợp --</option>
                        <template x-for="t in tours" :key="t.id">
                            <option :value="t.id" x-text="t.name + (t.duration ? ' (' + t.duration + ')' : '')"
                                :selected="block.content.tour_id == t.id"></option>
                        </template>
                    </select>
                </div>
            </template>
        </div>

        {{-- Tiêu đề khoá học --}}
        <div class="bg-light p-3 rounded-4 border mb-2">
            <div class="row g-2">
                <div class="col-lg-6">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2"
                        style="font-size: 0.65rem;">Tiêu đề chính (Khoá học/Tour)</label>
                    <input type="text" x-model="block.content.title" class="form-control border-0 bg-white"
                        placeholder="VD: KHOÁ HỌC TIẾNG NHẬT N5 hoặc TOUR HÀN QUỐC">
                </div>
                <div class="col-lg-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2"
                        style="font-size: 0.65rem;">Căn lề tiêu đề</label>
                    <div class="d-flex bg-white border border-light rounded-pill p-1 shadow-sm">
                        <button type="button" class="btn btn-sm flex-fill border-0 rounded-pill py-1"
                            style="transition: all 0.2s;"
                            :class="(!block.content.title_align || block.content.title_align === 'start') ? 'bg-primary text-white shadow-sm' : 'text-muted'"
                            @click="block.content.title_align = 'start'">
                            <i class="fas fa-align-left"></i>
                        </button>
                        <button type="button" class="btn btn-sm flex-fill border-0 rounded-pill py-1 mx-1"
                            style="transition: all 0.2s;"
                            :class="block.content.title_align === 'center' ? 'bg-primary text-white shadow-sm' : 'text-muted'"
                            @click="block.content.title_align = 'center'">
                            <i class="fas fa-align-center"></i>
                        </button>
                        <button type="button" class="btn btn-sm flex-fill border-0 rounded-pill py-1"
                            style="transition: all 0.2s;"
                            :class="block.content.title_align === 'end' ? 'bg-primary text-white shadow-sm' : 'text-muted'"
                            @click="block.content.title_align = 'end'">
                            <i class="fas fa-align-right"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2"
                        style="font-size: 0.65rem;">Thông tin nổi bật</label>
                    <input type="text" x-model="block.content.student_count" class="form-control border-0 bg-white"
                        placeholder="VD: 15 học viên hoặc 3 ngày 2 đêm">
                </div>
            </div>
            <div class="row g-2 mt-3 pt-3 border-top">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2"
                        style="font-size: 0.65rem;">Nhãn thông tin nổi bật</label>
                    <input type="text" x-model="block.content.featured_label" class="form-control border-0 bg-white"
                        placeholder="VD: Học viên hoặc Thời gian tour (Mặc định: Học viên)">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2"
                        style="font-size: 0.65rem;">Icon thông tin nổi bật</label>
                    <input type="text" x-model="block.content.featured_icon" class="form-control border-0 bg-white font-monospace"
                        placeholder="VD: fas fa-clock hoặc fas fa-users (Mặc định: fas fa-users)">
                </div>
            </div>
        </div>

        {{-- Màu sắc --}}
        <div class="bg-light p-3 rounded-4 border mb-2">
            <label class="form-label small fw-bold text-muted text-uppercase mb-2" style="font-size: 0.65rem;">Màu
                sắc</label>
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Màu nền</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" x-model="block.content.bg_color"
                            class="form-control form-control-color border-0 p-0 rounded-3"
                            style="width:36px;height:36px;">
                        <input type="text" x-model="block.content.bg_color"
                            class="form-control form-control-sm border-0 bg-white font-monospace" placeholder="#1a3a5c">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Màu tiêu đề</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" x-model="block.content.title_color"
                            class="form-control form-control-color border-0 p-0 rounded-3"
                            style="width:36px;height:36px;">
                        <input type="text" x-model="block.content.title_color"
                            class="form-control form-control-sm border-0 bg-white font-monospace" placeholder="#ffffff">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Màu meta info</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" x-model="block.content.meta_color"
                            class="form-control form-control-color border-0 p-0 rounded-3"
                            style="width:36px;height:36px;">
                        <input type="text" x-model="block.content.meta_color"
                            class="form-control form-control-sm border-0 bg-white font-monospace" placeholder="#ffffff">
                    </div>
                </div>
            </div>
        </div>

        {{-- Danh sách Meta Items --}}
        <div class="bg-light p-3 rounded-4 border">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label small fw-bold text-muted text-uppercase mb-0" style="font-size: 0.65rem;">Thông
                    tin meta (Icon + Text)</label>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold"
                    style="font-size: 0.7rem;"
                    @click="if(!block.content.meta_items) block.content.meta_items = []; block.content.meta_items.push({icon: '', label: '', value: ''})">
                    <i class="fas fa-plus"></i> Thêm meta
                </button>
            </div>

            <div class="d-flex flex-column gap-2">
                <template x-for="(item, i) in (block.content.meta_items || [])" :key="i">
                    <div class="bg-white p-2 rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted fw-bold" x-text="'Meta ' + (i + 1)"></span>
                            <button type="button" class="btn btn-sm text-danger p-0"
                                @click="block.content.meta_items.splice(i, 1)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text" x-model="item.icon"
                                    class="form-control form-control-sm border bg-light font-monospace"
                                    placeholder="VD: fas fa-clock">
                                <div class="form-text" style="font-size:0.65rem;">Class icon FontAwesome</div>
                            </div>
                            <div class="col-md-4">
                                <input type="text" x-model="item.label"
                                    class="form-control form-control-sm border bg-light"
                                    placeholder="Nhãn (VD: Thời gian học)">
                            </div>
                            <div class="col-md-4">
                                <input type="text" x-model="item.value"
                                    class="form-control form-control-sm border bg-light"
                                    placeholder="Giá trị (VD: 4 tháng)">
                            </div>
                        </div>
                        {{-- Preview mini --}}
                        <div class="mt-2 d-flex align-items-center gap-2 bg-light rounded-2 px-2 py-1"
                            style="font-size:0.78rem;">
                            <i :class="item.icon" class="text-primary"></i>
                            <span class="text-muted" x-text="item.label + ': ' + item.value"></span>
                        </div>
                    </div>
                </template>
            </div>

            <template x-if="(!block.content.meta_items || block.content.meta_items.length === 0)">
                <div class="text-center text-muted small py-3">
                    <i class="fas fa-info-circle me-1"></i> Chưa có thông tin meta. Nhấn "Thêm meta" để bắt đầu.
                </div>
            </template>
        </div>

    </div>
</template>

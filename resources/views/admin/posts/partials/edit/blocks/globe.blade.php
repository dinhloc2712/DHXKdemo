<template x-if="block.type === 'globe'">
    <div class="mt-2">
        {{-- Shared Styles --}}
        @include('admin.posts.partials.edit.blocks.shared_styles')

        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label small fw-bold text-muted text-uppercase">Ảnh ở giữa quả cầu</label>
                <div class="input-group input-group-sm shadow-sm rounded-3 overflow-hidden border-0">
                    <button type="button" class="btn btn-light border-end text-primary"
                        @click="openMediaPicker(index, 'center_image')">
                        <i class="fas fa-image"></i> Chọn ảnh
                    </button>
                    <input type="text" x-model="block.content.center_image" class="form-control border-0 bg-light"
                        placeholder="URL Ảnh hoặc Logo...">
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-muted text-uppercase">Kích thước địa cầu (px)</label>
                <input type="number" x-model="block.content.size"
                    class="form-control form-control-sm bg-light border-0" placeholder="300">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Tốc độ xoay (giây/vòng)</label>
                <input type="number" x-model="block.content.rotation_speed"
                    class="form-control form-control-sm bg-light border-0" placeholder="15">
                <small class="text-muted" style="font-size: 0.65rem;">Số càng nhỏ xoay càng nhanh</small>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted text-uppercase">Máy bay</label>
                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox" x-model="block.content.show_airplane"
                        id="show-airplane-{{ $blockId ?? 'x' }}">
                    <label class="form-check-label small" for="show-airplane-{{ $blockId ?? 'x' }}">Hiển thị</label>
                </div>
            </div>
        </div>

        {{-- Orbit Items Repeater --}}
        <div class="mt-4 pt-3 border-top">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase mb-0">Các đối tượng bay quanh
                    (Satellites)</label>
                <button type="button" @click="block.content.orbit_items.push({icon: '', label: '', url: '#'})"
                    class="btn btn-sm btn-outline-primary rounded-pill fw-bold" style="font-size: 0.7rem;">
                    <i class="fas fa-plus me-1"></i> Thêm nút
                </button>
            </div>

            <div class="d-flex flex-column gap-2">
                <template x-for="(item, oIndex) in block.content.orbit_items" :key="oIndex">
                    <div class="p-3 border rounded-3 bg-light bg-opacity-50">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-5">
                                <label class="small text-muted mb-1">Ảnh / Icon</label>
                                <div class="input-group input-group-sm">
                                    <button type="button" class="btn btn-secondary border-end"
                                        @click="openMediaPicker(index === 'modal' ? 'modal' : index, 'orbit_items.' + oIndex + '.icon')">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <input type="text" x-model="item.icon" class="form-control"
                                        placeholder="URL ảnh...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted mb-1">Chữ (Xuống dòng được)</label>
                                <textarea x-model="item.label" class="form-control form-control-sm border-0 bg-white" rows="2"
                                    placeholder="Tên (Enter để xuống dòng)..."></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted mb-1">Link</label>
                                <input type="text" x-model="item.url" class="form-control form-control-sm"
                                    placeholder="#">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" @click="block.content.orbit_items.splice(oIndex, 1)"
                                    class="btn btn-link text-danger p-0 border-0 mb-1">
                                    <i class="fas fa-times-circle fs-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="alert alert-info mt-3 small mb-0 border-0 bg-info bg-opacity-10 text-info">
            <i class="fas fa-info-circle me-1"></i> Block này sẽ tạo ra một quả cầu Trái Đất 3D xoay tròn với logo/ảnh
            của bạn nổi bật ở chính giữa.
        </div>
    </div>
</template>

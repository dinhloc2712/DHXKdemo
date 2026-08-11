<template x-if="block.type === 'marquee'">
    <div class="mt-2">
        <div class="row g-3">
            {{-- Shared Block Styling --}}
            @include('admin.posts.partials.edit.blocks.shared_styles')

            {{-- Cấu hình Băng chuyền --}}
            <div class="col-12">
                <div class="bg-white p-3 rounded-4 border">
                    <h6 class="mb-3 fw-bold text-dark small text-uppercase">Cấu hình Băng chuyền (Marquee)</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="small text-muted fw-bold mb-1">Chiều chạy</label>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" x-model="block.content.reverse" :id="'marquee-rev-' + index">
                                <label class="form-check-label small text-muted" :for="'marquee-rev-' + index">Chạy từ Phải qua Trái</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-muted fw-bold mb-1">Tràn màn hình (Full width)</label>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" x-model="block.content.full_width" :id="'marquee-full-' + index">
                                <label class="form-check-label small text-muted" :for="'marquee-full-' + index">Bật tràn màn hình</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted fw-bold mb-1">Tốc độ chạy (Giây)</label>
                            <input type="number" x-model="block.content.speed" class="form-control form-control-sm border-0 bg-light shadow-sm" placeholder="VD: 20">
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted fw-bold mb-1">Kích cỡ ảnh (px)</label>
                            <input type="number" x-model="block.content.image_height" class="form-control form-control-sm border-0 bg-light shadow-sm" placeholder="VD: 30">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Danh sách Items --}}
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-0">Danh sách biểu tượng / Chữ</label>
                    <button type="button"
                        @click="if(!block.content.items) { block.content.items = []; }; block.content.items.push({text: 'Tên quốc gia', image: '', link: '', border: true, border_color: '#004a80', rounded: true, image_style: 'circle'})"
                        class="btn btn-sm btn-outline-primary rounded-pill fw-bold" style="font-size: 0.7rem;">
                        <i class="fas fa-plus me-1"></i> Thêm ô
                    </button>
                </div>

                <div class="d-flex flex-column gap-3">
                    <template x-if="block.content.items">
                        <template x-for="(item, i) in block.content.items">
                            <div class="bg-light p-3 rounded-4 border position-relative">
                                {{-- Nút thao tác --}}
                                <div class="position-absolute top-0 end-0 p-2 d-flex gap-1" style="z-index: 10;">
                                    <button type="button" @click="block.content.items.splice(i + 1, 0, JSON.parse(JSON.stringify(item)))"
                                        class="btn btn-sm text-primary p-1 bg-white shadow-sm rounded-circle border d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                        <i class="fas fa-copy" style="font-size: 0.75rem;"></i>
                                    </button>
                                    <button type="button" @click="block.content.items.splice(i, 1)"
                                        class="btn btn-sm text-danger p-1 bg-white shadow-sm rounded-circle border d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                        <i class="fas fa-times" style="font-size: 0.75rem;"></i>
                                    </button>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold mb-1">Chữ hiển thị</label>
                                        <input type="text" x-model="item.text" class="form-control form-control-sm border-0 bg-white" placeholder="VD: Việt Nam">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="small text-muted fw-bold mb-1">Ảnh / Icon</label>
                                        <div class="input-group input-group-sm rounded-3 overflow-hidden shadow-sm">
                                            <button type="button" class="btn btn-white border-end text-primary" @click="openMediaPicker(index, 'items.' + i + '.image')">
                                                <i class="fas fa-image"></i>
                                            </button>
                                            <input type="text" x-model="item.image" class="form-control border-0 bg-white" placeholder="URL ảnh...">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted fw-bold mb-1">Kiểu ảnh</label>
                                        <select x-model="item.image_style" class="form-select form-select-sm border-0 bg-white shadow-sm">
                                            <option value="square">Hình vuông</option>
                                            <option value="circle">Hình tròn</option>
                                            <option value="natural">Giữ nguyên</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold mb-1">Link liên kết</label>
                                        <input type="text" x-model="item.link" class="form-control form-control-sm border-0 bg-white shadow-sm" placeholder="https://...">
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <label class="small text-muted fw-bold mb-1">Màu viền</label>
                                        <div class="d-flex gap-2">
                                            <input type="color" x-model="item.border_color" class="form-control-color border-0 p-0 shadow-sm rounded bg-transparent" style="width: 32px; height: 32px;">
                                            <input type="text" x-model="item.border_color" class="form-control form-control-sm border-0 bg-white shadow-sm" placeholder="#004a80" style="font-size: 0.75rem;">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="small text-muted fw-bold mb-1">Bật viền</label>
                                        <div class="form-check form-switch mt-1">
                                            <input class="form-check-input" type="checkbox" x-model="item.border" :id="'item-bor-' + i">
                                            <label class="form-check-label small text-muted" :for="'item-bor-' + i">Hiển thị viền</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="small text-muted fw-bold mb-1">Bo tròn ô</label>
                                        <div class="form-check form-switch mt-1">
                                            <input class="form-check-input" type="checkbox" x-model="item.rounded" :id="'item-round-' + i">
                                            <label class="form-check-label small text-muted" :for="'item-round-' + i">Bo tròn (Pill)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

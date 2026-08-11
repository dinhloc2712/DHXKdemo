<template x-if="block.type === 'text'">
    <div class="mt-2">
        @include('admin.posts.partials.edit.blocks.shared_styles')
        <input type="text" x-model="block.content.heading" class="form-control fw-bold border-0 bg-light mb-2"
            placeholder="Tiêu đề (Không bắt buộc)">

        <div class="row align-items-center mb-2 ms-1">
            <div class="col-auto">
                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox" x-model="block.content.show_toc"
                        :id="'text-toc-' + index">
                    <label class="form-check-label small text-muted fw-bold" :for="'text-toc-' + index">Hiển thị Mục lục
                        (TOC)</label>
                </div>
            </div>
            <div class="col-auto" x-show="block.content.show_toc" style="display: none;">
                <select x-model="block.content.toc_position" class="form-select form-select-sm border-0 bg-light">
                    <option value="top">Vị trí: Bên trên nội dung</option>
                    <option value="left">Vị trí: Cột bên Trái</option>
                    <option value="right">Vị trí: Cột bên Phải</option>
                </select>
            </div>
        </div>

        <div class="row align-items-center mb-2 ms-1">
            <div class="col-auto">
                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox" x-model="block.content.is_article_layout"
                        :id="'text-article-' + index">
                    <label class="form-check-label small text-muted fw-bold" :for="'text-article-' + index">Giao diện
                        bài viết chi tiết (Auto Hình ảnh, Tiêu đề H1 & Sidebar)</label>
                </div>
            </div>
            <div class="col-auto" x-show="block.content.is_article_layout" style="display: none;">
                <select x-model="block.content.sidebar_style" class="form-select form-select-sm border-0 bg-light me-2">
                    <option value="posts">Danh mục bài viết (mặc định)</option>
                    <option value="card">Thẻ sidebar (Ảnh tròn + Danh sách + Nút CTA)</option>
                    <option value="booking">Thanh Đặt Tour (Giá + Form chọn ngày/số lượng)</option>
                </select>
            </div>
            <div class="col-auto" x-show="block.content.is_article_layout" style="display: none;">
                <select x-model="block.content.sidebar_position"
                    class="form-select form-select-sm border-0 bg-light me-2">
                    <option value="right">Sidebar bên Phải</option>
                    <option value="left">Sidebar bên Trái</option>
                </select>
            </div>
            <div class="col-auto"
                x-show="block.content.is_article_layout && (!block.content.sidebar_style || block.content.sidebar_style === 'posts')"
                style="display: none;">
                <select x-model="block.content.related_category_id"
                    class="form-select form-select-sm border-0 bg-light">
                    <option value="">-- Danh mục bài viết liên quan (Tất cả) --</option>
                    @foreach (\App\Models\PostCategory::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Sidebar Card Config --}}
        <div x-show="block.content.is_article_layout && block.content.sidebar_style === 'card'"
            class="bg-light p-3 rounded-4 border mb-2" style="display: none;">
            <label class="form-label small fw-bold text-muted text-uppercase mb-2" style="font-size: 0.65rem;">Cấu hình
                Sidebar dạng Thẻ</label>
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Ảnh tròn</label>
                    <div class="d-flex align-items-center gap-3">
                        {{-- Preview + Click to pick --}}
                        <div style="width: 80px; height: 80px; flex-shrink: 0; cursor: pointer; border: 2px dashed #dee2e6; border-radius: 50%; overflow: hidden; background: #f8f9fa;"
                            class="d-flex align-items-center justify-content-center"
                            @click="openMediaPicker(index, 'sidebar_image')" title="Nhấn để chọn ảnh">
                            <template x-if="block.content.sidebar_image">
                                <img :src="block.content.sidebar_image"
                                    style="width:100%;height:100%;object-fit:cover;">
                            </template>
                            <template x-if="!block.content.sidebar_image">
                                <div class="text-muted text-center" style="font-size:0.7rem;">
                                    <i class="fas fa-camera fa-lg d-block mb-1"></i>Chọn ảnh
                                </div>
                            </template>
                        </div>
                        <div class="flex-grow-1">
                            <input type="text" x-model="block.content.sidebar_image"
                                class="form-control form-control-sm border-0 bg-white font-monospace"
                                placeholder="hoặc dán URL...">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill mt-1 px-3 py-0"
                                style="font-size:0.7rem;" x-show="block.content.sidebar_image"
                                @click="block.content.sidebar_image = ''">
                                <i class="fas fa-times me-1"></i> Xóa
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Tiêu đề mục đầu tiên (in
                        đậm nền xanh)</label>
                    <input type="text" x-model="block.content.sidebar_menu_title"
                        class="form-control form-control-sm border-0 bg-white" placeholder="VD: Tổng quan">
                </div>
                <div class="col-md-12">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Các mục menu (mỗi dòng 1
                        mục)</label>
                    <textarea x-model="block.content.sidebar_menu_items" class="form-control border-0 bg-white" rows="4"
                        placeholder="Chi phí&#10;Visa&#10;Học bổng&#10;Bảo hiểm và phúc lợi"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Nút 1 - Text</label>
                    <input type="text" x-model="block.content.sidebar_btn1_text"
                        class="form-control form-control-sm border-0 bg-white" placeholder="Tìm hiểu thêm">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Nút 1 - Link</label>
                    <input type="text" x-model="block.content.sidebar_btn1_link"
                        class="form-control form-control-sm border-0 bg-white" placeholder="/bai-viet/...">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Nút 2 - Text</label>
                    <input type="text" x-model="block.content.sidebar_btn2_text"
                        class="form-control form-control-sm border-0 bg-white" placeholder="Đăng ký tư vấn">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Nút 2 - Link</label>
                    <input type="text" x-model="block.content.sidebar_btn2_link"
                        class="form-control form-control-sm border-0 bg-white" placeholder="/tu-van">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Màu nền tiêu đề mục
                        (hex)</label>
                    <div class="d-flex gap-2">
                        <input type="color" x-model="block.content.sidebar_header_color"
                            class="form-control form-control-color border-0 p-0 rounded-3"
                            style="width:36px;height:36px;" value="#004a80">
                        <input type="text" x-model="block.content.sidebar_header_color"
                            class="form-control form-control-sm border-0 bg-white font-monospace"
                            placeholder="#004a80">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Màu nền nút 2
                        (hex)</label>
                    <div class="d-flex gap-2">
                        <input type="color" x-model="block.content.sidebar_btn2_color"
                            class="form-control form-control-color border-0 p-0 rounded-3"
                            style="width:36px;height:36px;" value="#004a80">
                        <input type="text" x-model="block.content.sidebar_btn2_color"
                            class="form-control form-control-sm border-0 bg-white font-monospace"
                            placeholder="#004a80">
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Sidebar Booking Config --}}
        <div x-show="block.content.is_article_layout && block.content.sidebar_style === 'booking'"
                class="bg-light p-3 rounded-4 border mb-2" style="display: none;">
                <label class="form-label small fw-bold text-muted text-uppercase mb-2" style="font-size: 0.65rem;">Cấu
                    hình Sidebar Đặt Tour</label>

                @php
                    $tours = \App\Models\Tour::where('status', 'open')->get(['id', 'name', 'web_promotional_price']);
                @endphp

                <div class="row g-2 mb-3">
                    <div class="col-12">
                        <label class="form-label small text-muted mb-1" style="font-size: 0.7rem;">Chọn Tour</label>
                        <select x-model="block.content.sidebar_booking_tour_id"
                            class="form-select form-select-sm border-0 bg-white">
                            <option value="">-- Chọn một tour --</option>
                            @foreach ($tours as $tour)
                                <option value="{{ $tour->id }}">
                                    {{ $tour->name }}
                                    ({{ number_format($tour->web_promotional_price, 0, ',', '.') }}đ)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <textarea :id="'editor-' + index" x-model="block.content.body" class="form-control border-0 bg-light" rows="4"
                placeholder="Nhập nội dung văn bản..."></textarea>
        </div>
</template>

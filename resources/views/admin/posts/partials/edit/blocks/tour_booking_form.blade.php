<template x-if="block.type === 'tour_booking_form'">
    <div class="mt-2">
        @include('admin.posts.partials.edit.blocks.shared_styles')

        <div class="row align-items-center mb-3">
            <div class="col-md-6 mb-2">
                <label class="form-label small fw-bold text-muted mb-1">Hình ảnh thiết kế bên trái</label>
                <div class="rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden position-relative"
                    style="cursor: pointer; border: 2px dashed #dee2e6; height: 150px; width: 100%;"
                    @click="openMediaPicker(index, 'image')" title="Nhấn để chọn ảnh">

                    <template x-if="block.content.image">
                        <img :src="block.content.image" class="w-100 h-100" style="object-fit: contain;">
                    </template>

                    <template x-if="!block.content.image">
                        <div class="text-center text-muted">
                            <i class="fas fa-image fa-2x mb-1"></i>
                            <div class="small">Nhấn để chọn ảnh</div>
                        </div>
                    </template>

                    <button type="button"
                        class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle p-0"
                        style="width: 24px; height: 24px; line-height: 24px; z-index: 10;" x-show="block.content.image"
                        @click.stop="block.content.image = ''" title="Xóa ảnh này">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="col-md-6 mb-2">
                <label class="form-label small fw-bold text-muted mb-1">Màu nền khung Form</label>
                <div class="d-flex align-items-center gap-2">
                    <input type="color" x-model="block.content.bg_color"
                        class="form-control form-control-color border-0 bg-light p-1" style="width: 50px;">
                    <input type="text" x-model="block.content.bg_color" class="form-control border-0 bg-light w-50"
                        placeholder="#ffffff">
                </div>
            </div>

            <div class="col-md-6 mb-2">
                <label class="form-label small fw-bold text-muted mb-1">Chữ trên nút Gửi</label>
                <input type="text" x-model="block.content.submit_label" class="form-control border-0 bg-light"
                    placeholder="Ví dụ: GỬI THÔNG TIN ĐẶT VÉ">
            </div>

        </div>

        <div class="alert alert-info border-0 bg-info bg-opacity-10 mt-3">
            Giao diện này sẽ hiển thị biểu mẫu bao gồm các trường: Họ tên, Email, Số điện thoại, Nơi đi, Nơi đến, Ngày
            đi, Số người đi, Người giới thiệu, Ghi chú.
            Tuyệt vời để nhúng vào trang Đặt Vé máy bay!
        </div>
    </div>
</template>

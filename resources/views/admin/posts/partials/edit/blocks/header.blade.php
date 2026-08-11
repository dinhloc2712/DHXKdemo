<template x-if="block.type === 'header'">
    <div class="mt-2" x-data="{ showButtons: true, showNavSub: true }">
        <div class="row g-3">
            {{-- Shared Block Styling --}}
            @include('admin.posts.partials.edit.blocks.shared_styles')

            {{-- Tham số Logo --}}
            <div class="col-12 pb-3 mb-1 border-bottom">
                <label class="form-label small fw-bold text-muted text-uppercase mb-2">Logo hiển thị</label>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Ảnh Logo</label>
                        <div class="input-group input-group-sm rounded-3 shadow-sm border bg-white">
                            <button type="button" class="btn btn-light border-end fw-bold text-primary" @click="openMediaPicker(index, 'logo')" title="Chọn từ thư viện">
                                <i class="fas fa-image"></i>
                            </button>
                            <input type="text" x-model="block.content.logo" class="form-control border-0" placeholder="Đường dẫn ảnh Logo...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Chữ Logo (Nếu không có ảnh)</label>
                        <input type="text" x-model="block.content.logo_text" class="form-control form-control-sm border bg-white" placeholder="VD: MyBrand">
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Đường dẫn khi ấn vào Logo</label>
                        <input type="text" x-model="block.content.logo_link" class="form-control form-control-sm border bg-white" placeholder="https://... (Mặc định: / trang chủ)">
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="col-12 pb-3 mb-1 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-0">Nút điều hướng (Navigation)</label>
                        <button type="button" @click="showButtons = !showButtons" class="btn btn-link btn-sm p-0 text-muted" :title="showButtons ? 'Thu gọn' : 'Mở rộng'">
                            <i class="fas" :class="showButtons ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                    </div>
                    <button
                        @click="block.content.buttons.push({label: 'Nút mới', link: '#', icon: '', bg_color: '#4e73df', text_color: '#ffffff', border_radius: 20, image_url: '', visible: true}); showButtons = true"
                        class="btn btn-sm btn-outline-primary rounded-pill fw-bold" style="font-size: 0.7rem;">
                        <i class="fas fa-plus me-1"></i> Thêm nút
                    </button>
                </div>

                <div x-show="showButtons" x-transition>
                    <div class="d-flex flex-column gap-3">
                    <template x-for="(btn, i) in block.content.buttons">
                        <div class="bg-light p-3 rounded-4 border position-relative" :class="{'opacity-50': btn.visible === false}">
                            <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                                <button @click="btn.visible = ! (btn.visible !== false)"
                                    class="btn btn-sm p-1" :class="btn.visible !== false ? 'text-success' : 'text-muted'" :title="btn.visible !== false ? 'Đang hiện' : 'Đang ẩn'">
                                    <i class="fas" :class="btn.visible !== false ? 'fa-eye' : 'fa-eye-slash'"></i>
                                </button>
                                <button @click="block.content.buttons.splice(i + 1, 0, JSON.parse(JSON.stringify(btn)))"
                                    class="btn btn-sm text-primary p-1" title="Nhân bản">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <button @click="block.content.buttons.splice(i, 1)" class="btn btn-sm text-danger p-1"
                                    title="Xóa">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1">Nhãn nút</label>
                                    <input type="text" x-model="btn.label"
                                        class="form-control form-control-sm border-0 bg-white"
                                        placeholder="Ví dụ: Trang chủ">
                                </div>
                                <div class="col-md-5">
                                    <label class="small text-muted mb-1">Đường dẫn (Link)</label>
                                    <input type="text" x-model="btn.link"
                                        class="form-control form-control-sm border-0 bg-white"
                                        placeholder="https://...">
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Icon (FA class)</label>
                                    <input type="text" x-model="btn.icon"
                                        class="form-control form-control-sm border-0 bg-white"
                                        placeholder="fas fa-home">
                                </div>

                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Màu nền nút</label>
                                    <div class="d-flex gap-2">
                                        <input type="color" x-model="btn.bg_color"
                                            class="form-control-color border-0 p-0 bg-transparent"
                                            style="width: 30px; height: 30px;">
                                        <input type="text" x-model="btn.bg_color"
                                            class="form-control form-control-sm border-0 bg-white small"
                                            style="font-size: 0.7rem;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Màu chữ nút</label>
                                    <div class="d-flex gap-2">
                                        <input type="color" x-model="btn.text_color"
                                            class="form-control-color border-0 p-0 bg-transparent"
                                            style="width: 30px; height: 30px;">
                                        <input type="text" x-model="btn.text_color"
                                            class="form-control form-control-sm border-0 bg-white small"
                                            style="font-size: 0.7rem;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Bo góc (px)</label>
                                    <input type="number" x-model="btn.border_radius"
                                        class="form-control form-control-sm border-0 bg-white">
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Ảnh trong nút</label>
                                    <div class="input-group input-group-sm rounded-3 overflow-hidden shadow-sm">
                                        <button type="button" class="btn btn-white border-end text-primary p-1"
                                            @click="openMediaPicker(index, 'buttons.' + i + '.image_url')">
                                            <i class="fas fa-image"></i>
                                        </button>
                                        <input type="text" x-model="btn.image_url"
                                            class="form-control border-0 bg-white small" placeholder="URL ảnh..."
                                            style="font-size: 0.7rem;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Login Dropdown --}}
            <div class="col-12 pb-3 mb-1 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-0">Dropdown Đăng nhập (góc phải nav)</label>
                </div>

                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="small text-muted mb-1">Hiển thị dropdown đăng nhập</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" x-model="block.content.show_login_dropdown">
                            <label class="form-check-label small">Bật/Tắt</label>
                        </div>
                    </div>
                    <div class="col-md-3" x-show="block.content.show_login_dropdown">
                        <label class="small text-muted mb-1">Nhãn dropdown</label>
                        <input type="text" x-model="block.content.login_dropdown_text" class="form-control form-control-sm border bg-white" placeholder="Đăng nhập">
                    </div>
                    <div class="col-md-3" x-show="block.content.show_login_dropdown">
                        <label class="small text-muted mb-1">Bo góc (px)</label>
                        <input type="number" x-model="block.content.login_dropdown_border_radius" class="form-control form-control-sm border bg-white">
                    </div>
                    <div class="col-md-3" x-show="block.content.show_login_dropdown">
                        <label class="small text-muted mb-1">Màu nền</label>
                        <div class="d-flex gap-2">
                            <input type="color" x-model="block.content.login_dropdown_bg_color" class="form-control-color border-0 p-0 bg-transparent" style="width: 30px; height: 30px;">
                            <input type="text" x-model="block.content.login_dropdown_bg_color" class="form-control form-control-sm border-0 bg-white small" style="font-size: 0.7rem;">
                        </div>
                    </div>
                    <div class="col-md-3" x-show="block.content.show_login_dropdown">
                        <label class="small text-muted mb-1">Màu chữ</label>
                        <div class="d-flex gap-2">
                            <input type="color" x-model="block.content.login_dropdown_text_color" class="form-control-color border-0 p-0 bg-transparent" style="width: 30px; height: 30px;">
                            <input type="text" x-model="block.content.login_dropdown_text_color" class="form-control form-control-sm border-0 bg-white small" style="font-size: 0.7rem;">
                        </div>
                    </div>
                </div>

                {{-- Dropdown Options --}}
                <div class="mt-3" x-show="block.content.show_login_dropdown">
                    <label class="small text-muted fw-bold mb-2">Các option trong dropdown (cố định)</label>
                    <div class="d-flex flex-column gap-2">
                        <div class="bg-light p-2 rounded-3 border">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="small text-muted mb-1">Nhãn</label>
                                    <input type="text" x-model="block.content.login_dropdown_options[0].label" class="form-control form-control-sm border-0 bg-white" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted mb-1">Đường dẫn</label>
                                    <input type="text" x-model="block.content.login_dropdown_options[0].link" class="form-control form-control-sm border-0 bg-white" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="bg-light p-2 rounded-3 border">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="small text-muted mb-1">Nhãn</label>
                                    <input type="text" x-model="block.content.login_dropdown_options[1].label" class="form-control form-control-sm border-0 bg-white" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted mb-1">Đường dẫn</label>
                                    <input type="text" x-model="block.content.login_dropdown_options[1].link" class="form-control form-control-sm border-0 bg-white" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="bg-light p-2 rounded-3 border">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="small text-muted mb-1">Nhãn</label>
                                    <input type="text" x-model="block.content.login_dropdown_options[2].label" class="form-control form-control-sm border-0 bg-white" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted mb-1">Đường dẫn</label>
                                    <input type="text" x-model="block.content.login_dropdown_options[2].link" class="form-control form-control-sm border-0 bg-white" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- NavSub Buttons (Default + per Navigation Button) --}}
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center gap-2">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-0">NavSub (mặc định) & NavSub theo từng Nút điều hướng</label>
                    <button type="button" @click="showNavSub = !showNavSub" class="btn btn-link btn-sm p-0 text-muted"
                        :title="showNavSub ? 'Thu gọn' : 'Mở rộng'">
                        <i class="fas" :class="showNavSub ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>
                </div>
                <button
                    @click="block.content.navsub_buttons.push({label: 'Nút mới', link: '#', icon: '', bg_color: '#4e73df', text_color: '#ffffff', border_radius: 20, image_url: '', visible: true}); showNavSub = true"
                    class="btn btn-sm btn-outline-primary rounded-pill fw-bold" style="font-size: 0.7rem;">
                    <i class="fas fa-plus me-1"></i> Thêm nút Default
                </button>
            </div>

            <div x-show="showNavSub" x-transition>
                {{-- Default NavSub Settings --}}
                <div class="row g-2 mb-3 mt-2 p-3 bg-light rounded-4 border">
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Màu nền NavSub (Default)</label>
                        <div class="d-flex gap-2">
                            <input type="color" x-model="block.content.navsub_bg_color"
                                class="form-control-color border-0 p-0 bg-transparent" style="width: 30px; height: 30px;">
                            <input type="text" x-model="block.content.navsub_bg_color"
                                class="form-control form-control-sm border bg-white" placeholder="VD: transparent hoặc #ffffff">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Chiều cao NavSub (Default, px)</label>
                        <input type="number" x-model="block.content.navsub_height"
                            class="form-control form-control-sm border bg-white" placeholder="Mặc định: tự động">
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Cỡ chữ NavSub (Default, px)</label>
                        <input type="number" x-model="block.content.navsub_font_size"
                            class="form-control form-control-sm border bg-white" placeholder="Mặc định: 13.6 (0.85rem)">
                    </div>
                </div>

                {{-- Default NavSub Buttons --}}
                <div class="d-flex flex-column gap-3 mb-4">
                    <template x-for="(btn, i) in block.content.navsub_buttons">
                        <div class="bg-light p-3 rounded-4 border position-relative"
                            :class="{'opacity-50': btn.visible === false}">
                            <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                                <button @click="btn.visible = ! (btn.visible !== false)"
                                    class="btn btn-sm p-1"
                                    :class="btn.visible !== false ? 'text-success' : 'text-muted'"
                                    :title="btn.visible !== false ? 'Đang hiện' : 'Đang ẩn'">
                                    <i class="fas" :class="btn.visible !== false ? 'fa-eye' : 'fa-eye-slash'"></i>
                                </button>
                                <button @click="block.content.navsub_buttons.splice(i + 1, 0, JSON.parse(JSON.stringify(btn)))"
                                    class="btn btn-sm text-primary p-1" title="Nhân bản">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <button @click="block.content.navsub_buttons.splice(i, 1)" class="btn btn-sm text-danger p-1"
                                    title="Xóa">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1">Nhãn nút</label>
                                    <input type="text" x-model="btn.label" class="form-control form-control-sm border-0 bg-white"
                                        placeholder="Ví dụ: Trang chủ">
                                </div>
                                <div class="col-md-5">
                                    <label class="small text-muted mb-1">Đường dẫn (Link)</label>
                                    <input type="text" x-model="btn.link" class="form-control form-control-sm border-0 bg-white"
                                        placeholder="https://...">
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Icon (FA class)</label>
                                    <input type="text" x-model="btn.icon" class="form-control form-control-sm border-0 bg-white"
                                        placeholder="fas fa-home">
                                </div>

                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Màu nền nút</label>
                                    <div class="d-flex gap-2">
                                        <input type="color" x-model="btn.bg_color" class="form-control-color border-0 p-0 bg-transparent"
                                            style="width: 30px; height: 30px;">
                                        <input type="text" x-model="btn.bg_color" class="form-control form-control-sm border-0 bg-white small"
                                            style="font-size: 0.7rem;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Màu chữ nút</label>
                                    <div class="d-flex gap-2">
                                        <input type="color" x-model="btn.text_color" class="form-control-color border-0 p-0 bg-transparent"
                                            style="width: 30px; height: 30px;">
                                        <input type="text" x-model="btn.text_color" class="form-control form-control-sm border-0 bg-white small"
                                            style="font-size: 0.7rem;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Bo góc (px)</label>
                                    <input type="number" x-model="btn.border_radius" class="form-control form-control-sm border-0 bg-white">
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Ảnh trong nút</label>
                                    <div class="input-group input-group-sm rounded-3 overflow-hidden shadow-sm">
                                        <button type="button" class="btn btn-white border-end text-primary p-1"
                                            @click="openMediaPicker(index, 'navsub_buttons.' + i + '.image_url')">
                                            <i class="fas fa-image"></i>
                                        </button>
                                        <input type="text" x-model="btn.image_url" class="form-control border-0 bg-white small"
                                            placeholder="URL ảnh..." style="font-size: 0.7rem;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Per Navigation Button NavSub Groups --}}
                <div class="bg-white border rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold small text-uppercase text-muted">NavSub theo từng Nút điều hướng</div>
                        <button type="button"
                            class="btn btn-sm btn-outline-secondary rounded-pill fw-bold"
                            style="font-size: 0.7rem;"
                            @click="block.content.navsub_groups = block.content.navsub_groups || []; (block.content.buttons || []).forEach((b, idx) => { if (!block.content.navsub_groups[idx]) block.content.navsub_groups[idx] = { bg_color: '', height: '', font_size: '', buttons: [] }; });">
                            Đồng bộ theo số nút
                        </button>
                    </div>

                    <template x-for="(navBtn, navIdx) in (block.content.buttons || [])" :key="navIdx">
                        <div class="border rounded-4 p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-bold">
                                    <span class="text-muted">Nút:</span>
                                    <span x-text="navBtn.label || ('Nút #' + (navIdx + 1))"></span>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill"
                                        style="font-size:0.7rem;"
                                        @click="block.content.navsub_groups = block.content.navsub_groups || []; block.content.navsub_groups[navIdx] = block.content.navsub_groups[navIdx] || { bg_color: '', height: '', font_size: '', buttons: [] }; block.content.navsub_groups[navIdx].buttons = JSON.parse(JSON.stringify(block.content.navsub_buttons || []));">
                                        Copy từ Default
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                        style="font-size:0.7rem;"
                                        @click="block.content.navsub_groups = block.content.navsub_groups || []; block.content.navsub_groups[navIdx] = { bg_color: '', height: '', font_size: '', buttons: [] };"
                                        title="Xóa cấu hình nhóm (sẽ fallback về Default)">
                                        Reset nhóm
                                    </button>
                                </div>
                            </div>

                            <div class="row g-2 mt-2">
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1">Màu nền (override)</label>
                                    <input type="text"
                                        class="form-control form-control-sm border bg-white"
                                        placeholder="Để trống = dùng Default"
                                        x-model="(block.content.navsub_groups[navIdx] ||= {bg_color:'', height:'', font_size:'', buttons:[]}).bg_color">
                                </div>
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1">Chiều cao px (override)</label>
                                    <input type="number"
                                        class="form-control form-control-sm border bg-white"
                                        placeholder="Trống = Default"
                                        x-model="(block.content.navsub_groups[navIdx] ||= {bg_color:'', height:'', font_size:'', buttons:[]}).height">
                                </div>
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1">Cỡ chữ px (override)</label>
                                    <input type="number"
                                        class="form-control form-control-sm border bg-white"
                                        placeholder="Trống = Default"
                                        x-model="(block.content.navsub_groups[navIdx] ||= {bg_color:'', height:'', font_size:'', buttons:[]}).font_size">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="small text-muted fw-bold text-uppercase">Nút NavSub của nhóm</div>
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary rounded-pill fw-bold"
                                    style="font-size:0.7rem;"
                                    @click="block.content.navsub_groups[navIdx] = block.content.navsub_groups[navIdx] || {bg_color:'', height:'', font_size:'', buttons:[]}; block.content.navsub_groups[navIdx].buttons = block.content.navsub_groups[navIdx].buttons || []; block.content.navsub_groups[navIdx].buttons.push({label:'Nút mới', link:'#', icon:'', bg_color:'#4e73df', text_color:'#ffffff', border_radius:20, image_url:'', visible:true});">
                                    <i class="fas fa-plus me-1"></i> Thêm nút
                                </button>
                            </div>

                            <div class="d-flex flex-column gap-3 mt-2">
                                <template x-for="(subBtn, subIdx) in ((block.content.navsub_groups[navIdx] ||= {bg_color:'', height:'', font_size:'', buttons:[]}).buttons || [])"
                                    :key="subIdx">
                                    <div class="bg-white p-3 rounded-4 border position-relative"
                                        :class="{'opacity-50': subBtn.visible === false}">
                                        <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                                            <button @click="subBtn.visible = ! (subBtn.visible !== false)"
                                                class="btn btn-sm p-1" :class="subBtn.visible !== false ? 'text-success' : 'text-muted'"
                                                :title="subBtn.visible !== false ? 'Đang hiện' : 'Đang ẩn'">
                                                <i class="fas" :class="subBtn.visible !== false ? 'fa-eye' : 'fa-eye-slash'"></i>
                                            </button>
                                            <button @click="block.content.navsub_groups[navIdx].buttons.splice(subIdx, 1)"
                                                class="btn btn-sm text-danger p-1" title="Xóa">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <label class="small text-muted mb-1">Nhãn nút</label>
                                                <input type="text" x-model="subBtn.label"
                                                    class="form-control form-control-sm border-0 bg-light" placeholder="Ví dụ: Về chúng tôi">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="small text-muted mb-1">Link</label>
                                                <input type="text" x-model="subBtn.link"
                                                    class="form-control form-control-sm border-0 bg-light" placeholder="https://...">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted mb-1">Icon</label>
                                                <input type="text" x-model="subBtn.icon"
                                                    class="form-control form-control-sm border-0 bg-light" placeholder="fas fa-home">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted mb-1">Màu nền</label>
                                                <input type="text" x-model="subBtn.bg_color" class="form-control form-control-sm border-0 bg-light">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted mb-1">Màu chữ</label>
                                                <input type="text" x-model="subBtn.text_color" class="form-control form-control-sm border-0 bg-light">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted mb-1">Bo góc</label>
                                                <input type="number" x-model="subBtn.border_radius" class="form-control form-control-sm border-0 bg-light">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted mb-1">Ảnh</label>
                                                <div class="input-group input-group-sm rounded-3 overflow-hidden shadow-sm">
                                                    <button type="button" class="btn btn-white border-end text-primary p-1"
                                                        @click="openMediaPicker(index, 'navsub_groups.' + navIdx + '.buttons.' + subIdx + '.image_url')">
                                                        <i class="fas fa-image"></i>
                                                    </button>
                                                    <input type="text" x-model="subBtn.image_url" class="form-control border-0 bg-white small"
                                                        placeholder="URL ảnh..." style="font-size: 0.7rem;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        </div>
    </div>
</template>

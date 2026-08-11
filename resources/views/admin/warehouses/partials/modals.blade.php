<!-- Configuration Modal -->
<div class="modal fade" id="configWarehouseModal" tabindex="-1">
    <div class="modal-dialog modal-lg border-0 shadow">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Thiết lập Hàng hóa & Sizes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.warehouses.config.update', $warehouse) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Tên loại hàng hóa (Vd: "Áo Đồng Phục")</label>
                        <input type="text" name="item_name" value="{{ $warehouse->item_name }}"
                            class="form-control bg-light border-0 p-3 rounded-3" required>
                    </div>

                    <h6 class="fw-bold mb-3 border-bottom pb-2">Nhóm Kích thước (Sizes)</h6>
                    <div id="sizeGroupsContainer">
                        @php
                            $configs = $warehouse->sizes_config ?? [['name' => '', 'sizes' => []]];
                        @endphp
                        @foreach ($configs as $index => $group)
                            <div class="size-group-row mb-3 p-3 bg-light rounded-4 position-relative">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Tên nhóm</label>
                                        <input type="text" name="groups[{{ $index }}][name]"
                                            value="{{ $group['name'] }}" class="form-control border-0"
                                            placeholder="Vd: Size Nữ" required>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small fw-bold">Danh sách các size (cách nhau bằng dấu
                                            phẩy)</label>
                                        <input type="text" name="groups[{{ $index }}][sizes]"
                                            value="{{ implode(', ', $group['sizes']) }}" class="form-control border-0"
                                            placeholder="Vd: M, L, XL, XXL (Để trống nếu không quản lý theo size)">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-2"
                        onclick="addSizeGroup()">
                        <i class="fas fa-plus me-1"></i> Thêm nhóm mới
                    </button>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">Lưu cấu hình</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Record Modal -->
<div class="modal fade" id="addRecordModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen-sm-down modal-xl border-0">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 bg-primary bg-opacity-10 py-3">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i> Tạo phiếu nhập/xuất
                    kho</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.warehouses.records.store', $warehouse) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Số phiếu</label>
                            <input type="text" name="voucher_no" class="form-control bg-light border-0 rounded-3"
                                placeholder="Vd: P001" value="{{ $nextVoucher }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Ngày</label>
                            <input type="date" name="date" class="form-control bg-light border-0 rounded-3"
                                value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nội dung</label>
                            <input type="text" name="content" class="form-control bg-light border-0 rounded-3"
                                placeholder="Nhập nội dung phiếu...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Học viên/CBNV</label>
                            <input type="text" name="target_name" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Lớp/Phòng ban</label>
                            <input type="text" name="target_detail" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Diện chương trình</label>
                            <input type="text" name="program" class="form-control bg-light border-0 rounded-3">
                        </div>
                    </div>

                    <div class="row mt-4">
                        {{-- Nhập Column --}}
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold text-success mb-3 p-3 bg-success bg-opacity-10 rounded-3"><i
                                    class="fas fa-arrow-down me-2"></i> SỐ LƯỢNG NHẬP</h6>
                            <div class="row g-2">
                                @foreach ($allSizes as $s)
                                    <div class="col-4 col-md-3 col-lg-2">
                                        <div class="p-2 border rounded-3 bg-light text-center">
                                            <div class="small fw-bold mb-1" style="font-size: 0.7rem;">
                                                {{ $s['group'] }}</div>
                                            <div class="fw-bold mb-1">{{ $s['size'] }}</div>
                                            <input type="number" name="in_data[{{ $s['key'] }}]"
                                                class="form-control form-control-sm text-center border-primary"
                                                min="0">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Xuất Column --}}
                        <div class="col-md-6">
                            <h6 class="fw-bold text-danger mb-3 p-3 bg-danger bg-opacity-10 rounded-3"><i
                                    class="fas fa-arrow-up me-2"></i> SỐ LƯỢNG XUẤT</h6>
                            <div class="row g-2">
                                @foreach ($allSizes as $s)
                                    <div class="col-4 col-md-3 col-lg-2">
                                        <div class="p-2 border rounded-3 bg-light text-center">
                                            <div class="small fw-bold mb-1" style="font-size: 0.7rem;">
                                                {{ $s['group'] }}</div>
                                            <div class="fw-bold mb-1">{{ $s['size'] }}</div>
                                            <input type="number" name="out_data[{{ $s['key'] }}]"
                                                class="form-control form-control-sm text-center border-danger"
                                                min="0">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4 pt-4 border-top">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Người xuất (Ký tên)</label>
                            <input type="text" name="exporter" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Người nhận (Ký tên)</label>
                            <input type="text" name="receiver" class="form-control bg-light border-0 rounded-3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow"><i
                            class="fas fa-save me-2"></i> Lưu phiếu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let groupIndex = {{ count($configs) }};

    function addSizeGroup() {
        const container = document.getElementById('sizeGroupsContainer');
        const row = document.createElement('div');
        row.className = 'size-group-row mb-3 p-3 bg-light rounded-4 position-relative';
        row.innerHTML = `
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Tên nhóm</label>
                    <input type="text" name="groups[${groupIndex}][name]" class="form-control border-0" placeholder="Vd: Size Nam" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Danh sách các size</label>
                    <input type="text" name="groups[${groupIndex}][sizes]" class="form-control border-0" placeholder="M, L, XL...">
                </div>
            </div>
            <button type="button" class="btn btn-link text-danger position-absolute top-0 end-0 mt-2 me-2 p-0" onclick="this.parentElement.remove()"><i class="fas fa-times-circle"></i></button>
        `;
        container.appendChild(row);
        groupIndex++;
    }
</script>

<!-- Edit Record Modal -->
<div class="modal fade" id="editRecordModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
            <div class="modal-header border-0 bg-warning bg-opacity-10 py-3">
                <h5 class="modal-title fw-bold text-warning-emphasis"><i class="fas fa-edit me-2"></i> Chỉnh sửa phiếu nhập/xuất</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editRecordForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Số phiếu</label>
                            <input type="text" name="voucher_no" id="edit_voucher_no" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Ngày</label>
                            <input type="date" name="date" id="edit_date" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nội dung</label>
                            <input type="text" name="content" id="edit_content" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Học viên/CBNV</label>
                            <input type="text" name="target_name" id="edit_target_name" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Lớp/Phòng ban</label>
                            <input type="text" name="target_detail" id="edit_target_detail" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Diện chương trình</label>
                            <input type="text" name="program" id="edit_program" class="form-control bg-light border-0 rounded-3">
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold text-success mb-3 p-3 bg-success bg-opacity-10 rounded-3 text-center"><i class="fas fa-arrow-down me-2"></i> SỐ LƯỢNG NHẬP</h6>
                            <div class="row g-2">
                                @foreach($allSizes as $s)
                                    <div class="col-4 col-md-3 col-lg-2">
                                        <div class="p-2 border rounded-3 bg-light text-center">
                                            <div class="small fw-bold mb-1" style="font-size: 0.70rem;">{{ $s['group'] }}</div>
                                            <div class="fw-bold mb-1">{{ $s['size'] }}</div>
                                            <input type="number" name="in_data[{{ $s['key'] }}]" id="edit_in_{{ $s['key'] }}" class="form-control form-control-sm text-center border-primary" min="0">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-danger mb-3 p-3 bg-danger bg-opacity-10 rounded-3 text-center"><i class="fas fa-arrow-up me-2"></i> SỐ LƯỢNG XUẤT</h6>
                            <div class="row g-2">
                                @foreach($allSizes as $s)
                                    <div class="col-4 col-md-3 col-lg-2">
                                        <div class="p-2 border rounded-3 bg-light text-center">
                                            <div class="small fw-bold mb-1" style="font-size: 0.70rem;">{{ $s['group'] }}</div>
                                            <div class="fw-bold mb-1">{{ $s['size'] }}</div>
                                            <input type="number" name="out_data[{{ $s['key'] }}]" id="edit_out_{{ $s['key'] }}" class="form-control form-control-sm text-center border-danger" min="0">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4 pt-4 border-top">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Người xuất/giao</label>
                            <input type="text" name="exporter" id="edit_exporter" class="form-control bg-light border-0 rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Người nhận</label>
                            <input type="text" name="receiver" id="edit_receiver" class="form-control bg-light border-0 rounded-3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-warning px-4 rounded-pill text-white fw-bold">Cập nhật phiếu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Adjust Stock Modal -->
<div class="modal fade" id="adjustStockModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen-sm-down modal-xl border-0 shadow-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 bg-warning bg-opacity-10 py-3">
                <h5 class="modal-title fw-bold text-warning-emphasis"><i class="fas fa-adjust me-2"></i> Điều chỉnh tồn kho hàng hóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.warehouses.records.store', $warehouse) }}" method="POST" onsubmit="return calculateAdjustments()">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-0 rounded-4 p-3 mb-4 small">
                        <i class="fas fa-info-circle me-2"></i> 
                        <strong>Hướng dẫn:</strong> Nhập số lượng tồn kho thực tế của từng size. Hệ thống sẽ tự động tính toán chênh lệch (Nhập/Xuất) so với tồn kho hiện tại để tạo phiếu cân đối. Để nguyên nếu không thay đổi.
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Số phiếu</label>
                            <input type="text" name="voucher_no" class="form-control bg-light border-0 rounded-3"
                                placeholder="Vd: P001" value="{{ $nextVoucher }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Ngày kiểm kê</label>
                            <input type="date" name="date" class="form-control bg-light border-0 rounded-3"
                                value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nội dung phiếu</label>
                            <input type="text" name="content" class="form-control bg-light border-0 rounded-3"
                                value="Cân đối tồn kho định kỳ">
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary mb-3"><i class="fas fa-boxes me-2"></i> Khai báo số lượng tồn kho thực tế</h6>
                    
                    @php
                        $latestRecord = $records->first();
                    @endphp

                    <div class="row g-3">
                        @foreach ($warehouse->sizes_config ?? [] as $group)
                            <div class="col-md-6 col-lg-4">
                                <div class="p-3 bg-light rounded-4 border-0 h-100">
                                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                                        <i class="fas fa-tags me-1 text-muted"></i> Nhóm: {{ $group['name'] }}
                                    </h6>
                                    <div class="row g-2">
                                        @php
                                            $sizesList = empty($group['sizes']) ? [''] : $group['sizes'];
                                            $isSingle = count($sizesList) <= 1;
                                        @endphp
                                        @foreach ($sizesList as $size)
                                            @php
                                                $key = empty($size) ? ($group['name'] . '_default') : ($group['name'] . '_' . $size);
                                                $currStock = $latestRecord ? ($latestRecord->stock_data[$key] ?? 0) : 0;
                                            @endphp
                                            <div class="{{ $isSingle ? 'col-12' : 'col-6' }}">
                                                <div class="p-3 bg-white rounded-3 border text-center shadow-sm h-100 d-flex flex-column justify-content-between">
                                                    <div>
                                                        <div class="fw-bold text-muted small mb-1">
                                                            {{ empty($size) ? 'Mặc định' : ('Size: ' . $size) }}
                                                        </div>
                                                        <div class="small text-muted mb-2">Tồn hiện tại: <strong class="text-primary">{{ $currStock }}</strong></div>
                                                    </div>
                                                    
                                                    <input type="hidden" id="adj_current_{{ $key }}" value="{{ $currStock }}">
                                                    <input type="hidden" name="in_data[{{ $key }}]" id="adj_in_{{ $key }}" value="0">
                                                    <input type="hidden" name="out_data[{{ $key }}]" id="adj_out_{{ $key }}" value="0">
                                                    
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text bg-light">Tồn mới</span>
                                                        <input type="number" id="adj_target_{{ $key }}"
                                                            class="form-control text-center fw-bold border-warning"
                                                            value="{{ $currStock }}" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row mt-4 pt-4 border-top">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Người thực hiện kiểm kê</label>
                            <input type="text" name="exporter" class="form-control bg-light border-0 rounded-3" value="{{ auth()->user()->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Người xác nhận</label>
                            <input type="text" name="receiver" class="form-control bg-light border-0 rounded-3" value="{{ auth()->user()->name }}">
                        </div>
                        
                        <input type="hidden" name="target_name" value="Kiểm kê kho">
                        <input type="hidden" name="target_detail" value="Cân đối tồn kho">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-5 text-white fw-bold shadow">
                        <i class="fas fa-save me-2"></i> Xác nhận cân đối tồn kho
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function calculateAdjustments() {
        const allSizes = @json($allSizes);
        allSizes.forEach(s => {
            const currentStock = parseInt(document.getElementById(`adj_current_${s.key}`).value) || 0;
            const targetInput = document.getElementById(`adj_target_${s.key}`);
            const targetStock = parseInt(targetInput.value) || 0;
            
            let inVal = 0;
            let outVal = 0;
            
            const diff = targetStock - currentStock;
            if (diff > 0) {
                inVal = diff;
            } else if (diff < 0) {
                outVal = Math.abs(diff);
            }
            
            document.getElementById(`adj_in_${s.key}`).value = inVal;
            document.getElementById(`adj_out_${s.key}`).value = outVal;
        });
        return true;
    }
</script>

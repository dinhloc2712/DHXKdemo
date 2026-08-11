<!-- Advanced Column Mapper Modal (Drag & Drop) -->
<div class="modal fade" id="applicantMapperModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 px-4 py-4 text-white"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-columns me-2"></i>Ánh xạ cột Excel → Hệ thống
                    </h5>
                    <p class="small mb-0 opacity-75">Kéo các cột từ file Excel bên trái thả vào các trường dữ liệu bên
                        phải</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0" style="background-color: #f8fafc;">
                <div class="row g-0">
                    <!-- Excel Source Columns -->
                    <div class="col-md-3 bg-white border-end" style="height: 70vh; overflow-y: auto;">
                        <div class="p-4">
                            <h6 class="fw-bold text-uppercase small text-muted mb-3 border-bottom pb-2">
                                <i class="fas fa-file-excel me-2"></i>Cột trong file Excel
                            </h6>
                            <div id="excelColsSource" class="d-flex flex-column gap-2"
                                ondragover="event.preventDefault()" ondrop="dropBackToSource(event)">
                                <!-- Columns render here -->
                            </div>
                        </div>
                    </div>

                    <!-- Target Fields Mapping -->
                    <div class="col-md-9" style="height: 70vh; overflow-y: auto;">
                        <div class="p-4">
                            <!-- Fixed Fields -->
                            <div class="mapping-section mb-5">
                                <h6 class="fw-bold text-uppercase small text-primary mb-3 d-flex align-items-center">
                                    <span
                                        class="bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center"
                                        style="width:20px; height:20px; font-size:0.6rem;">1</span>
                                    Thông tin chung
                                </h6>
                                <div class="row g-3" id="generalFieldsTarget"></div>
                            </div>

                            <!-- Date Fields -->
                            <div class="mapping-section mb-5">
                                <h6 class="fw-bold text-uppercase small text-success mb-3 d-flex align-items-center">
                                    <span
                                        class="bg-success text-white rounded-circle me-2 d-flex align-items-center justify-content-center"
                                        style="width:20px; height:20px; font-size:0.6rem;">2</span>
                                    Mốc thời gian
                                </h6>
                                <div class="row g-3" id="dateFieldsTarget"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top p-3 px-4 d-flex justify-content-between">
                <div id="importStatus" class="small fw-bold text-muted"></div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary rounded-pill px-5 shadow fw-bold"
                        id="{{ $importId ?? 'confirmImportBtn' }}" onclick="{{ $confirmAction ?? 'executeImport()' }}">
                        <i class="fas fa-check-circle me-1"></i> Xác nhận Nhập dữ liệu
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

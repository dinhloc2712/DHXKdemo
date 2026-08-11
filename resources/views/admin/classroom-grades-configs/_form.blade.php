<!-- Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true"
    data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Thêm Mới Mẫu Cấu Hình Điểm</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="configForm" action="{{ route('admin.classroom-grades-configs.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="methodField" value="POST">

                <div class="modal-body">
                    <div class="mb-4">
                        <label for="group_name" class="form-label fw-bold text-muted small mb-1">Tên nhóm điểm <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-light border-0" id="group_name" name="group_name"
                            required placeholder="VD: Khảo sát Đầu Vào, Thi Giữa Kỳ Kỳ 1..." style="height: 48px;">
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <label class="form-label fw-bold text-muted small mb-0">Cấu trúc Cột điểm <span
                                class="text-danger">*</span></label>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm"
                            onclick="addColumn()">
                            <i class="fas fa-plus me-1"></i> Thêm cột
                        </button>
                    </div>

                    <div class="p-3 bg-light rounded-4 border-0">
                        <div class="row gx-2 mb-2 d-none d-md-flex">
                            <div class="col-7"><span class="small fw-bold text-muted">Tên cột (Kỹ năng / Bài
                                    tập)</span></div>
                            <div class="col-4"><span class="small fw-bold text-muted">Điểm tối đa</span></div>
                            <div class="col-1"></div>
                        </div>
                        <div id="columns_container">
                            <!-- JS will populate rows here -->
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Lưu cấu
                        hình</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let colIndex = 0;

    function resetForm() {
        document.getElementById('configForm').action = "{{ route('admin.classroom-grades-configs.store') }}";
        document.getElementById('methodField').value = "POST";
        document.getElementById('group_name').value = "";
        document.getElementById('modalTitle').innerText = "Thêm Mới Mẫu Cấu Hình Điểm";
        document.getElementById('columns_container').innerHTML = "";
        colIndex = 0;
        addColumn('Giữa kỳ', 10);
    }

    function editConfig(conf) {
        document.getElementById('configForm').action = `/admin/classroom-grades-configs/${conf.id}`;
        document.getElementById('methodField').value = "PUT";
        document.getElementById('group_name').value = conf.group_name;
        document.getElementById('modalTitle').innerText = "Chỉnh Sửa Mẫu Điểm";

        document.getElementById('columns_container').innerHTML = "";
        colIndex = 0;

        if (conf.columns && Array.isArray(conf.columns)) {
            conf.columns.forEach(col => addColumn(col.name, col.max_score));
        } else {
            addColumn('', 10); // fallback
        }

        new bootstrap.Modal(document.getElementById('createModal')).show();
    }

    function addColumn(name = '', max_score = 10) {
        let tpl = `
        <div class="row gx-2 mb-2 align-items-center" id="col_row_${colIndex}">
            <div class="col-7">
                <input type="text" class="form-control" name="columns[${colIndex}][name]" value="${name}" placeholder="Nghe hiểu, Toán..." required>
            </div>
            <div class="col-4">
                <input type="number" class="form-control" name="columns[${colIndex}][max_score]" value="${max_score}" placeholder="Tối đa" required min="1" step="0.5">
            </div>
            <div class="col-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="document.getElementById('col_row_${colIndex}').remove()">
                    <i class="fas fa-times fa-lg"></i>
                </button>
            </div>
        </div>
        `;
        document.getElementById('columns_container').insertAdjacentHTML('beforeend', tpl);
        colIndex++;
    }

    // Auto focus first input on modal open
    document.getElementById('createModal')?.addEventListener('shown.bs.modal', function() {
        document.getElementById('group_name').focus();
    });
</script>

<!-- Import Excel Modal (Initial Step) -->
<div class="modal fade" id="importWarehouseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0 text-center d-block position-relative">
                <i class="fas fa-file-excel fa-3x text-success mb-3 mt-3"></i>
                <h5 class="modal-title fw-bold">Nhập Dữ liệu từ Excel</h5>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border-0 rounded-4 mb-4 small text-muted shadow-sm">
                    <i class="fas fa-magic me-1 text-primary"></i> <strong>Tính năng mới:</strong> Bạn có thể dùng bất kỳ file Excel nào. Sau khi chọn file, hệ thống sẽ cho phép bạn tự kéo thả các cột vào đúng vị trí.
                </div>
                
                <div class="mb-0 text-center p-5 border-2 border-dashed rounded-4 bg-light cursor-pointer shadow-sm transition" 
                     onclick="document.getElementById('warehouseExcelInput').click()"
                     onmouseover="this.style.borderColor='#4e73df'; this.style.backgroundColor='#f0f4ff'"
                     onmouseout="this.style.borderColor='#dee2e6'; this.style.backgroundColor='#f8f9fa'"
                     style="border-color: #dee2e6; transition: all 0.2s;">
                    <i class="fas fa-cloud-upload-alt fa-2x text-secondary mb-2"></i>
                    <p class="mb-0 fw-bold">Click để chọn file Excel</p>
                    <p class="small text-muted mb-0">Hỗ trợ .xlsx, .xls, .csv</p>
                    <input type="file" id="warehouseExcelInput" accept=".xlsx, .xls, .csv" style="display: none;" onchange="handleWarehouseExcel(this)">
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <a href="{{ route('admin.warehouses.export-template', $warehouse) }}" class="text-decoration-none small text-primary fw-bold">
                    <i class="fas fa-download me-1"></i> Tải file mẫu chuẩn (để xem cấu hình)
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Column Mapper Modal (Drag & Drop) -->
<div class="modal fade" id="warehouseMapperModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 px-4 py-4 text-white" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-columns me-2"></i>Ánh xạ cột Excel → Kho hàng
                    </h5>
                    <p class="small mb-0 opacity-75">Kéo các cột từ file Excel bên trái thả vào các trường dữ liệu bên phải</p>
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
                            <div id="excelColsSource" class="d-flex flex-column gap-2" ondragover="event.preventDefault()" ondrop="dropBackToSource(event)">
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
                                    <span class="bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:20px; height:20px; font-size:0.6rem;">1</span>
                                    Thông tin chung phiếu
                                </h6>
                                <div class="row g-3" id="fixedFieldsTarget"></div>
                            </div>

                            <!-- Dynamic Quantities (In) -->
                            <div class="mapping-section mb-5">
                                <h6 class="fw-bold text-uppercase small text-success mb-3 d-flex align-items-center">
                                    <span class="bg-success text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:20px; height:20px; font-size:0.6rem;">2</span>
                                    Số lượng NHẬP (Quantity In)
                                </h6>
                                <div class="row g-2" id="inFieldsTarget"></div>
                            </div>

                            <!-- Dynamic Quantities (Out) -->
                            <div class="mapping-section mb-5">
                                <h6 class="fw-bold text-uppercase small text-danger mb-3 d-flex align-items-center">
                                    <span class="bg-danger text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:20px; height:20px; font-size:0.6rem;">3</span>
                                    Số lượng XUẤT (Quantity Out)
                                </h6>
                                <div class="row g-2" id="outFieldsTarget"></div>
                            </div>

                            <!-- Manual Stock Override -->
                            <div class="mapping-section mb-3">
                                <h6 class="fw-bold text-uppercase small text-warning mb-3 d-flex align-items-center">
                                    <span class="bg-warning text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:20px; height:20px; font-size:0.6rem;">4</span>
                                    TỒN KHO (Tùy chọn ghi đè)
                                </h6>
                                <div class="row g-2" id="stockFieldsTarget"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top p-3 px-4 d-flex justify-content-between">
                <div id="importStatus" class="small fw-bold text-muted"></div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary rounded-pill px-5 shadow fw-bold" id="confirmWarehouseImportBtn" onclick="executeWarehouseImport()">
                        <i class="fas fa-check-circle me-1"></i> Xác nhận Nhập dữ liệu
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
    // Configuration from PHP
    const WAREHOUSE_SIZES = @json($allSizes);
    const IMPORT_JSON_URL = "{{ route('admin.warehouses.import-json', $warehouse) }}";

    const FIXED_FIELDS = [
        { key: 'voucher_no', label: 'Số phiếu', aliases: ['so phieu', 'ma phieu', 'voucher', 'id'] },
        { key: 'date', label: 'Ngày', aliases: ['ngay', 'date', 'ngay ghi'] },
        { key: 'content', label: 'Nội dung', aliases: ['noi dung', 'dien giai', 'content', 'description'] },
        { key: 'target_name', label: 'Tên Học viên/CBNV', aliases: ['ten', 'hoc vien', 'nhan vien', 'name'] },
        { key: 'target_detail', label: 'Lớp/Phòng ban', aliases: ['lop', 'phong ban', 'class', 'dept'] },
        { key: 'program', label: 'Diện CT', aliases: ['dien ct', 'program', 'chuong trinh'] },
        { key: 'exporter', label: 'Người xuất', aliases: ['nguoi xuat', 'exporter'] },
        { key: 'receiver', label: 'Người nhận', aliases: ['nguoi nhan', 'receiver'] },
    ];

    let _excelData = [];
    let _excelHeader = [];
    let _mappings = {};

    function handleWarehouseExcel(input) {
        const file = input.files[0];
        if (!file) return;

        Swal.fire({ title: 'Đang đọc tập tin...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        const reader = new FileReader();
        reader.onload = (e) => {
            try {
                const wb = XLSX.read(new Uint8Array(e.target.result), { type: 'array', cellDates: true });
                const ws = wb.Sheets[wb.SheetNames[0]];
                
                // Get raw rows
                let rawRows = XLSX.utils.sheet_to_json(ws, { header: 1, raw: false, dateNF: 'YYYY-MM-DD' });
                
                // --- PART 1: Handle Merged Cells ---
                const merges = ws['!merges'] || [];
                merges.forEach(m => {
                    const val = (rawRows[m.s.r] ? rawRows[m.s.r][m.s.c] : null);
                    for (let r = m.s.r; r <= m.e.r; r++) {
                        if (!rawRows[r]) rawRows[r] = [];
                        for (let c = m.s.c; c <= m.e.c; c++) {
                            if (rawRows[r][c] === undefined || rawRows[r][c] === null || rawRows[r][c] === '') {
                                rawRows[r][c] = val;
                            }
                        }
                    }
                });

                // --- PART 2: Determine Header Context (3-row aware) ---
                let headerRows = 1;
                // Heuristic: if row 0 has "NHẬP" or "XUẤT", it's likely our 3-row template
                if (rawRows[0] && rawRows[0].some(c => String(c).toUpperCase().includes('NHẬP') || String(c).toUpperCase().includes('XUẤT'))) {
                    headerRows = 3; 
                }

                // Generate Column Labels
                const maxCols = Math.max(...rawRows.slice(0, headerRows).map(r => r ? r.length : 0));
                _excelHeader = [];
                for (let c = 0; c < maxCols; c++) {
                    let labels = [];
                    for (let r = 0; r < headerRows; r++) {
                        let val = (rawRows[r] ? String(rawRows[r][c] || '').trim() : '');
                        if (val && !labels.includes(val)) labels.push(val);
                    }
                    if (labels.length > 0) {
                        _excelHeader.push({ idx: c, label: labels.join(' > ') });
                    }
                }

                // Data starts after headerRows
                _excelData = rawRows.slice(headerRows).filter(r => r.some(c => c));

                Swal.close();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('importWarehouseModal')).hide();
                initWarehouseMapper();
                new bootstrap.Modal(document.getElementById('warehouseMapperModal')).show();
            } catch (err) {
                console.error(err);
                Swal.fire('Lỗi', 'Không thể xử lý file Excel: ' + err.message, 'error');
            }
            input.value = '';
        };
        reader.readAsArrayBuffer(file);
    }

    function initWarehouseMapper() {
        _mappings = {};
        const normalize = s => (s || '').toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[^a-z0-9]/g, "");
        
        const inFields = WAREHOUSE_SIZES.map(s => ({ 
            key: 'in_'+s.key, 
            label: s.label || 'Unknown',
            fullSearch: 'nhap' + normalize(s.label || '') 
        }));

        const outFields = WAREHOUSE_SIZES.map(s => ({ 
            key: 'out_'+s.key, 
            label: s.label || 'Unknown',
            fullSearch: 'xuat' + normalize(s.label || '') 
        }));

        const allFields = [...FIXED_FIELDS, ...inFields, ...outFields];

        allFields.forEach(f => {
            _mappings[f.key] = null;
            const aliases = f.aliases || [normalize(f.label || ''), f.fullSearch].filter(x => x);
            
            // Priority 1: Exact match on aliases
            let match = _excelHeader.find(h => {
                const hNorm = normalize(h.label || '');
                return aliases.some(a => hNorm === a || hNorm.includes(a));
            });

            // Priority 2: Fuzzy match for sizes (if it's an In/Out field)
            if (!match && f.key.startsWith('in_') || f.key.startsWith('out_')) {
                const type = f.key.startsWith('in_') ? 'nhap' : 'xuat';
                match = _excelHeader.find(h => {
                    const hNorm = normalize(h.label);
                    return hNorm.includes(type) && hNorm.includes(normalize(f.label));
                });
            }

            if (match) _mappings[f.key] = match.idx;
        });

        renderWarehouseMapper();
    }

    function renderWarehouseMapper() {
        const mappedIdxs = new Set(Object.values(_mappings).filter(v => v !== null));

        // Source Columns
        const srcContainer = document.getElementById('excelColsSource');
        srcContainer.innerHTML = '';
        _excelHeader.forEach(h => {
            if (mappedIdxs.has(h.idx)) return;
            srcContainer.appendChild(createExcelChip(h));
        });

        // Mapping Targets
        renderTargetFields('fixedFieldsTarget', FIXED_FIELDS, 'col-md-4');
        renderTargetFields('inFieldsTarget', WAREHOUSE_SIZES.map(s => ({ key: 'in_'+s.key, label: s.label, color: '#f0fdf4' })), 'col-6 col-md-3 col-lg-2 text-center');
        renderTargetFields('outFieldsTarget', WAREHOUSE_SIZES.map(s => ({ key: 'out_'+s.key, label: s.label, color: '#fef2f2' })), 'col-6 col-md-3 col-lg-2 text-center');
        renderTargetFields('stockFieldsTarget', WAREHOUSE_SIZES.map(s => ({ key: 'stock_'+s.key, label: s.label, color: '#fffbeb' })), 'col-6 col-md-3 col-lg-2 text-center');

        document.getElementById('importStatus').innerHTML = `<i class="fas fa-list me-1"></i> Tổng cộng <strong>${_excelData.length}</strong> dòng dữ liệu sẵn sàng.`;
    }

    function renderTargetFields(containerId, fields, colClass) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        fields.forEach(f => {
            const mappedHeader = _excelHeader.find(h => h.idx === _mappings[f.key]);
            const div = document.createElement('div');
            div.className = colClass;
            div.innerHTML = `
                <div class="mapping-slot p-2 border rounded-3 position-relative transition-all" 
                     style="background: ${f.color || '#fff'}; min-height: 65px; border-style: ${mappedHeader ? 'solid' : 'dashed'} !important;"
                     ondragover="event.preventDefault(); this.style.borderColor='#4e73df'; this.style.backgroundColor='#eff6ff';"
                     ondragleave="this.style.borderColor='#dee2e6'; this.style.backgroundColor='${f.color || '#fff'}';"
                     ondrop="handleDrop(event, '${f.key}')">
                    <div class="small fw-bold text-muted mb-1" style="font-size: 0.65rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${f.label}">${f.label}</div>
                    <div class="slot-content">
                        ${mappedHeader ? `
                            <div class="badge bg-primary text-wrap w-100 p-2 position-relative d-flex align-items-center justify-content-center shadow-sm" style="font-size:0.75rem; min-height: 28px;">
                                ${mappedHeader.label}
                                <i class="fas fa-times-circle position-absolute top-0 end-0 mt-n1 me-n1 cursor-pointer bg-white rounded-circle text-danger shadow-sm" 
                                   onclick="unmapField('${f.key}')" style="font-size: 0.9rem;"></i>
                            </div>
                        ` : `
                            <div class="text-muted small opacity-50 py-1" style="font-size:0.7rem;">Kéo thả vào</div>
                        `}
                    </div>
                </div>
            `;
            container.appendChild(div);
        });
    }

    function createExcelChip(h) {
        const div = document.createElement('div');
        div.className = 'excel-chip badge bg-white text-dark shadow-sm border p-2 text-start cursor-grab w-100 mb-1 d-flex align-items-center';
        div.innerHTML = `<i class="fas fa-grip-vertical me-2 text-muted opacity-50"></i><span class="text-truncate">${h.label}</span>`;
        div.draggable = true;
        div.ondragstart = (e) => { e.dataTransfer.setData('colIdx', h.idx); };
        div.onmouseover = () => { div.style.borderColor = '#4e73df'; };
        div.onmouseout = () => { div.style.borderColor = '#dee2e6'; };
        return div;
    }

    function handleDrop(e, fieldKey) {
        e.preventDefault();
        const idx = parseInt(e.dataTransfer.getData('colIdx'));
        if (isNaN(idx)) return;
        
        // Remove existing mapping for this column if it was mapped elsewhere
        Object.keys(_mappings).forEach(k => { if(_mappings[k] === idx) _mappings[k] = null; });
        _mappings[fieldKey] = idx;
        renderWarehouseMapper();
    }

    function unmapField(k) {
        _mappings[k] = null;
        renderWarehouseMapper();
    }

    function dropBackToSource(e) {
        e.preventDefault();
        const idx = parseInt(e.dataTransfer.getData('colIdx'));
        if (isNaN(idx)) return;
        Object.keys(_mappings).forEach(k => { if(_mappings[k] === idx) _mappings[k] = null; });
        renderWarehouseMapper();
    }

    async function executeWarehouseImport() {
        const records = _excelData.map(row => {
            const obj = {};
            Object.keys(_mappings).forEach(k => {
                if (_mappings[k] !== null) obj[k] = row[_mappings[k]];
            });
            return obj;
        });

        if (records.length === 0) return Swal.fire('Thông báo', 'Không có dữ liệu để nhập.', 'info');

        Swal.fire({ 
            title: 'Hệ thống đang nhập dữ liệu...', 
            html: `Đang xử lý <b>${records.length}</b> bản ghi. Vui lòng chờ trong giây lát.`,
            allowOutsideClick: false, 
            didOpen: () => Swal.showLoading() 
        });

        try {
            const response = await fetch(IMPORT_JSON_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ records })
            });
            const result = await response.json();
            
            if (result.success) {
                Swal.fire('Thành công', result.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Lỗi', result.message, 'error');
            }
        } catch (err) {
            Swal.fire('Lỗi', 'Có lỗi kết nối máy chủ khi nhập dữ liệu.', 'error');
        }
    }
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .cursor-grab { cursor: grab; }
    .cursor-grab:active { cursor: grabbing; }
    .transition-all { transition: all 0.2s; }
    .mt-n1 { margin-top: -0.4rem !important; }
    .me-n1 { margin-right: -0.4rem !important; }
    .border-dashed { border-style: dashed !important; }
    .excel-chip:hover { background-color: #f1f5f9 !important; transform: translateX(2px); }
    .mapping-slot:hover { border-color: #4e73df !important; bottom: 1px; }
</style>

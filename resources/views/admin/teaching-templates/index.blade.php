@extends('layouts.admin')
@section('title', 'Quản lý đề cương giảng dạy')

@section('content')

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold"><i class="fas fa-layer-group me-2 text-primary"></i>Đề cương giảng dạy</h1>
            <p class="mb-0 text-muted small">Tạo & quản lý mẫu đề cương — áp dụng cho nhiều lớp chỉ với một click</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-layer-group me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách đề cương
                </h6>

                <form method="GET" action="{{ route('admin.teaching-templates.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">

                    {{-- Per Page --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                        <select name="per_page"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tìm tên đề cương..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Import Excel --}}
                    <button type="button"
                        class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center"
                        onclick="openImportModal()">
                        <i class="fas fa-file-import me-2"></i> Import Excel
                    </button>

                    {{-- Export Template --}}
                    <a href="{{ route('admin.teaching-templates.export-excel-template') }}"
                        class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center">
                        <i class="fas fa-file-excel me-2"></i> File mẫu
                    </a>

                    {{-- Add Button --}}
                    <a href="{{ route('admin.teaching-templates.create') }}"
                        class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                        <i class="fas fa-plus me-1"></i> Thêm mới
                    </a>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width:60px;">ID</th>
                            <th style="min-width:260px;">Tên đề cương</th>
                            <th style="min-width:180px;">Mô tả</th>
                            <th class="text-center" style="width:100px;">Số buổi</th>
                            <th class="text-center" style="width:120px;">Số hạng mục</th>
                            <th style="min-width:150px;">Người tạo</th>
                            <th style="min-width:120px;">Ngày tạo</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $tpl)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $tpl->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <i class="fas fa-layer-group text-primary me-2" style="font-size:.75rem;"></i>
                                        {{ $tpl->name }}
                                    </div>
                                </td>
                                <td>
                                    @if($tpl->description)
                                        <span class="text-muted small">{{ Str::limit($tpl->description, 60) }}</span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                        {{ $tpl->sessions_count }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                        {{ $tpl->items_count }}
                                    </span>
                                </td>
                                <td>
                                    @if($tpl->creator)
                                        <span class="small">
                                            <i class="fas fa-user-circle me-1 text-muted"></i>{{ $tpl->creator->name }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $tpl->created_at->format('d/m/Y') }}</td>
                                <td class="text-end pe-4">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.teaching-templates.edit', $tpl) }}"
                                        class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width:32px;height:32px;" title="Chỉnh sửa chi tiết">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- Duplicate --}}
                                    <button type="button"
                                        class="btn btn-sm btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width:32px;height:32px;" title="Nhân bản"
                                        onclick="duplicateTemplate({{ $tpl->id }}, '{{ addslashes($tpl->name) }}')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                    {{-- Delete --}}
                                    <form action="{{ route('admin.teaching-templates.destroy', $tpl) }}" method="POST"
                                        class="d-inline-block" id="del-tpl-{{ $tpl->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width:32px;height:32px;" title="Xoá"
                                            onclick="confirmDeleteTemplate({{ $tpl->id }}, '{{ addslashes($tpl->name) }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-layer-group fa-3x text-secondary opacity-50"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Chưa có đề cương nào</h6>
                                        <p class="text-muted small mb-3">Tạo mẫu đầu tiên để tái sử dụng lịch giảng dạy cho nhiều lớp học</p>
                                        <a href="{{ route('admin.teaching-templates.create') }}" class="btn btn-primary rounded-pill px-4">
                                            <i class="fas fa-plus me-1"></i> Tạo ngay
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $templates->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    {{-- ====== MODAL IMPORT EXCEL ====== --}}
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 px-4 py-4"
                    style="background:linear-gradient(135deg,#1cc88a,#13855c);border-radius:1rem 1rem 0 0;">
                    <h5 class="modal-title fw-bold text-white">
                        <i class="fas fa-file-excel me-2"></i>Import mẫu từ Excel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="alert alert-info border-0 rounded-3 small mb-4" style="background:#e8f4fd;">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        File Excel phải có các cột: <strong>Tên buổi, Hạng mục, Người thực hiện, Cách thực hiện, Tài liệu, Thời gian (phút), Kiểm soát, Ghi chú</strong>.
                        <a href="{{ route('admin.teaching-templates.export-excel-template') }}"
                            class="fw-bold text-primary text-decoration-none ms-1" target="_blank">
                            <i class="fas fa-download me-1"></i>Tải file mẫu</a>.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tên đề cương <span class="text-danger">*</span></label>
                        <input type="text" id="importTplName" class="form-control" placeholder="VD: Quy trình lớp N3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Mô tả</label>
                        <input type="text" id="importTplDesc" class="form-control" placeholder="Mô tả ngắn gọn...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">File Excel <span class="text-danger">*</span></label>
                        <div class="upload-drop-zone" id="importDropZone"
                            onclick="document.getElementById('importFileInput').click()"
                            ondragover="event.preventDefault();this.classList.add('drag-over')"
                            ondragleave="this.classList.remove('drag-over')" ondrop="handleImportDrop(event)">
                            <i class="fas fa-file-excel fa-2x text-success mb-2 d-block"></i>
                            <div class="small text-muted">Kéo & thả hoặc <span class="text-success fw-bold">bấm để chọn file Excel</span></div>
                            <div class="text-muted mt-1" style="font-size:.72rem;">.xlsx, .xls — Tối đa 10MB</div>
                        </div>
                        <input type="file" id="importFileInput" accept=".xlsx,.xls" class="d-none"
                            onchange="handleImportFileSelect(this.files)">
                        <div id="importFilePreview" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 justify-content-between">
                    <div class="text-muted small"><i class="fas fa-shield-alt me-1"></i>Dữ liệu sẽ không ghi đè mẫu cũ</div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Huỷ</button>
                        <button type="button" class="btn btn-success rounded-pill px-4 fw-bold"
                            onclick="submitImportExcel()" id="btnImportSubmit">
                            <i class="fas fa-file-import me-1"></i> Import ngay
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .upload-drop-zone {
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .upload-drop-zone:hover, .upload-drop-zone.drag-over {
            background: #f0f4ff;
            border-color: #4e73df;
        }
        .file-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8f9fc;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: .82rem;
            margin-bottom: 6px;
        }
        .file-item .fi-name { flex: 1; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .file-item .fi-size { color: #adb5bd; white-space: nowrap; font-size: .75rem; }
        .file-item .fi-rm { background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; font-size: .8rem; }
    </style>

    <script>
        const CSRF = "{{ csrf_token() }}";
        const BASE_URL = "{{ url('admin/teaching-templates') }}";

        let importModal;
        let importFile = null;

        document.addEventListener('DOMContentLoaded', () => {
            importModal = new bootstrap.Modal(document.getElementById('importExcelModal'));
        });

        function openImportModal() {
            importFile = null;
            document.getElementById('importTplName').value = '';
            document.getElementById('importTplDesc').value = '';
            document.getElementById('importFileInput').value = '';
            document.getElementById('importFilePreview').innerHTML = '';
            importModal.show();
        }

        function handleImportDrop(e) {
            e.preventDefault();
            document.getElementById('importDropZone').classList.remove('drag-over');
            handleImportFileSelect(e.dataTransfer.files);
        }

        function handleImportFileSelect(files) {
            if (!files.length) return;
            importFile = files[0];
            document.getElementById('importFilePreview').innerHTML = `
                <div class="file-item">
                    <span><i class="fas fa-file-excel text-success"></i></span>
                    <span class="fi-name">${importFile.name}</span>
                    <span class="fi-size">${(importFile.size / 1024).toFixed(0)} KB</span>
                    <button class="fi-rm" onclick="importFile=null;document.getElementById('importFilePreview').innerHTML=''"><i class="fas fa-times"></i></button>
                </div>`;
        }

        async function submitImportExcel() {
            const name = document.getElementById('importTplName').value.trim();
            if (!name) { alert('Vui lòng nhập tên đề cương.'); return; }
            if (!importFile) { alert('Vui lòng chọn file Excel.'); return; }

            const btn = document.getElementById('btnImportSubmit');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang xử lý...';

            const fd = new FormData();
            fd.append('_token', CSRF);
            fd.append('name', name);
            fd.append('description', document.getElementById('importTplDesc').value);
            fd.append('file', importFile);

            try {
                const res = await fetch(`${BASE_URL}/import-excel`, { method: 'POST', body: fd });
                const json = await res.json().catch(() => ({}));
                if (res.ok && json.success) {
                    importModal.hide();
                    Swal.fire({
                        icon: 'success', title: 'Import thành công!',
                        text: `Đã tạo ${json.sessions_count} buổi dạy với ${json.items_count} hạng mục.`,
                        timer: 2000, showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Lỗi!', json.message || 'Không thể import file Excel.', 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-file-import me-1"></i> Import ngay';
                }
            } catch (e) {
                Swal.fire('Lỗi kết nối!', e.message, 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-file-import me-1"></i> Import ngay';
            }
        }

        async function duplicateTemplate(id, name) {
            const result = await Swal.fire({
                title: `Nhân bản đề cương?`,
                text: `"${name}" — sẽ copy toàn bộ buổi học và hạng mục.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4e73df',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Nhân bản',
                cancelButtonText: 'Huỷ'
            });
            if (!result.isConfirmed) return;

            const res = await fetch(`${BASE_URL}/${id}/duplicate`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            });
            if (res.ok) {
                Swal.fire({ icon: 'success', title: 'Đã nhân bản!', timer: 1500, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire('Lỗi!', 'Không thể nhân bản.', 'error');
            }
        }

        function confirmDeleteTemplate(id, name) {
            Swal.fire({
                title: 'Xoá đề cương?',
                html: `<strong>"${name}"</strong><br><small class="text-muted">Toàn bộ buổi học, hạng mục và file đính kèm sẽ bị xoá. Không thể hoàn tác.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Vâng, xoá!',
                cancelButtonText: 'Huỷ'
            }).then(result => {
                if (result.isConfirmed) document.getElementById('del-tpl-' + id).submit();
            });
        }
    </script>

@endsection

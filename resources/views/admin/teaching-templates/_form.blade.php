@extends('layouts.admin')
@section('title', $template ? 'Chỉnh sửa đề cương: ' . $template->name : 'Tạo mới đề cương')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">
                {{ $template ? 'Chỉnh sửa đề cương: ' . $template->name : 'Tạo mới đề cương' }}</h1>
            <p class="mb-0 text-muted small">
                {{ $template ? 'Quản lý thông tin chung và danh sách buổi dạy' : 'Tạo thông tin cơ bản trước khi thêm buổi dạy' }}
            </p>
        </div>
        <a href="{{ route('admin.teaching-templates.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="fas fa-exclamation-triangle me-2"></i>Vui lòng kiểm tra lại thông tin.
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Thông tin chung --}}
        <div class="col-12">
            <div class="tech-card h-100">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 15px 25px;">
                    <h5 class="fw-bold mb-0 text-white d-flex align-items-center">
                        <i class="fas fa-info-circle me-2 bg-white bg-opacity-25 rounded-circle p-2"
                            style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></i>
                        Thông tin chung
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form
                        action="{{ $template ? route('admin.teaching-templates.update', $template) : route('admin.teaching-templates.store') }}"
                        method="POST">
                        @csrf
                        @if ($template)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Tên đề cương <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $template->name ?? '') }}" placeholder="VD: Tiếng Nhật N5 - 20 buổi"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Mô tả</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Mô tả nội dung, mục tiêu của đề cương...">{{ old('description', $template->description ?? '') }}</textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill fw-bold py-2">
                                <i class="fas fa-save me-1"></i> {{ $template ? 'Cập nhật thông tin' : 'Tạo đề cương' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Danh sách buổi dạy (Chỉ hiện khi đã có template) --}}
        @if ($template)
            <div class="col-12">
                <div class="tech-card h-100">
                    <div class="tech-header d-flex justify-content-between align-items-center flex-wrap gap-3"
                        style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 15px 25px;">
                        <h5 class="fw-bold mb-0 text-white d-flex align-items-center">
                            <i class="fas fa-list me-2 bg-white bg-opacity-25 rounded-circle p-2"
                                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></i>
                            Chi tiết các buổi dạy
                        </h5>
                        <div class="d-flex gap-2">
                            @if ($template->teachingProgress)
                                <a href="{{ route('admin.teaching-progresses.edit', $template->teachingProgress->id) }}"
                                    class="btn btn-sm btn-outline-light text-white rounded-pill px-3 fw-bold"
                                    title="Xem tiến độ liên kết">
                                    <i class="fas fa-tasks me-1"></i> Tiến độ
                                </a>
                            @endif
                            <button class="btn btn-sm btn-light text-success rounded-pill px-3 fw-bold"
                                onclick="openAddSessionModal({{ $template->id }})">
                                <i class="fas fa-plus me-1"></i> Thêm buổi học
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 250px;">Buổi học</th>
                                        <th>Hạng mục dạy</th>
                                        <th style="width: 120px;">Người thực hiện</th>
                                        <th style="width: 200px;">Cách thực hiện</th>
                                        <th style="width: 200px;">Tài liệu sử dụng</th>
                                        <th style="width: 100px;" class="text-center">Thời gian</th>
                                        <th style="width: 200px;">Kiểm soát</th>
                                        <th style="width: 200px;">Ghi chú</th>
                                        <th style="width: 100px;" class="text-center">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $allItems = [];
                                        $sessionDurations = [];
                                        foreach ($template->sessions as $session) {
                                            $totalDuration = 0;
                                            foreach ($session->items as $item) {
                                                $allItems[] = [
                                                    'session' => $session,
                                                    'item' => $item
                                                ];
                                                $totalDuration += $item->duration_minutes ?? 0;
                                            }
                                            $sessionDurations[$session->id] = $totalDuration;
                                            // If session has no items, still add a placeholder row
                                            if ($session->items->count() === 0) {
                                                $allItems[] = [
                                                    'session' => $session,
                                                    'item' => null
                                                ];
                                            }
                                        }
                                        $sessionRowspans = [];
                                        $currentSessionId = null;
                                        $sessionItemCount = 0;
                                        foreach ($allItems as $data) {
                                            if ($data['session']->id !== $currentSessionId) {
                                                if ($currentSessionId !== null) {
                                                    $sessionRowspans[$currentSessionId] = $sessionItemCount;
                                                }
                                                $currentSessionId = $data['session']->id;
                                                $sessionItemCount = 0;
                                            }
                                            $sessionItemCount++;
                                        }
                                        if ($currentSessionId !== null) {
                                            $sessionRowspans[$currentSessionId] = $sessionItemCount;
                                        }
                                        $sessionRowCounter = [];
                                    @endphp
                                    @forelse($allItems as $index => $data)
                                        @php
                                            $session = $data['session'];
                                            $item = $data['item'];
                                            if (!isset($sessionRowCounter[$session->id])) {
                                                $sessionRowCounter[$session->id] = 0;
                                            }
                                            $isFirstRow = ($sessionRowCounter[$session->id] === 0);
                                            $sessionRowCounter[$session->id]++;
                                        @endphp
                                        <tr>
                                            @if ($isFirstRow)
                                                <td class="align-middle fw-bold bg-white" rowspan="{{ $sessionRowspans[$session->id] }}">
                                                    <div>{{ $session->title }}</div>
                                                    @if (isset($sessionDurations[$session->id]) && $sessionDurations[$session->id] > 0)
                                                        <div class="mt-2">
                                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.85rem;">
                                                                <i class="fas fa-clock me-1"></i>{{ $sessionDurations[$session->id] }}p
                                                            </span>
                                                        </div>
                                                    @endif
                                                </td>
                                            @endif
                                            @if ($item)
                                                <td class="align-middle">
                                                    <div class="d-flex flex-column gap-2">
                                                        <div class="fw-bold small">{{ $item->title }}</div>
                                                        <div class="d-flex gap-1">
                                                            <button class="btn btn-xs btn-outline-primary rounded-circle"
                                                                style="width:24px;height:24px;padding:0;font-size:.6rem;"
                                                                onclick='openEditItemModal({!! json_encode([
                                                                    'tplId' => $template->id,
                                                                    'sessionId' => $session->id,
                                                                    'id' => $item->id,
                                                                    'title' => $item->title,
                                                                    'performer' => $item->performer,
                                                                    'content' => $item->content,
                                                                    'materials' => $item->materials,
                                                                    'durationMinutes' => $item->duration_minutes,
                                                                    'control' => $item->control,
                                                                    'notes' => $item->notes,
                                                                    'attachments' => $item->attachments_list,
                                                                ]) !!})'
                                                                title="Sửa">
                                                                <i class="fas fa-pen"></i>
                                                            </button>
                                                            <button class="btn btn-xs btn-outline-info rounded-circle"
                                                                style="width:24px;height:24px;padding:0;font-size:.6rem;"
                                                                onclick="duplicateItem({{ $template->id }}, {{ $item->id }})"
                                                                title="Nhân bản">
                                                                <i class="fas fa-copy"></i>
                                                            </button>
                                                            <button class="btn btn-xs btn-outline-danger rounded-circle"
                                                                style="width:24px;height:24px;padding:0;font-size:.6rem;"
                                                                onclick="deleteItem({{ $template->id }}, {{ $item->id }})"
                                                                title="Xoá">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle small">
                                                    @if ($item->performer)
                                                        <span class="text-primary"><i class="fas fa-user-circle me-1"></i>{{ $item->performer }}</span>
                                                    @else
                                                        <span class="text-muted fst-italic">—</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle small">
                                                    @if ($item->content)
                                                        <div>{!! nl2br(e($item->content)) !!}</div>
                                                    @else
                                                        <span class="text-muted fst-italic">—</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle small">
                                                    @if ($item->materials)
                                                        <div>{!! nl2br(e($item->materials)) !!}</div>
                                                    @else
                                                        <span class="text-muted fst-italic">—</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle text-center">
                                                    @if ($item->duration_minutes)
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">
                                                            <i class="fas fa-clock me-1"></i> {{ $item->duration_minutes }}p
                                                        </span>
                                                    @else
                                                        <span class="text-muted small fst-italic">—</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle small">
                                                    @if ($item->control)
                                                        <div>{!! nl2br(e($item->control)) !!}</div>
                                                    @else
                                                        <span class="text-muted fst-italic">—</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle small">
                                                    @if ($item->notes)
                                                        <div>{!! nl2br(e($item->notes)) !!}</div>
                                                    @else
                                                        <span class="text-muted fst-italic">—</span>
                                                    @endif
                                                </td>
                                            @else
                                                <td class="align-middle">
                                                    <button class="btn btn-link btn-xs text-primary text-decoration-none"
                                                        onclick="openAddItemModal({{ $template->id }}, {{ $session->id }})">
                                                        <i class="fas fa-plus me-1"></i> Thêm hạng mục đầu tiên
                                                    </button>
                                                </td>
                                                <td class="align-middle small"><span class="text-muted fst-italic">—</span></td>
                                                <td class="align-middle small"><span class="text-muted fst-italic">—</span></td>
                                                <td class="align-middle small"><span class="text-muted fst-italic">—</span></td>
                                                <td class="align-middle text-center"><span class="text-muted small fst-italic">—</span></td>
                                                <td class="align-middle small"><span class="text-muted fst-italic">—</span></td>
                                                <td class="align-middle small"><span class="text-muted fst-italic">—</span></td>
                                            @endif
                                            @if ($isFirstRow)
                                                <td class="text-center align-middle" rowspan="{{ $sessionRowspans[$session->id] }}">
                                                    <div class="d-flex gap-1 justify-content-center">
                                                        <button class="btn btn-sm btn-outline-primary rounded-circle"
                                                            style="width: 30px; height: 30px; padding: 0; pointer-events: auto !important; position: relative; z-index: 100;"
                                                            onclick="openEditSessionModal({{ $template->id }}, {{ $session->id }}, {{ json_encode($session->title) }})"
                                                            title="Sửa">
                                                            <i class="fas fa-pen"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger rounded-circle"
                                                            style="width: 30px; height: 30px; padding: 0; pointer-events: auto !important; position: relative; z-index: 100;"
                                                            onclick="deleteSession({{ $template->id }}, {{ $session->id }}, {{ json_encode($session->title) }})"
                                                            title="Xoá">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <div class="text-muted mb-2"><i class="fas fa-info-circle me-1"></i> Chưa có
                                                    buổi học nào</div>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-2"
                                                    onclick="openAddSessionModal({{ $template->id }})">
                                                    <i class="fas fa-plus me-1"></i> Thêm buổi học đầu tiên
                                                </button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if ($template)
        {{-- ====== MODAL THÊM / SỬA SESSION (BUỔI) ====== --}}
        <div class="modal fade" id="sessionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header border-0 px-4 py-4"
                        style="background:linear-gradient(135deg,#4e73df,#224abe);border-radius:1rem 1rem 0 0;">
                        <h5 class="modal-title fw-bold text-white" id="sessionModalTitle"><i
                                class="fas fa-calendar-plus me-2"></i>Thêm buổi dạy mới</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <input type="hidden" id="sessionTplId">
                        <input type="hidden" id="sessionId">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Tên buổi dạy <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="sessionTitle" class="form-control"
                                placeholder="VD: Buổi 1, Buổi 2...">
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Huỷ</button>
                        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold"
                            onclick="submitSession()">
                            <i class="fas fa-save me-1"></i> Lưu
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ====== MODAL THÊM / SỬA HẠNG MỤC (ITEM) ====== --}}
        <div class="modal fade" id="itemModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header border-0 px-4 py-4"
                        style="background:linear-gradient(135deg,#1cc88a,#13855c);border-radius:1rem 1rem 0 0;">
                        <h5 class="modal-title fw-bold text-white" id="itemModalTitle"><i
                                class="fas fa-book-open me-2"></i>Thêm hạng mục dạy</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <input type="hidden" id="itemTplId">
                        <input type="hidden" id="itemSessionId">
                        <input type="hidden" id="itemId">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tên hạng mục dạy <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="itemTitle" class="form-control"
                                    placeholder="VD: Khởi động, Kiểm tra bài cũ...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Thời gian (phút)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fas fa-clock"></i></span>
                                    <input type="number" id="itemDuration" class="form-control"
                                        placeholder="60, 90...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Người thực hiện</label>
                                <input type="text" id="itemPerformer" class="form-control"
                                    placeholder="VD: Giáo viên, Học sinh...">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Cách thực hiện</label>
                                <textarea id="itemContent" class="form-control" rows="3" placeholder="Mô tả chi tiết cách thực hiện..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tài liệu sử dụng</label>
                                <input type="text" id="itemMaterials" class="form-control"
                                    placeholder="VD: Sách giáo khoa, Flashcard, Video Unit 3...">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kiểm soát</label>
                                <input type="text" id="itemControl" class="form-control"
                                    placeholder="Nội dung kiểm soát...">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Ghi chú</label>
                                <textarea id="itemNotes" class="form-control" rows="2" placeholder="Ghi chú thêm..."></textarea>
                            </div>

                            {{-- File đính kèm --}}
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tài liệu đính kèm</label>

                                {{-- Existing attachments (edit mode) --}}
                                <div id="existingItemAttachments" class="mb-2 d-none">
                                    <div class="small text-muted fw-bold mb-1">File hiện có:</div>
                                    <div id="existingItemAttachmentsList"></div>
                                </div>

                                {{-- Upload dropzone --}}
                                <div class="upload-drop-zone" id="itemDropZone"
                                    onclick="document.getElementById('itemFileInput').click()"
                                    ondragover="event.preventDefault();this.classList.add('drag-over')"
                                    ondragleave="this.classList.remove('drag-over')" ondrop="handleItemDrop(event)">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
                                    <div class="small text-muted">Kéo & thả hoặc <span class="text-primary fw-bold">bấm để
                                            chọn</span></div>
                                    <div class="text-muted mt-1" style="font-size:.72rem;">PDF, Word, Excel, ảnh... tối đa
                                        20MB</div>
                                </div>
                                <input type="file" id="itemFileInput" multiple class="d-none"
                                    onchange="handleItemFileSelect(this.files)">
                                <div id="newItemFilesList" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Huỷ</button>
                        <button type="button" class="btn btn-success rounded-pill px-4 fw-bold" onclick="submitItem()"
                            id="btnSaveItem">
                            <i class="fas fa-save me-1"></i> Lưu hạng mục
                        </button>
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

            .upload-drop-zone:hover,
            .upload-drop-zone.drag-over {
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

            .file-item .fi-icon {
                color: #4e73df;
                width: 18px;
                text-align: center;
            }

            .file-item .fi-name {
                flex: 1;
                font-weight: 600;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .file-item .fi-size {
                color: #adb5bd;
                white-space: nowrap;
                font-size: .75rem;
            }

            .file-item .fi-rm {
                background: none;
                border: none;
                color: #dc3545;
                cursor: pointer;
                padding: 0;
                font-size: .8rem;
            }

            .btn-xs {
                padding: 0 !important;
            }

            .cursor-pointer {
                cursor: pointer;
            }

            .transition-transform {
                transition: transform 0.3s ease;
            }

            [aria-expanded="true"] .transition-transform {
                transform: rotate(180deg);
            }
        </style>

        <script>
            const CSRF = "{{ csrf_token() }}";
            const BASE_URL = "{{ url('admin/teaching-templates') }}";

            let sessionModal, itemModal;
            let pendingItemFiles = [];
            let removingPaths = [];
            let editingItemData = null;

            document.addEventListener('DOMContentLoaded', () => {
                sessionModal = new bootstrap.Modal(document.getElementById('sessionModal'));
                itemModal = new bootstrap.Modal(document.getElementById('itemModal'));
            });

            // ─── SESSION MANAGEMENT ─────────────────────────────────────
            function openAddSessionModal(tplId) {
                document.getElementById('sessionModalTitle').innerHTML =
                    '<i class="fas fa-calendar-plus me-2"></i>Thêm buổi dạy mới';
                document.getElementById('sessionTplId').value = tplId;
                document.getElementById('sessionId').value = '';
                document.getElementById('sessionTitle').value = '';
                sessionModal.show();
            }

            function openEditSessionModal(tplId, sessionId, title) {
                document.getElementById('sessionModalTitle').innerHTML = '<i class="fas fa-pen me-2"></i>Sửa tên buổi dạy';
                document.getElementById('sessionTplId').value = tplId;
                document.getElementById('sessionId').value = sessionId;
                document.getElementById('sessionTitle').value = title;
                sessionModal.show();
            }

            async function submitSession() {
                const tplId = document.getElementById('sessionTplId').value;
                const sessionId = document.getElementById('sessionId').value;
                const title = document.getElementById('sessionTitle').value.trim();

                if (!title) return Swal.fire('Cảnh báo', 'Vui lòng nhập tên buổi dạy.', 'warning');

                const isEdit = !!sessionId;
                const url = isEdit ? `${BASE_URL}/${tplId}/sessions/${sessionId}` : `${BASE_URL}/${tplId}/sessions`;

                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        _method: isEdit ? 'PUT' : 'POST',
                        title
                    })
                });

                if (res.ok) location.reload();
                else Swal.fire('Lỗi', 'Lỗi khi lưu buổi dạy.', 'error');
            }

            function deleteSession(tplId, sessionId, title) {
                Swal.fire({
                    title: 'Xoá buổi dạy?',
                    html: `Bạn có chắc muốn xoá buổi <strong>"${title}"</strong>?<br><small class="text-muted">Tất cả hạng mục bên trong cũng sẽ bị xoá.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Vâng, xoá!',
                    cancelButtonText: 'Huỷ'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        const res = await fetch(`${BASE_URL}/${tplId}/sessions/${sessionId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                _method: 'DELETE'
                            })
                        });
                        if (res.ok) location.reload();
                        else Swal.fire('Lỗi', 'Lỗi khi xoá buổi dạy.', 'error');
                    }
                });
            }

            // ─── THÊM / SỬA HẠNG MỤC (ITEM) ───────────────────────────────────────
            function openAddItemModal(tplId, sessionId) {
                resetItemModal();
                document.getElementById('itemModalTitle').innerHTML =
                    '<i class="fas fa-plus-circle me-2"></i>Thêm hạng mục dạy';
                document.getElementById('itemTplId').value = tplId;
                document.getElementById('itemSessionId').value = sessionId;
                itemModal.show();
            }

            function openEditItemModal(data) {
                resetItemModal();
                editingItemData = data;
                document.getElementById('itemModalTitle').innerHTML = '<i class="fas fa-pen me-2"></i>Sửa hạng mục dạy';
                document.getElementById('itemTplId').value = data.tplId;
                document.getElementById('itemSessionId').value = data.sessionId;
                document.getElementById('itemId').value = data.id;
                document.getElementById('itemTitle').value = data.title || '';
                document.getElementById('itemPerformer').value = data.performer || '';
                document.getElementById('itemContent').value = data.content || '';
                document.getElementById('itemMaterials').value = data.materials || '';
                document.getElementById('itemDuration').value = data.durationMinutes || '';
                document.getElementById('itemControl').value = data.control || '';
                document.getElementById('itemNotes').value = data.notes || '';

                if (data.attachments && data.attachments.length > 0) {
                    document.getElementById('existingItemAttachments').classList.remove('d-none');
                    renderExistingItemFiles(data.attachments, data.tplId, data.id);
                }
                itemModal.show();
            }

            function renderExistingItemFiles(list, tplId, itemId) {
                const el = document.getElementById('existingItemAttachmentsList');
                el.innerHTML = '';
                list.filter(a => !removingPaths.includes(a.path)).forEach(a => {
                    const icon = getFileIcon(a.original_name);
                    const div = document.createElement('div');
                    div.className = 'file-item';
                    div.innerHTML = `
                    <span class="fi-icon"><i class="fas ${icon}"></i></span>
                    <a href="${BASE_URL}/${tplId}/items/${itemId}/file?path=${encodeURIComponent(a.path)}"
                       target="_blank" class="fi-name text-decoration-none text-dark">${a.original_name}</a>
                    <span class="fi-size">${formatSize(a.size)}</span>
                    <button type="button" class="fi-rm" onclick="removeExistingItemFile('${a.path}', ${tplId}, ${itemId})" title="Xoá file này">
                        <i class="fas fa-times"></i>
                    </button>`;
                    el.appendChild(div);
                });
            }

            function removeExistingItemFile(path, tplId, itemId) {
                removingPaths.push(path);
                if (editingItemData) renderExistingItemFiles(editingItemData.attachments, tplId, itemId);
            }

            function resetItemModal() {
                document.getElementById('itemId').value = '';
                document.getElementById('itemSessionId').value = '';
                document.getElementById('itemTitle').value = '';
                document.getElementById('itemPerformer').value = '';
                document.getElementById('itemContent').value = '';
                document.getElementById('itemMaterials').value = '';
                document.getElementById('itemDuration').value = '';
                document.getElementById('itemControl').value = '';
                document.getElementById('itemNotes').value = '';
                document.getElementById('existingItemAttachments').classList.add('d-none');
                document.getElementById('existingItemAttachmentsList').innerHTML = '';
                document.getElementById('newItemFilesList').innerHTML = '';
                document.getElementById('itemFileInput').value = '';
                document.getElementById('btnSaveItem').disabled = false;
                document.getElementById('btnSaveItem').innerHTML = '<i class="fas fa-save me-1"></i> Lưu hạng mục';
                pendingItemFiles = [];
                removingPaths = [];
                editingItemData = null;
            }

            // ─── File upload helpers ──────────────────────────────────────
            function handleItemDrop(e) {
                e.preventDefault();
                document.getElementById('itemDropZone').classList.remove('drag-over');
                handleItemFileSelect(e.dataTransfer.files);
            }

            function handleItemFileSelect(files) {
                Array.from(files).forEach(f => pendingItemFiles.push(f));
                renderNewItemFiles();
            }

            function renderNewItemFiles() {
                const el = document.getElementById('newItemFilesList');
                el.innerHTML = '';
                pendingItemFiles.forEach((f, idx) => {
                    const div = document.createElement('div');
                    div.className = 'file-item';
                    div.innerHTML =
                        `
                    <span class="fi-icon"><i class="fas ${getFileIcon(f.name)}"></i></span>
                    <span class="fi-name">${f.name}</span>
                    <span class="fi-size">${formatSize(f.size)}</span>
                    <button type="button" class="fi-rm" onclick="removePendingItemFile(${idx})"><i class="fas fa-times"></i></button>`;
                    el.appendChild(div);
                });
            }

            function removePendingItemFile(idx) {
                pendingItemFiles.splice(idx, 1);
                renderNewItemFiles();
            }

            // ─── SUBMIT ITEM (FormData - multipart) ──────────────────────
            async function submitItem() {
                const tplId = document.getElementById('itemTplId').value;
                const sessionId = document.getElementById('itemSessionId').value;
                const itemId = document.getElementById('itemId').value;
                const title = document.getElementById('itemTitle').value.trim();

                if (!title) {
                    Swal.fire('Cảnh báo', 'Vui lòng nhập tên hạng mục.', 'warning');
                    return;
                }

                const btn = document.getElementById('btnSaveItem');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

                const fd = new FormData();
                fd.append('_token', CSRF);
                fd.append('teaching_template_session_id', sessionId);
                fd.append('title', title);
                fd.append('performer', document.getElementById('itemPerformer').value);
                fd.append('content', document.getElementById('itemContent').value);
                fd.append('materials', document.getElementById('itemMaterials').value);
                fd.append('duration_minutes', document.getElementById('itemDuration').value);
                fd.append('control', document.getElementById('itemControl').value);
                fd.append('notes', document.getElementById('itemNotes').value);

                const isEdit = !!itemId;
                if (isEdit) {
                    fd.append('_method', 'PUT');
                    removingPaths.forEach(p => fd.append('remove_paths[]', p));
                    pendingItemFiles.forEach(f => fd.append('new_attachments[]', f));
                } else {
                    pendingItemFiles.forEach(f => fd.append('attachments[]', f));
                }

                const url = isEdit ? `${BASE_URL}/${tplId}/items/${itemId}` : `${BASE_URL}/${tplId}/items`;

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        body: fd
                    });
                    if (res.ok) {
                        location.reload();
                    } else {
                        const j = await res.json().catch(() => ({}));
                        Swal.fire('Lỗi', j.message || 'Không thể lưu.', 'error');
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-save me-1"></i> Lưu hạng mục';
                    }
                } catch (e) {
                    Swal.fire('Lỗi', 'Lỗi kết nối: ' + e.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-save me-1"></i> Lưu hạng mục';
                }
            }

            // ─── XOÁ HẠNG MỤC ────────────────────────────────────────────────
            function deleteItem(tplId, itemId) {
                Swal.fire({
                    title: 'Xoá hạng mục này?',
                    text: 'File đính kèm cũng sẽ bị xoá.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Vâng, xoá!',
                    cancelButtonText: 'Huỷ'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        const res = await fetch(`${BASE_URL}/${tplId}/items/${itemId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                _method: 'DELETE'
                            }),
                        });
                        if (res.ok) location.reload();
                        else Swal.fire('Lỗi', 'Không thể xoá.', 'error');
                    }
                });
            }

            // ─── NHÂN BẢN HẠNG MỤC ───────────────────────────────────────────
            function duplicateItem(tplId, itemId) {
                Swal.fire({
                    title: 'Nhân bản hạng mục?',
                    text: 'Tạo một bản sao của hạng mục học này (bao gồm cả file đính kèm)?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4e73df',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Nhân bản',
                    cancelButtonText: 'Huỷ'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        const res = await fetch(`${BASE_URL}/${tplId}/items/${itemId}/duplicate`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                        });
                        if (res.ok) location.reload();
                        else Swal.fire('Lỗi', 'Không thể nhân bản hạng mục.', 'error');
                    }
                });
            }

            // ─── Helpers ─────────────────────────────────────────────────
            function getFileIcon(name) {
                const ext = (name || '').split('.').pop().toLowerCase();
                if (['pdf'].includes(ext)) return 'fa-file-pdf text-danger';
                if (['doc', 'docx'].includes(ext)) return 'fa-file-word text-primary';
                if (['xls', 'xlsx', 'csv'].includes(ext)) return 'fa-file-excel text-success';
                if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) return 'fa-file-image text-warning';
                if (['zip', 'rar', '7z'].includes(ext)) return 'fa-file-archive text-secondary';
                if (['mp4', 'mov', 'avi'].includes(ext)) return 'fa-file-video text-info';
                return 'fa-file text-muted';
            }

            function formatSize(bytes) {
                if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
                if (bytes >= 1024) return (bytes / 1024).toFixed(0) + ' KB';
                return bytes + ' B';
            }
        </script>
    @endif

@endsection

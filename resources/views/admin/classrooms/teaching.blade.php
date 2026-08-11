@extends('layouts.admin')

@section('title', 'Tiến độ giảng dạy – ' . $classroom->name)

@section('content')

    @php
        $prevMonth = $currentMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');
        $startDow = $currentMonth->dayOfWeek; // 0=CN,1=T2...6=T7
        $daysCount = $currentMonth->daysInMonth;
        $totalCells = ceil(($startDow + $daysCount) / 7) * 7;
        $today = now()->format('Y-m-d');
        $dayNames = ['CN', 'T.2', 'T.3', 'T.4', 'T.5', 'T.6', 'T.7'];
    @endphp

    {{-- Page header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">
                <span class="badge me-2 px-3 py-1"
                    style="background:#4e73df;font-size:1rem;border-radius:10px;">{{ $classroom->code }}</span>
                Tiến độ giảng dạy
            </h1>
            <p class="mb-0 text-muted small">
                <i class="fas fa-chalkboard-teacher me-1"></i>{{ $classroom->name }}
                &bull; <i class="fas fa-user-tie me-1"></i>{{ $classroom->teacher->name ?? '—' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.teaching-progresses.index') }}" class="btn btn-outline-primary rounded-pill px-3"
                title="Quản lý tiến độ giảng dạy">
                <i class="fas fa-tasks me-1"></i> Quản lý tiến độ
            </a>
            @if ($progresses->isNotEmpty())
                <button class="btn btn-success rounded-pill px-3 fw-bold" onclick="openApplyModal()">
                    <i class="fas fa-magic me-1"></i> Áp dụng tiến độ
                </button>
            @endif
            <button class="btn btn-danger rounded-pill px-3 fw-bold" onclick="deleteAllSessions()">
                <i class="fas fa-trash-alt me-1"></i> Xóa lịch
            </button>
            <a href="{{ route('admin.classrooms.show', $classroom) }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Chi tiết lớp
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ===== CALENDAR CARD ===== --}}
    <div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">

        {{-- Header điều hướng tháng --}}
        <div class="tech-header" style="background: linear-gradient(135deg, #8234c2 0%, #ab23e0 100%); padding: 20px 25px;">
            <a href="{{ route('admin.classrooms.teaching.index', [$classroom, 'month' => $prevMonth]) }}"
                class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                style="width:38px;height:38px;" title="Tháng trước">
                <i class="fas fa-chevron-left text-secondary"></i>
            </a>

            <div class="text-center">
                <div class="fw-bold fs-5">Tháng {{ $currentMonth->format('m') }} / {{ $currentMonth->format('Y') }}</div>
                <div class="text-warning small">{{ $sessions->sum(fn($g) => $g->count()) }} buổi dạy trong tháng</div>
            </div>

            <a href="{{ route('admin.classrooms.teaching.index', [$classroom, 'month' => $nextMonth]) }}"
                class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                style="width:38px;height:38px;" title="Tháng sau">
                <i class="fas fa-chevron-right text-secondary"></i>
            </a>
        </div>

        <div class="card-body p-3 p-md-4" style="overflow-x:auto;">

            {{-- Tên ngày --}}
            <div class="teaching-grid mb-2">
                @foreach ($dayNames as $d)
                    <div class="day-name {{ $d === 'CN' ? 'text-danger' : 'text-secondary' }}">{{ $d }}</div>
                @endforeach
            </div>

            {{-- Grid ngày --}}
            <div class="teaching-grid">
                @for ($i = 0; $i < $totalCells; $i++)
                    @if ($i < $startDow || $i >= $startDow + $daysCount)
                        {{-- Ô trống --}}
                        <div class="teaching-cell empty"></div>
                    @else
                        @php
                            $day = $i - $startDow + 1;
                            $dateStr = $currentMonth->copy()->setDay($day)->format('Y-m-d');
                            $daySessions = $sessions->get($dateStr, collect());
                            $isToday = $dateStr === $today;
                            $isSunday = $i % 7 === 0;
                        @endphp
                        <div class="teaching-cell {{ $isToday ? 'is-today' : '' }} {{ $isSunday ? 'is-sunday' : '' }}"
                            data-date="{{ $dateStr }}" onclick="openAddModal('{{ $dateStr }}')"
                            title="Bấm để thêm buổi dạy ngày {{ \Carbon\Carbon::parse($dateStr)->format('d/m/Y') }}">

                            {{-- Số ngày --}}
                            <div class="cell-day-number {{ $isToday ? 'today-badge' : '' }}">{{ $day }}</div>

                            {{-- Danh sách buổi dạy --}}
                            @foreach ($daySessions as $sess)
                                <div class="session-chip"
                                    onclick="event.stopPropagation(); openViewModal({{ $sess->id }})">
                                    <div class="session-chip-title">
                                        <div class="fw-bold">{{ $sess->session_name }} - {{ $sess->title }}</div>
                                    </div>
                                </div>
                            @endforeach

                            {{-- Nút thêm luôn hiện khi hover --}}
                            <div class="cell-add-hint">
                                <i class="fas fa-plus-circle text-primary"></i>
                            </div>
                        </div>
                    @endif
                @endfor
            </div>
        </div>
    </div>

    {{-- ====== SESSION DATA (JSON cho JS) ====== --}}
    @php
        $sessionsJson = $sessions
            ->flatten()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'session_date' => $s->session_date->format('Y-m-d'),
                    'session_name' => $s->session_name,
                    'title' => $s->title,
                    'progress_content' => $s->progress_content,
                    'practice_exercises' => $s->practice_exercises,
                    'performer' => $s->performer,
                    'sort_order' => $s->sort_order,
                    'recorder' => $s->recorder?->name,
                    'updated_at' => $s->updated_at?->format('d/m/Y H:i'),
                ];
            })
            ->values();
    @endphp
    <script>
        const SESSIONS_DATA = @json($sessionsJson);
        const CLASSROOM_ID = {{ $classroom->id }};
        const STORE_URL = "{{ route('admin.classrooms.teaching.store', $classroom) }}";
        const UPDATE_URL_TPL = "{{ url('admin/classrooms/' . $classroom->id . '/teaching') }}";
        const DESTROY_URL_TPL = UPDATE_URL_TPL;
        const DESTROY_ALL_URL = "{{ route('admin.classrooms.teaching.destroy-all', $classroom) }}";
        const CSRF = "{{ csrf_token() }}";
        const FILE_URL_TPL = "{{ url('admin/classrooms/' . $classroom->id . '/teaching') }}";
    </script>

    {{-- ====== MODAL THÊM / SỬA BUỔI DẠY ====== --}}
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
                <div class="modal-header border-0 px-4 py-4"
                    style="background:linear-gradient(135deg,#4e73df 0%,#224abe 100%);border-radius:16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-white d-flex align-items-center gap-2">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span id="modalTitle">Thêm buổi dạy</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4" style="background:#f8f9fc;">
                    <div class="session-info-card bg-white p-3 rounded-4 shadow-sm mb-4 border">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Ngày dạy <span class="text-danger">*</span></label>
                                <input type="date" id="inp-date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tên buổi</label>
                                <input type="text" id="inp-session-name" class="form-control" placeholder="VD: Buổi 1">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tên bài học <span class="text-danger">*</span></label>
                                <input type="text" id="inp-title" class="form-control" placeholder="VD: Giới thiệu bản thân">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tiến độ giảng dạy</label>
                                <textarea id="inp-progress-content" class="form-control" rows="3" placeholder="Nội dung giảng dạy..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Bài tập thực hành</label>
                                <textarea id="inp-practice-exercises" class="form-control" rows="2" placeholder="Bài tập về nhà..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Phụ trách</label>
                                <input type="text" id="inp-performer" class="form-control" placeholder="Tên giáo viên">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Thứ tự</label>
                                <input type="number" id="inp-sort-order" class="form-control" placeholder="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 justify-content-between">
                    <button type="button" id="btnDeleteSession" class="btn btn-outline-danger rounded-pill px-4 d-none"
                        onclick="deleteSession()">
                        <i class="fas fa-trash me-1"></i> Xoá
                    </button>
                    <div class="d-flex gap-2 ms-auto">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Huỷ</button>
                        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold"
                            onclick="saveSessionInfo()">
                            <i class="fas fa-save me-1"></i> Lưu
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    {{-- ====== MODAL ÁP DỤNG TIẾN ĐỘ ====== --}}
    <div class="modal fade" id="applyTemplateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
                <div class="modal-header border-0 px-4 py-4"
                    style="background:linear-gradient(135deg,#1cc88a 0%,#13855c 100%);border-radius:16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-white">
                        <i class="fas fa-magic me-2"></i> Áp dụng tiến độ giảng dạy
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Chọn tiến độ <span
                                class="text-danger">*</span></label>
                        <select id="applyTplId" class="form-select" onchange="previewTemplate()">
                            <option value="">— Chọn tiến độ —</option>
                            @foreach ($progresses as $prog)
                                <option value="{{ $prog->id }}" data-count="{{ $prog->sessions_count }}">
                                    {{ $prog->content }} ({{ $prog->sessions_count }} buổi)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Ngày bắt đầu (Buổi 1) <span
                                class="text-danger">*</span></label>
                        <input type="date" id="applyStartDate" class="form-control"
                            value="{{ now()->toDateString() }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Số buổi mỗi ngày <span
                                class="text-danger">*</span></label>
                        <select id="applySessionsPerDay" class="form-select">
                            <option value="1">1 buổi/ngày</option>
                            <option value="2">2 buổi/ngày</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="applyOverwrite">
                            <label class="form-check-label small" for="applyOverwrite">
                                Ghi đè nếu buổi đã tồn tại trong ngày đó
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="alert alert-info border-0 py-2" style="background:#e8f4fd;">
                            <i class="fas fa-info-circle me-1 text-primary"></i>
                            <span class="small">Tiến độ sẽ được áp dụng vào các ngày trong tuần (Thứ 2 - Thứ 6), bỏ qua Chủ Nhật và Thứ 7.</span>
                        </div>
                    </div>
                    <div id="tplPreview" class="alert alert-info d-none border-0 py-2" style="background:#e8f4fd;">
                        <i class="fas fa-info-circle me-1 text-primary"></i>
                        <span id="tplPreviewText" class="small"></span>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 justify-content-between">
                    <a href="{{ route('admin.teaching-progresses.index') }}"
                        class="btn btn-outline-secondary btn-sm rounded-pill" target="_blank">
                        <i class="fas fa-tasks me-1"></i> Quản lý tiến độ
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Huỷ</button>
                        <button type="button" class="btn btn-success rounded-pill px-4 fw-bold" id="btnApply"
                            onclick="submitApplyTemplate()">
                            <i class="fas fa-check-circle me-1"></i> Xác nhận áp dụng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ====== STYLE ====== --}}
    <style>
        .teaching-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            min-width: 700px;
        }

        .day-name {
            text-align: center;
            font-weight: 700;
            font-size: .8rem;
            text-transform: uppercase;
            padding-bottom: 6px;
            letter-spacing: .04em;
        }

        .teaching-cell {
            background: #fff;
            border: 1.5px solid #e9ecef;
            border-radius: 10px;
            min-height: 110px;
            padding: 8px;
            position: relative;
            cursor: pointer;
            transition: border-color .15s, box-shadow .15s, transform .1s;
            overflow: hidden;
        }

        .teaching-cell:hover {
            border-color: #4e73df;
            box-shadow: 0 4px 16px rgba(78, 115, 223, .15);
            transform: translateY(-1px);
        }

        .teaching-cell.empty {
            background: transparent;
            border-color: transparent;
            cursor: default;
            pointer-events: none;
        }

        .teaching-cell.is-today {
            border-color: #4e73df;
            background: #f0f4ff;
        }

        .teaching-cell.is-sunday .cell-day-number {
            color: #dc3545;
        }

        .cell-day-number {
            font-weight: 700;
            font-size: .88rem;
            color: #495057;
            margin-bottom: 5px;
        }

        .today-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #4e73df;
            color: #fff !important;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            font-size: .82rem;
        }

        .session-chip {
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: #fff;
            border-radius: 6px;
            padding: 6px 8px;
            font-size: .72rem;
            font-weight: 600;
            margin-bottom: 4px;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            max-width: 100%;
            overflow: hidden;
        }

        .session-chip:hover {
            opacity: .85;
            transform: translateX(2px);
        }

        .session-chip-title {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
        }

        .cell-add-hint {
            position: absolute;
            bottom: 5px;
            right: 7px;
            opacity: 0;
            transition: opacity .2s;
            font-size: .85rem;
        }

        .teaching-cell:hover .cell-add-hint {
            opacity: 1;
        }

        /* Upload Drop Zone */
        .upload-drop-zone {
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 20px;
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

        .file-item .file-icon {
            color: #4e73df;
            width: 18px;
            text-align: center;
        }

        .file-item .file-name {
            flex: 1;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .file-item .file-size {
            color: #adb5bd;
            white-space: nowrap;
        }

        .file-item .btn-remove {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 0;
            font-size: .8rem;
        }

        .file-item .btn-remove:hover {
            color: #b02a37;
        }
    </style>

    {{-- ====== JAVASCRIPT ====== --}}
@section('scripts')
    <script>
        let currentModal = null;
        let pendingFiles = []; // { file, name, size }
        let editingSession = null;
        let removePaths = [];

        // ─── Mở modal THÊM ────────────────────────────────────────────
        async function openAddModal(dateStr) {
            // we first need to create the session container
            const res = await fetch(STORE_URL, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    session_date: dateStr,
                    title: 'Buổi dạy mới'
                })
            });
            if (res.ok) {
                const json = await res.json();
                location.reload(); // Simplest for now, or we can just append and open
            }
        }

        // ─── Mở modal XEM / SỬA ───────────────────────────────────────
        function openViewModal(sessionId) {
            const s = SESSIONS_DATA.find(x => x.id === sessionId);
            if (!s) return;

            resetModal();
            editingSession = s;
            document.getElementById('modalTitle').textContent = 'Quản lý buổi dạy – ' + formatDateVN(s.session_date);
            document.getElementById('inp-date').value = s.session_date;
            document.getElementById('inp-session-name').value = s.session_name || '';
            document.getElementById('inp-title').value = s.title;
            document.getElementById('inp-progress-content').value = s.progress_content || '';
            document.getElementById('inp-practice-exercises').value = s.practice_exercises || '';
            document.getElementById('inp-performer').value = s.performer || '';
            document.getElementById('inp-sort-order').value = s.sort_order || '';
            document.getElementById('btnDeleteSession').classList.remove('d-none');
            currentModal.show();
        }

        function resetModal() {
            document.getElementById('inp-date').value = '';
            document.getElementById('inp-session-name').value = '';
            document.getElementById('inp-title').value = '';
            document.getElementById('inp-progress-content').value = '';
            document.getElementById('inp-practice-exercises').value = '';
            document.getElementById('inp-performer').value = '';
            document.getElementById('inp-sort-order').value = '';
            document.getElementById('btnDeleteSession').classList.add('d-none');
            editingSession = null;
        }

        async function saveSessionInfo() {
            if (!editingSession) return;
            const res = await fetch(`${UPDATE_URL_TPL}/${editingSession.id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'PUT',
                    session_date: document.getElementById('inp-date').value,
                    session_name: document.getElementById('inp-session-name').value,
                    title: document.getElementById('inp-title').value,
                    progress_content: document.getElementById('inp-progress-content').value,
                    practice_exercises: document.getElementById('inp-practice-exercises').value,
                    performer: document.getElementById('inp-performer').value,
                    sort_order: document.getElementById('inp-sort-order').value
                })
            });
            if (res.ok) {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã lưu',
                    timer: 800,
                    showConfirmButton: false
                });
                location.reload();
            }
        }

        // ─── Xoá ─────────────────────────────────────────────────────
        async function deleteSession() {
            if (!editingSession) return;
            const result = await Swal.fire({
                title: 'Bạn có chắc chắn?',
                html: `Xoá buổi dạy <b>${editingSession.title}</b>?<br>Hành động này không thể hoàn tác.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Đồng ý xoá',
                cancelButtonText: 'Huỷ bỏ'
            });

            if (!result.isConfirmed) return;

            const res = await fetch(`${DESTROY_URL_TPL}/${editingSession.id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'DELETE'
                }),
            });
            if (res.ok) {
                location.reload();
            } else {
                Swal.fire('Lỗi', 'Không thể xoá buổi dạy.', 'error');
            }
        }

        // ─── Xoá toàn bộ lịch giảng dạy ─────────────────────────────────
        async function deleteAllSessions() {
            const result = await Swal.fire({
                title: 'Bạn có chắc chắn?',
                html: `Xoá toàn bộ lịch giảng dạy của lớp <b>{{ $classroom->name }}</b>?<br>Hành động này không thể hoàn tác.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Đồng ý xoá',
                cancelButtonText: 'Huỷ bỏ'
            });

            if (!result.isConfirmed) return;

            const res = await fetch(DESTROY_ALL_URL, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'DELETE'
                }),
            });
            if (res.ok) {
                const json = await res.json();
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xoá',
                    text: json.message || 'Đã xoá toàn bộ lịch giảng dạy.',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            }
        }

        // ─── Helpers ─────────────────────────────────────────────────
        function formatDateVN(s) {
            const [y, m, d] = s.split('-');
            return `${d}/${m}/${y}`;
        }

        function formatSize(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
            if (bytes >= 1024) return (bytes / 1024).toFixed(0) + ' KB';
            return bytes + ' B';
        }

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

        document.addEventListener('DOMContentLoaded', function() {
            currentModal = new bootstrap.Modal(document.getElementById('sessionModal'));
            window._applyModal = new bootstrap.Modal(document.getElementById('applyTemplateModal'));
        });

        // ─── ÁP DỤNG MẪU ─────────────────────────────────────────────
        const APPLY_TPL_URL = "{{ route('admin.classrooms.teaching.apply-progress', $classroom) }}";

        function openApplyModal() {
            window._applyModal.show();
        }

        function previewTemplate() {
            const sel = document.getElementById('applyTplId');
            const opt = sel.options[sel.selectedIndex];
            const cnt = opt ? opt.dataset.count : 0;
            const prev = document.getElementById('tplPreview');
            const txt = document.getElementById('tplPreviewText');
            if (sel.value && cnt > 0) {
                txt.textContent =
                    `Mẫu này có ${cnt} buổi. Hệ thống sẽ tạo loạt ${cnt} buổi dạy tính từ ngày bắt đầu bạn chọn.`;
                prev.classList.remove('d-none');
            } else {
                prev.classList.add('d-none');
            }
        }

        async function submitApplyTemplate() {
            const tplId = document.getElementById('applyTplId').value;
            const startDate = document.getElementById('applyStartDate').value;
            const sessionsPerDay = document.getElementById('applySessionsPerDay').value;
            const overwrite = document.getElementById('applyOverwrite').checked;

            if (!tplId) {
                Swal.fire('Cảnh báo', 'Vui lòng chọn tiến độ giảng dạy.', 'warning');
                return;
            }
            if (!startDate) {
                Swal.fire('Cảnh báo', 'Vui lòng chọn ngày bắt đầu.', 'warning');
                return;
            }

            const btn = document.getElementById('btnApply');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang áp dụng...';

            try {
                const res = await fetch(APPLY_TPL_URL, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        progress_id: tplId,
                        start_date: startDate,
                        sessions_per_day: sessionsPerDay,
                        overwrite
                    }),
                });
                const json = await res.json().catch(() => ({}));
                if (res.ok && json.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: json.message || 'Áp dụng thành công!',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: json.message || 'Không thể áp dụng mẫu.'
                    });
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Xác nhận áp dụng';
                }
            } catch (e) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi kết nối!',
                    text: e.message
                });
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Xác nhận áp dụng';
            }
        }
    </script>
@endsection

@endsection

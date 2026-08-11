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
            <div class="card-body p-2">
                <form
                    action="{{ $progress ? route('admin.teaching-progresses.update', $progress) : route('admin.teaching-progresses.store') }}"
                    method="POST">
                    @csrf
                    @if ($progress)
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nội dung / Tên tiến độ <span
                                class="text-danger">*</span></label>
                        <input type="text" name="content" class="form-control"
                            value="{{ old('content', $progress->content ?? '') }}"
                            placeholder="VD: Tiến độ giảng dạy N5 tháng 5..." required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill fw-bold py-2">
                            <i class="fas fa-save me-1"></i> {{ $progress ? 'Cập nhật thông tin' : 'Tạo tiến độ' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Danh sách buổi dạy (Chỉ hiện khi đã có progress) --}}
    @if ($progress)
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
                        @if ($progress->teaching_template_id)
                            <a href="{{ route('admin.teaching-templates.edit', $progress->teaching_template_id) }}"
                                class="btn btn-sm btn-outline-light text-white rounded-pill px-3 fw-bold"
                                title="Xem đề cương liên kết">
                                <i class="fas fa-layer-group me-1"></i> Đề cương
                            </a>
                        @endif
                        <button class="btn btn-sm btn-outline-light text-white rounded-pill px-3 fw-bold"
                            onclick="document.getElementById('importExcelFile').click()">
                            <i class="fas fa-file-excel me-1"></i> Import Excel
                        </button>
                        <input type="file" id="importExcelFile" class="d-none" accept=".xlsx,.xls"
                            onchange="submitImportExcel(this)">

                        <button class="btn btn-sm btn-light text-success rounded-pill px-3 fw-bold"
                            onclick="openAddSessionModal()">
                            <i class="fas fa-plus me-1"></i> Thêm buổi học
                        </button>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 80px;" class="text-center">Buổi</th>
                                    <th style="width: 250px;">Tên bài học</th>
                                    <th>Tiến độ giảng dạy</th>
                                    <th>Bài tập thực hành</th>
                                    <th style="width: 200px;">Phụ trách</th>
                                    <th style="width: 150px;">Thời gian</th>
                                    <th style="width: 100px;" class="text-center">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sessionsList = $progress->sessions->values();
                                    $rowspans = [];
                                    $skip = 0;
                                    for ($i = 0; $i < count($sessionsList); $i++) {
                                        if ($skip > 0) {
                                            $rowspans[$i] = 0;
                                            $skip--;
                                            continue;
                                        }
                                        $count = 1;
                                        for ($j = $i + 1; $j < count($sessionsList); $j++) {
                                            if ($sessionsList[$i]->title === $sessionsList[$j]->title) {
                                                $count++;
                                            } else {
                                                break;
                                            }
                                        }
                                        $rowspans[$i] = $count;
                                        $skip = $count - 1;
                                    }
                                @endphp
                                @forelse($sessionsList as $index => $session)
                                    <tr>
                                        <td class="text-center align-middle fw-bold text-primary">
                                            {{ $session->session_name }}</td>
                                        @if ($rowspans[$index] > 0)
                                            <td class="align-middle fw-bold bg-white" rowspan="{{ $rowspans[$index] }}">
                                                {{ $session->title }}</td>
                                        @endif
                                        <td class="align-middle">{!! nl2br(e($session->progress_content)) !!}</td>
                                        <td class="align-middle">{!! nl2br(e($session->practice_exercises ?? '')) !!}</td>
                                        <td class="align-middle">
                                            @if ($session->performer)
                                                <span
                                                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2 py-1">
                                                    <i class="fas fa-user me-1"></i> {{ $session->performer }}
                                                </span>
                                            @else
                                                <span class="text-muted small fst-italic">—</span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if ($session->time)
                                                <span class="fw-bold text-dark small">{{ $session->time }}</span>
                                            @else
                                                <span class="text-muted small fst-italic">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex gap-1 justify-content-center">
                                                <button class="btn btn-sm btn-outline-primary rounded-circle"
                                                    style="width: 30px; height: 30px; padding: 0;"
                                                    onclick="openEditSessionModal({{ $session->id }}, '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->title)) }}', '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->session_name)) }}', '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->progress_content)) }}', '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->practice_exercises ?? '')) }}', '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->performer)) }}', '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->time ?? '')) }}')"
                                                    title="Sửa">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger rounded-circle"
                                                    style="width: 30px; height: 30px; padding: 0;"
                                                    onclick="deleteSession({{ $session->id }}, '{{ addslashes(str_replace(["\r", "\n"], ['', '\\n'], $session->session_name)) }}')"
                                                    title="Xoá">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted mb-2"><i class="fas fa-info-circle me-1"></i> Chưa có
                                                buổi học nào</div>
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-2"
                                                onclick="openAddSessionModal()">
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

@if ($progress)
    {{-- ====== MODAL THÊM / SỬA SESSION ====== --}}
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 px-4 py-4"
                    style="background:linear-gradient(135deg,#4e73df,#224abe);border-radius:1rem 1rem 0 0;">
                    <h5 class="modal-title fw-bold text-white" id="sessionModalTitle"><i
                            class="fas fa-calendar-plus me-2"></i>Thêm buổi học</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <input type="hidden" id="sessionId">

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tên bài học</label>
                        <input type="text" id="sessionTitle" class="form-control"
                            placeholder="VD: Bài 1, Bảng chữ cái...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tên buổi <span
                                class="text-danger">*</span></label>
                        <input type="text" id="sessionName" class="form-control"
                            placeholder="VD: Buổi 1, Buổi 2...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Phụ trách</label>
                        <input type="text" id="sessionPerformer" class="form-control"
                            placeholder="VD: Giáo viên A...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Thời gian</label>
                        <input type="text" id="sessionTime" class="form-control"
                            placeholder="VD: 90 phút, 2 giờ...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tiến độ giảng dạy</label>
                        <textarea id="sessionContent" class="form-control" rows="4" placeholder="Nội dung giảng dạy..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Bài tập thực hành</label>
                        <textarea id="practiceExercises" class="form-control" rows="3" placeholder="Bài tập thực hành..."></textarea>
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

    <script>
        const CSRF = "{{ csrf_token() }}";
        const BASE_URL = "{{ url('admin/teaching-progresses/' . $progress->id . '/sessions') }}";
        let sessionModal;

        document.addEventListener('DOMContentLoaded', () => {
            sessionModal = new bootstrap.Modal(document.getElementById('sessionModal'));
        });

        function openAddSessionModal() {
            document.getElementById('sessionModalTitle').innerHTML =
                '<i class="fas fa-calendar-plus me-2"></i>Thêm buổi học';
            document.getElementById('sessionId').value = '';
            document.getElementById('sessionTitle').value = '';
            document.getElementById('sessionName').value = '';
            document.getElementById('sessionPerformer').value = '';
            document.getElementById('sessionTime').value = '';
            document.getElementById('sessionContent').value = '';
            document.getElementById('practiceExercises').value = '';
            sessionModal.show();
        }

        function openEditSessionModal(id, title, name, content, practice_exercises, performer, time) {
            document.getElementById('sessionModalTitle').innerHTML = '<i class="fas fa-pen me-2"></i>Sửa buổi học';
            document.getElementById('sessionId').value = id;
            document.getElementById('sessionTitle').value = title;
            document.getElementById('sessionName').value = name;
            document.getElementById('sessionPerformer').value = performer;
            document.getElementById('sessionTime').value = time || '';
            // Handle newlines correctly
            document.getElementById('sessionContent').value = content.replace(/\\n/g, '\n');
            document.getElementById('practiceExercises').value = practice_exercises ? practice_exercises.replace(/\\n/g, '\n') : '';
            sessionModal.show();
        }

        async function submitSession() {
            const id = document.getElementById('sessionId').value;
            const session_name = document.getElementById('sessionName').value.trim();
            const title = document.getElementById('sessionTitle').value.trim();
            const performer = document.getElementById('sessionPerformer').value.trim();
            const time = document.getElementById('sessionTime').value.trim();
            const progress_content = document.getElementById('sessionContent').value.trim();
            const practice_exercises = document.getElementById('practiceExercises').value.trim();

            if (!session_name) return Swal.fire('Cảnh báo', 'Vui lòng nhập tên buổi.', 'warning');

            const isEdit = !!id;
            const url = isEdit ? `${BASE_URL}/${id}` : BASE_URL;

            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _method: isEdit ? 'PUT' : 'POST',
                    session_name,
                    title,
                    performer,
                    time,
                    progress_content,
                    practice_exercises
                })
            });

            if (res.ok) location.reload();
            else {
                const j = await res.json().catch(() => ({}));
                Swal.fire('Lỗi', j.message || 'Lỗi khi lưu buổi học.', 'error');
            }
        }

        function deleteSession(id, name) {
            Swal.fire({
                title: 'Xoá buổi học?',
                html: `Bạn có chắc muốn xoá <strong>"${name}"</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Vâng, xoá!',
                cancelButtonText: 'Huỷ'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const res = await fetch(`${BASE_URL}/${id}`, {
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
                    else Swal.fire('Lỗi', 'Lỗi khi xoá buổi học.', 'error');
                }
            });
        }

        async function submitImportExcel(input) {
            if (!input.files || input.files.length === 0) return;

            const file = input.files[0];
            const fd = new FormData();
            fd.append('file', file);

            Swal.fire({
                title: 'Đang import...',
                text: 'Vui lòng chờ trong giây lát',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            try {
                const res = await fetch(`{{ route('admin.teaching-progresses.import-excel', $progress->id) }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: fd
                });

                const json = await res.json();

                if (res.ok && json.success) {
                    let message = `Đã import ${json.sessions_count} buổi học.`;
                    if (json.template) {
                        message += `<br><br>Đã tự động tạo đề cương: <strong>${json.template.template_name}</strong><br>Số buổi: ${json.template.sessions_count}, Số hạng mục: ${json.template.items_count}`;
                    }
                    Swal.fire('Thành công!', message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Lỗi!', json.message || 'Lỗi không xác định.', 'error');
                }
            } catch (e) {
                Swal.fire('Lỗi', 'Không thể kết nối đến server.', 'error');
            }

            input.value = '';

        }
    </script>
@endif

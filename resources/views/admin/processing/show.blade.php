@extends('layouts.admin')

@section('title', 'Chi tiết hồ sơ học viên')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
@endsection

@section('content')
    <div class="processing-detail">
        <div class="page-head p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="icon-wrap"><i class="fas fa-file-signature"></i></span>
                    <div>
                        <h1 class="h4 fw-bold mb-1 d-inline-flex align-items-center gap-2">
                            <span>Cập nhật hồ sơ học viên</span>
                            <span class="badge rounded-pill text-bg-primary">Đang xử lý</span>
                        </h1>
                        <p class="mb-0 small">{{ $student->full_name }} · Mã {{ $student->student_code }} · Checklist
                            {{ $student->checklist_completion_percent }}%</p>
                    </div>
                </div>
                <a href="{{ route('admin.processing.index') }}" class="btn btn-back px-3">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại
                </a>
                <a href="{{ route('admin.processing.id-card', $student) }}" target="_blank" class="btn btn-primary px-3 fw-bold shadow-sm" style="background-color: var(--pc-primary-dark, #005f99); border-color: var(--pc-primary-dark, #005f99);">
                    <i class="fas fa-id-card me-1"></i>Thẻ học viên
                </a>
                @can('delete_student_processing')
                    <button type="button" class="btn btn-danger px-3" id="soft-delete-student-btn">
                        <i class="fas fa-trash-alt me-1"></i>Xóa hồ sơ
                    </button>
                @endcan
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <div class="fw-bold mb-1">Có lỗi dữ liệu:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $pendingDeadlines = $student->deadlines->filter(fn($d) => !$d->completed_at);
            $overdueDeadlines = $pendingDeadlines->filter(fn($d) => ($d->days_left ?? 0) < 0)->count();
            $dueTodayDeadlines = $pendingDeadlines->filter(fn($d) => ($d->days_left ?? 999) === 0)->count();
            $dueIn2DaysDeadlines = $pendingDeadlines
                ->filter(fn($d) => ($d->days_left ?? 999) > 0 && ($d->days_left ?? 999) <= 2)
                ->count();
            $dueIn7DaysDeadlines = $pendingDeadlines
                ->filter(fn($d) => ($d->days_left ?? 999) > 2 && ($d->days_left ?? 999) <= 7)
                ->count();
            $dueIn14DaysDeadlines = $pendingDeadlines
                ->filter(fn($d) => ($d->days_left ?? 999) > 7 && ($d->days_left ?? 999) <= 14)
                ->count();
            $missingChecklist = $student->checklistItems->where('status', 'missing')->count();
            $needMoreChecklist = $student->checklistItems->where('status', 'need_more')->count();
            $isIncidentProcessing = (string) $student->status === 'Đang xử lý phát sinh';
            $isWithdrawn = (string) $student->status === 'Đã phát sinh, rút hồ sơ';
               $isArchived = (string) $student->status === 'Đã xuất cảnh và lưu hồ sơ';
               $isVisaStage = $student->stage?->value === \App\Enums\StudentProcessingStage::Visa->value;
                $canMarkIncident = in_array($student->stage?->value, ['school', 'embassy', 'coe', 'visa', 'fail', 'on_hold', 'departed'], true);
            $isLocked = $isWithdrawn;
        @endphp

        @if ($isWithdrawn)
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <div class="fw-bold mb-1"><i class="fas fa-user-times me-1"></i>Hồ sơ đã rút</div>
                <div class="small">Các thao tác cập nhật trong trang này đang khóa. Bạn chỉ có thể mở lại xử lý phát sinh.
                </div>
            </div>
        @elseif($isIncidentProcessing)
            <div class="alert alert-warning border-0 shadow-sm mb-4">
                <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i>Hồ sơ đang xử lý phát sinh</div>
                <div class="small">Ưu tiên xử lý nguyên nhân phát sinh trước khi tiếp tục luồng hồ sơ chính.</div>
            </div>
        @endif

        @if ($overdueDeadlines > 0 || $dueTodayDeadlines > 0 || $dueIn2DaysDeadlines > 0 || $dueIn7DaysDeadlines > 0 || $dueIn14DaysDeadlines > 0 || $missingChecklist > 0 || $needMoreChecklist > 0)
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body px-4 py-3">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="fw-semibold text-dark">Cảnh báo tự động:</span>
                        @if ($overdueDeadlines > 0)
                            <span class="badge rounded-pill bg-danger">{{ $overdueDeadlines }} deadline quá hạn</span>
                        @endif
                        @if ($dueTodayDeadlines > 0)
                            <span class="badge rounded-pill bg-warning text-dark">{{ $dueTodayDeadlines }} deadline đến hạn hôm nay</span>
                        @endif
                        @if ($dueIn2DaysDeadlines > 0)
                            <span class="badge rounded-pill bg-danger-subtle text-danger">{{ $dueIn2DaysDeadlines }} deadline trong 2 ngày</span>
                        @endif
                        @if ($dueIn7DaysDeadlines > 0)
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">{{ $dueIn7DaysDeadlines }} deadline trong 7 ngày</span>
                        @endif
                        @if ($dueIn14DaysDeadlines > 0)
                            <span class="badge rounded-pill bg-info-subtle text-info-emphasis">{{ $dueIn14DaysDeadlines }} deadline trong 14 ngày</span>
                        @endif
                        @if ($missingChecklist > 0)
                            <span class="badge rounded-pill bg-danger-subtle text-danger">{{ $missingChecklist }} mục
                                checklist chưa có</span>
                        @endif
                        @if ($needMoreChecklist > 0)
                            <span
                                class="badge rounded-pill bg-warning-subtle text-warning-emphasis">{{ $needMoreChecklist }}
                                mục checklist cần bổ sung</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="section-card card mb-4">
            <div
                class="card-header bg-white border-0 px-4 section-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">Điều phối giai đoạn</h5>
                <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                    data-bs-target="#show-section-stage" aria-expanded="false" aria-controls="show-section-stage"
                    title="Thu gọn/Mở rộng section">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div id="show-section-stage" class="collapse">
                <div class="card-body p-4 d-flex flex-column gap-3">
                    <div class="d-flex flex-wrap justify-content-end align-items-center gap-3">
                        <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">Hiện tại:
                            {{ $student->stage?->label() }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.processing.update-stage', $student) }}"
                        class="row g-2 align-items-end">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-7">
                            <label for="stage" class="form-label">Chuyển giai đoạn</label>
                            <select id="stage" class="form-select" name="stage" required
                                {{ $isLocked ? 'disabled' : '' }}>
                                @foreach ($stageOptions as $stage)
                                    <option value="{{ $stage['value'] }}"
                                        {{ $student->stage?->value === $stage['value'] ? 'selected' : '' }}>
                                        {{ $stage['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5 d-grid">
                            <button type="submit" class="btn btn-outline-primary rounded-pill"
                                {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-random me-1"></i>Cập nhật giai
                                đoạn</button>
                        </div>
                    </form>

                    <hr class="my-0">

                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        <div class="small text-muted">Tình huống phát sinh hoặc trượt COE/visa.</div>
                        <div class="d-flex flex-wrap gap-2">
                            @if (!$isIncidentProcessing && !$isWithdrawn && $canMarkIncident)
                                <form id="incident-processing-form" method="POST"
                                    action="{{ route('admin.processing.update-incident', $student) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="incident_status" value="processing">
                                    <button type="button" class="btn btn-sm btn-warning rounded-pill incident-confirm-btn"
                                        data-form-id="incident-processing-form" data-title="Đánh dấu xử lý phát sinh?"
                                        data-text="Hồ sơ sẽ chuyển sang trạng thái Đang xử lý phát sinh và mức rủi ro cao."><i
                                            class="fas fa-exclamation-triangle me-1"></i>Đánh dấu đang xử lý phát
                                        sinh</button>
                                </form>
                            @endif

                            @if ($isIncidentProcessing)
                                <form id="incident-withdrawn-form" method="POST"
                                    action="{{ route('admin.processing.update-incident', $student) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="incident_status" value="withdrawn">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-pill incident-confirm-btn"
                                        data-form-id="incident-withdrawn-form" data-title="Khép hồ sơ phát sinh?"
                                        data-text="Hồ sơ sẽ chuyển sang trạng thái Đã phát sinh, rút hồ sơ."><i
                                            class="fas fa-user-times me-1"></i>Khép hồ sơ phát sinh</button>
                                </form>
                            @endif

                            @if ($isWithdrawn)
                                <form id="incident-reopen-form" method="POST"
                                    action="{{ route('admin.processing.update-incident', $student) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="incident_status" value="processing">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-warning rounded-pill incident-confirm-btn"
                                        data-form-id="incident-reopen-form" data-title="Mở lại xử lý phát sinh?"
                                        data-text="Hồ sơ sẽ chuyển về trạng thái Đang xử lý phát sinh để tiếp tục xử lý."><i
                                            class="fas fa-undo me-1"></i>Mở lại xử lý phát sinh</button>
                                </form>
                            @endif
                                @if ($isVisaStage && !$isArchived && !$isLocked)
                                    <form method="POST" action="{{ route('admin.processing.save-dossier', $student) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill">
                                            <i class="fas fa-archive me-1"></i>Lưu hồ sơ
                                        </button>
                                    </form>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-column gap-4">
            <div class="section-card card">
                <div
                    class="card-header bg-white border-0  px-4 section-header d-flex justify-content-between align-items-center">
                    <h5 class="section-title">1) Thông tin học viên</h5>
                    <button type="button" class="btn btn-sm section-toggle" data-bs-toggle="collapse"
                        data-bs-target="#show-section-student" aria-expanded="true" aria-controls="show-section-student"
                        title="Thu gọn/Mở rộng section">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div id="show-section-student" class="collapse show">
                    <div class="card-body px-4 pb-4">
                        <form method="POST" action="{{ route('admin.processing.update', $student) }}" enctype="multipart/form-data"
                            class="row g-3 needs-validation js-api-section" id="processing-update-form"
                            data-success-message="Đã lưu thông tin học viên." novalidate>
                            @csrf
                            @method('PUT')

                            @include('admin.processing._form', [
                                'student' => $student,
                                'isLocked' => $isLocked,
                            ])

                            <div class="col-12 d-flex justify-content-end">
                                <button class="btn btn-primary rounded-pill px-4" type="submit"
                                    {{ $isLocked ? 'disabled' : '' }}>
                                    <i class="fas fa-save me-1"></i>Lưu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="section-card card">
                <div
                    class="card-header bg-white border-0  px-4 d-flex justify-content-between align-items-center section-header">
                    <h5 class="section-title">2) Deadline</h5>
                    <div class="d-flex gap-2 checklist-section-actions">
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-deadline-row"
                            {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-plus me-1"></i>Thêm dòng</button>
                        <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                            data-bs-target="#show-section-deadline" aria-expanded="false"
                            aria-controls="show-section-deadline" title="Thu gọn/Mở rộng section">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
                <div id="show-section-deadline" class="collapse">
                    <div class="card-body px-4 pb-4">
                        <form method="POST" action="{{ route('admin.processing.deadlines.section.update', $student) }}"
                            class="js-api-section" data-success-message="Đã lưu section deadline.">
                            @csrf
                            @method('PUT')
                            <div class="table-responsive">
                                <table class="table table-modern align-middle">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 180px;">Loại</th>
                                            <th style="min-width: 220px;">Tiêu đề</th>
                                            <th style="min-width: 160px;">Ngày đến hạn</th>
                                            <th style="min-width: 180px;">Ghi chú</th>
                                            <th class="text-center" style="min-width: 110px;">Hành động</th>
                                        </tr>
                                    </thead>
                                    <tbody id="deadline-existing-rows">
                                        @foreach ($student->deadlines as $index => $deadline)
                                            <tr
                                                class="deadline-row {{ $deadline->completed_at ? 'marked-complete' : '' }}">
                                                <td>
                                                    <input type="hidden" name="deadline_id[{{ $index }}]"
                                                        value="{{ $deadline->id }}">
                                                    <input type="hidden" name="deadline_completed[{{ $index }}]"
                                                        value="{{ $deadline->completed_at ? '1' : '' }}"
                                                        class="js-deadline-complete-input">
                                                    <input type="hidden" name="deadline_delete[{{ $index }}]"
                                                        value="" class="js-deadline-delete-input">
                                                    <select class="form-select" name="deadline_type[{{ $index }}]"
                                                        {{ $isLocked ? 'disabled' : '' }}>
                                                        @foreach ($deadlineTypes as $value => $label)
                                                            <option value="{{ $value }}"
                                                                {{ $deadline->deadline_type === $value ? 'selected' : '' }}>
                                                                {{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input class="form-control"
                                                        name="deadline_title[{{ $index }}]"
                                                        value="{{ $deadline->title }}" {{ $isLocked ? 'readonly' : '' }}>
                                                </td>
                                                <td><input type="date" class="form-control"
                                                        name="deadline_due_date[{{ $index }}]"
                                                        value="{{ optional($deadline->due_date)->format('Y-m-d') }}"
                                                        {{ $isLocked ? 'readonly' : '' }}></td>
                                                <td><input class="form-control" name="deadline_note[{{ $index }}]"
                                                        value="{{ $deadline->note }}" {{ $isLocked ? 'readonly' : '' }}>
                                                </td>
                                                <td class="text-center">
                                                    <div class="action-icons justify-content-center">
                                                        <button type="button"
                                                            class="action-icon-btn js-deadline-complete-btn {{ $deadline->completed_at ? 'active-complete' : '' }}"
                                                            title="Đánh dấu hoàn thành" {{ $isLocked ? 'disabled' : '' }}>
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button type="button"
                                                            class="action-icon-btn js-deadline-delete-btn"
                                                            title="Đánh dấu xóa" {{ $isLocked ? 'disabled' : '' }}>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tbody id="deadline-new-rows"></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4"
                                    {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-save me-1"></i>Lưu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="section-card card">
                <div
                    class="card-header bg-white border-0  px-4 d-flex justify-content-between align-items-center checklist-section-head section-header">
                    <h5 class="section-title">3) Checklist hồ sơ</h5>
                    <div class="d-flex gap-2 checklist-section-actions">
                        <span class="badge bg-primary bg-opacity-10 text-primary">Hoàn thành:
                            {{ $student->checklist_completion_percent }}%</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-checklist-row"
                            {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-plus me-1"></i>Thêm mục</button>
                        <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                            data-bs-target="#show-section-checklist" aria-expanded="false"
                            aria-controls="show-section-checklist" title="Thu gọn/Mở rộng section">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
                <div id="show-section-checklist" class="collapse">
                    <div class="card-body px-4 pb-4">
                        <form method="POST" action="{{ route('admin.processing.checklist.section.update', $student) }}"
                            enctype="multipart/form-data" class="js-api-section"
                            data-success-message="Đã lưu section checklist.">
                            @csrf
                            @method('PUT')

                            <div class="checklist-list" id="checklist-update-body">
                                @forelse($student->checklistItems as $index => $item)
                                    <div class="check-item shadow-sm">
                                        <input type="hidden" name="item_delete[{{ $index }}]" value=""
                                            class="js-item-delete-input">
                                        <button type="button" class="item-delete-icon js-item-delete-icon"
                                            title="Đánh dấu xóa mục" {{ $isLocked ? 'disabled' : '' }}>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <div class="check-item-head">
                                            <span class="check-index">#{{ $loop->iteration }}</span>
                                        </div>
                                        <div class="check-item-grid">
                                            <div>
                                                <input type="hidden" name="item_id[{{ $index }}]"
                                                    value="{{ $item->id }}">
                                                <label class="form-label" for="item-title-{{ $item->id }}">Hạng
                                                    mục</label>
                                                <input id="item-title-{{ $item->id }}" class="form-control"
                                                    name="item_title[{{ $index }}]" value="{{ $item->title }}"
                                                    {{ $isLocked ? 'readonly' : '' }}>
                                            </div>
                                            <div>
                                                <label class="form-label" for="item-status-{{ $item->id }}">Trạng
                                                    thái</label>
                                                <select id="item-status-{{ $item->id }}" class="form-select"
                                                    name="item_status[{{ $index }}]"
                                                    {{ $isLocked ? 'disabled' : '' }}>
                                                    @foreach ($checklistStatusOptions as $value => $label)
                                                        <option value="{{ $value }}"
                                                            {{ $item->status === $value ? 'selected' : '' }}>
                                                            {{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="form-label" for="item-note-{{ $item->id }}">Ghi
                                                    chú</label>
                                                <input id="item-note-{{ $item->id }}" class="form-control"
                                                    name="item_note[{{ $index }}]" value="{{ $item->note }}"
                                                    {{ $isLocked ? 'readonly' : '' }}>
                                            </div>
                                        </div>

                                        <div class="check-item-files">
                                            <div class="upload-box">
                                                <label class="form-label" for="item-new-file-{{ $item->id }}">File
                                                    đính kèm</label>
                                                @php $existingAttachments = collect($checklistExistingFiles[$item->id] ?? [])->values(); @endphp
                                                <div class="file-picker">
                                                    <input id="item-new-file-{{ $item->id }}" type="file"
                                                        class="file-input js-file-input"
                                                        data-existing-files='@json($existingAttachments)'
                                                        data-remove-name="remove_attachment_paths[{{ $item->id }}][]"
                                                        data-file-label-id="item-new-file-label-{{ $item->id }}"
                                                        data-file-preview-id="item-new-file-preview-{{ $item->id }}"
                                                        name="item_new_attachments[{{ $item->id }}][]" multiple
                                                        {{ $isLocked ? 'disabled' : '' }}>
                                                    <label for="item-new-file-{{ $item->id }}" class="file-btn"><i
                                                            class="fas fa-upload"></i>Chọn file</label>
                                                    <span id="item-new-file-label-{{ $item->id }}"
                                                        class="file-hint">Chưa chọn file</span>
                                                    <span class="file-limit">Tối đa 5 file/mục</span>
                                                </div>
                                                <div id="item-new-file-preview-{{ $item->id }}" class="file-preview">
                                                </div>
                                                <div class="js-existing-remove-inputs"></div>
                                            </div>
                                        </div>

                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4 border rounded-3 bg-light">Chưa có mục
                                        checklist.</div>
                                @endforelse
                            </div>

                            <div id="new-checklist-rows" class="d-flex flex-column gap-3 mt-3"></div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary rounded-pill px-4"
                                    {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-save me-1"></i>Lưu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="section-card card">
                <div
                    class="card-header bg-white border-0  px-4 section-header d-flex justify-content-between align-items-center">
                    <h5 class="section-title">4) Hồ sơ hoàn thiện</h5>
                    <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                        data-bs-target="#show-section-final" aria-expanded="false" aria-controls="show-section-final"
                        title="Thu gọn/Mở rộng section">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div id="show-section-final" class="collapse">
                    <div class="card-body px-4 pb-4">
                        <form method="POST"
                            action="{{ route('admin.processing.final-files.section.update', $student) }}"
                            enctype="multipart/form-data" class="js-api-section"
                            data-success-message="Đã lưu section hồ sơ hoàn thiện.">
                            @csrf
                            @method('PUT')

                            @php $existingFinalFiles = collect($finalDossierExistingFiles ?? [])->values(); @endphp
                            <div class="upload-box mb-3">
                                <label class="small text-muted mb-1" for="new-final-files">File hồ sơ hoàn thiện</label>
                                <div class="file-picker">
                                    <input id="new-final-files" type="file" class="file-input js-file-input"
                                        data-existing-files='@json($existingFinalFiles)'
                                        data-remove-name="remove_paths[]" data-file-label-id="new-final-files-label"
                                        data-file-preview-id="new-final-files-preview" name="new_files[]" multiple
                                        {{ $isLocked ? 'disabled' : '' }}>
                                    <label for="new-final-files" class="file-btn"><i class="fas fa-upload"></i>Chọn
                                        file</label>
                                    <span id="new-final-files-label" class="file-hint">Chưa chọn file</span>
                                    <span class="file-limit">Tối đa 15 file</span>
                                </div>
                                <div id="new-final-files-preview" class="file-preview"></div>
                                <div class="js-existing-remove-inputs"></div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4"
                                    {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-save me-1"></i>Lưu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="section-card card">
                <div class="card-header bg-white border-0 px-4 section-header d-flex justify-content-between align-items-center">
                    <h5 class="section-title">5) Quản lý KTX</h5>
                    <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                        data-bs-target="#show-section-ktx" aria-expanded="false" aria-controls="show-section-ktx"
                        title="Thu gọn/Mở rộng section">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div id="show-section-ktx" class="collapse">
                    <div class="card-body px-4 pb-4">
                        <form action="{{ route('admin.processing.dormitory.assign', $student) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row align-items-end mb-4">
                                <div class="col-md-5">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Chọn phòng KTX</label>
                                    <select name="dormitory_id" class="form-select select2-basic" {{ $isLocked ? 'disabled' : '' }}>
                                        <option value="">-- Chưa xếp phòng --</option>
                                        @foreach($dormitories as $dorm)
                                            <option value="{{ $dorm->id }}" {{ ($currentDormitory && $currentDormitory->id == $dorm->id) ? 'selected' : '' }}>
                                                Phòng {{ $dorm->room_number }} - {{ $dorm->room_type == 'nam' ? 'Nam' : 'Nữ' }} (Trống: {{ $dorm->available_beds }}/{{ $dorm->bed_count }} giường)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Ngày vào ở</label>
                                    <input type="date" name="check_in_date" class="form-control" 
                                           value="{{ $currentDormitory && $student->currentDormitory->first() && $student->currentDormitory->first()->pivot->check_in_date ? \Carbon\Carbon::parse($student->currentDormitory->first()->pivot->check_in_date)->format('Y-m-d') : now()->format('Y-m-d') }}"
                                           {{ $isLocked ? 'disabled' : '' }}>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100 rounded-pill" {{ $isLocked ? 'disabled' : '' }}>
                                        <i class="fas fa-save me-1"></i> Cập nhật phòng
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Lịch sử lưu trú KTX --}}
                        @if($student->dormitoryHistories->count() > 0)
                            <div class="border rounded-3 p-3 bg-light bg-opacity-50">
                                <h6 class="fw-bold mb-3 text-secondary small text-uppercase"><i class="fas fa-history me-2"></i>Lịch sử lưu trú KTX</h6>
                                <div class="table-responsive rounded shadow-sm border bg-white">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="ps-3 py-2 small fw-bold text-muted">Phòng</th>
                                                <th class="py-2 small fw-bold text-muted">Ngày vào</th>
                                                <th class="py-2 small fw-bold text-muted">Ngày ra</th>
                                                <th class="py-2 small fw-bold text-muted text-center">Trạng thái</th>
                                                <th class="py-2 small fw-bold text-muted text-end pe-3">Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($student->dormitoryHistories as $history)
                                                <tr>
                                                    <td class="ps-3 py-2 fw-bold text-dark">
                                                        Phòng {{ $history->dormitory->room_number ?? 'N/A' }} 
                                                        ({{ ($history->dormitory->room_type ?? '') == 'nam' ? 'Nam' : 'Nữ' }})
                                                    </td>
                                                    <td class="py-2 small">
                                                        {{ $history->check_in_date ? \Carbon\Carbon::parse($history->check_in_date)->format('d/m/Y') : 'N/A' }}
                                                    </td>
                                                    <td class="py-2 small">
                                                        {{ $history->check_out_date ? \Carbon\Carbon::parse($history->check_out_date)->format('d/m/Y') : 'Chưa ra ở' }}
                                                    </td>
                                                    <td class="py-2 text-center">
                                                        @if($history->status === 'active')
                                                            <span class="badge bg-success text-white rounded-pill px-2 py-1 small">Đang ở</span>
                                                        @elseif($history->status === 'transferred')
                                                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1 small">Chuyển phòng</span>
                                                        @else
                                                            <span class="badge bg-secondary text-white rounded-pill px-2 py-1 small">Đã ra KTX</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-2 text-end pe-3">
                                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0.5" 
                                                                data-bs-toggle="modal" data-bs-target="#editHistoryModal-{{ $history->id }}"
                                                                {{ $isLocked ? 'disabled' : '' }}>
                                                            <i class="fas fa-edit me-1"></i>Sửa
                                                        </button>
                                                    </td>
                                                </tr>

                                                <!-- Modal Edit Dormitory History -->
                                                <div class="modal fade text-dark" id="editHistoryModal-{{ $history->id }}" tabindex="-1" aria-labelledby="editHistoryLabel-{{ $history->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h6 class="modal-title fw-bold" id="editHistoryLabel-{{ $history->id }}">
                                                                    <i class="fas fa-edit me-2 text-primary"></i>Cập nhật lịch sử ở KTX
                                                                </h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form action="{{ route('admin.processing.dormitory-history.update', [$student, $history]) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body text-start">
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold small text-muted">Phòng KTX</label>
                                                                        <input type="text" class="form-control bg-light" value="Phòng {{ $history->dormitory->room_number ?? 'N/A' }} ({{ ($history->dormitory->room_type ?? '') == 'nam' ? 'Nam' : 'Nữ' }})" readonly>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold small text-muted">Trạng thái ở KTX</label>
                                                                        <select name="status" class="form-select status-select" data-id="{{ $history->id }}">
                                                                            <option value="active" {{ $history->status === 'active' ? 'selected' : '' }}>Đang ở (Active)</option>
                                                                            <option value="completed" {{ $history->status === 'completed' ? 'selected' : '' }}>Đã ra KTX (Completed)</option>
                                                                            <option value="transferred" {{ $history->status === 'transferred' ? 'selected' : '' }}>Chuyển phòng (Transferred)</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3 checkout-date-group" id="checkout-group-{{ $history->id }}" style="{{ $history->status === 'active' ? 'display: none;' : '' }}">
                                                                        <label class="form-label fw-bold small text-muted">Ngày ra KTX</label>
                                                                        <input type="date" name="check_out_date" class="form-control" 
                                                                               value="{{ $history->check_out_date ? \Carbon\Carbon::parse($history->check_out_date)->format('Y-m-d') : now()->format('Y-m-d') }}">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold small text-muted">Ghi chú</label>
                                                                        <textarea name="note" class="form-control" rows="2" placeholder="Nhập lý do chuyển phòng/ra KTX...">{{ $history->note }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Hủy</button>
                                                                    <button type="submit" class="btn btn-primary rounded-pill">Lưu thay đổi</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="section-card card">
                <div class="card-header bg-white border-0 px-4 section-header d-flex justify-content-between align-items-center">
                    <h5 class="section-title">6) Cung cấp vật tư</h5>
                    <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                        data-bs-target="#show-section-supplies" aria-expanded="false" aria-controls="show-section-supplies"
                        title="Thu gọn/Mở rộng section">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div id="show-section-supplies" class="collapse">
                    <div class="card-body px-4 pb-4">

                        {{-- ISSUE SUPPLY FORM --}}
                        @if(!$isLocked && $warehouseDetails->count() > 0)
                        <div class="border rounded-3 p-4 mb-4 bg-light bg-opacity-50">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-boxes me-2"></i>Phát vật tư mới</h6>
                            <form method="POST" action="{{ route('admin.processing.supplies.issue', $student) }}">
                                @csrf

                                {{-- Warehouse checkboxes + inline item panels --}}
                                <div class="mb-2">
                                    <label class="form-label fw-semibold">Chọn kho (có thể chọn nhiều)</label>
                                </div>

                                @foreach($warehouseDetails as $wd)
                                <div class="supply-warehouse-block mb-3 border rounded-3 bg-white">
                                    {{-- Warehouse toggle header --}}
                                    <div class="p-3 d-flex align-items-center gap-3" style="cursor:pointer"
                                        onclick="toggleWarehouse({{ $wd['id'] }})">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input supply-warehouse-cb" type="checkbox"
                                                id="wh-cb-{{ $wd['id'] }}"
                                                onchange="toggleWarehouse({{ $wd['id'] }})"
                                                onclick="event.stopPropagation()">
                                        </div>
                                        <label class="form-check-label fw-bold mb-0 flex-grow-1" for="wh-cb-{{ $wd['id'] }}" style="cursor:pointer">
                                            <i class="fas fa-warehouse me-2 text-primary"></i>
                                            {{ $wd['name'] }}
                                            @if($wd['item_name'])
                                                <span class="text-muted fw-normal small ms-1">({{ $wd['item_name'] }})</span>
                                            @endif
                                        </label>
                                    </div>

                                    {{-- Items panel (hidden until checked) --}}
                                    <div class="supply-items-panel d-none border-top" id="supply-panel-{{ $wd['id'] }}">
                                        @if(count($wd['items']) > 0)
                                        <div class="p-3">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-sm align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Vật tư</th>
                                                            <th style="width:110px" class="text-center">Tồn kho</th>
                                                            <th style="width:140px" class="text-center">Số lượng phát</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($wd['items'] as $item)
                                                        <tr>
                                                            <td class="fw-semibold">{{ $item['label'] }}</td>
                                                            <td class="text-center">
                                                                <span class="badge {{ $item['stock'] > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                                                    {{ $item['stock'] }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <input type="number"
                                                                    name="warehouses[{{ $wd['id'] }}][{{ $item['key'] }}]"
                                                                    class="form-control form-control-sm text-center"
                                                                    min="0" max="{{ $item['stock'] }}"
                                                                    value="0">
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @else
                                        <div class="p-3 text-muted small">Kho này chưa có cấu hình vật tư.</div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach

                                <div class="mb-3 mt-2">
                                    <label class="form-label fw-semibold">Ghi chú</label>
                                    <input type="text" name="content" class="form-control" placeholder="Ghi chú phiếu phát...">
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success rounded-pill px-4">
                                        <i class="fas fa-paper-plane me-1"></i>Phát vật tư &amp; Trừ kho
                                    </button>
                                </div>
                            </form>
                        </div>
                        @elseif($warehouseDetails->count() === 0)
                        <div class="text-center text-muted py-4 border rounded bg-light mb-4">
                            Chưa có danh mục kho/vật tư nào.
                        </div>
                        @endif

                        <script>
                        function toggleWarehouse(id) {
                            var cb = document.getElementById('wh-cb-' + id);
                            var panel = document.getElementById('supply-panel-' + id);
                            if (!cb || !panel) return;
                            if (panel.classList.contains('d-none') && !cb.checked) {
                                cb.checked = true;
                            }
                            panel.classList.toggle('d-none', !cb.checked);
                        }
                        </script>

                        {{-- ISSUED SUPPLIES HISTORY --}}
                        <div>
                            <h6 class="fw-bold mb-3 text-secondary"><i class="fas fa-history me-2"></i>Lịch sử phát vật tư</h6>
                            @php
                                // Group warehouse records by batch_id (or by id if no batch)
                                $batches = $student->warehouseRecords
                                    ->sortByDesc('id')
                                    ->groupBy(fn($r) => $r->batch_id ?: 'solo_'.$r->id);
                            @endphp
                            @forelse($batches as $batchKey => $batchRecords)
                            @php
                                $first = $batchRecords->first();
                                $isBatch = !str_starts_with($batchKey, 'solo_');
                            @endphp
                            <div class="border rounded-3 p-3 mb-3 bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div class="flex-grow-1">
                                        {{-- Date / exporter meta --}}
                                        <div class="small text-muted mb-2">
                                            <i class="fas fa-calendar me-1"></i>{{ $first->date?->format('d/m/Y') }}
                                            &nbsp;&bull;&nbsp;
                                            <i class="fas fa-user me-1"></i>Phát bởi: {{ $first->exporter }}
                                            @if($first->content)
                                                &nbsp;&bull;&nbsp; {{ $first->content }}
                                            @endif
                                        </div>
                                        {{-- Each warehouse record in the batch --}}
                                        @foreach($batchRecords as $rec)
                                        <div class="mb-2">
                                            <div class="fw-semibold small">
                                                <i class="fas fa-warehouse me-1 text-primary"></i>
                                                {{ $rec->warehouse?->name ?? 'Kho không xác định' }}
                                                <span class="text-muted fw-normal ms-1">— Phiếu: {{ $rec->voucher_no }}</span>
                                            </div>
                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                @foreach((array)$rec->out_data as $key => $qty)
                                                    @if($qty > 0)
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1" style="font-size:10px">
                                                        {{ str_replace(['_default', '_'], ['', ' '], $key) }}: <strong>{{ $qty }}</strong>
                                                    </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    {{-- Single print button per batch --}}
                                    @if($isBatch)
                                    <a href="{{ route('admin.processing.supplies.batch.print', [$student, $batchKey]) }}"
                                        target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-shrink-0">
                                        <i class="fas fa-print me-1"></i>In phiếu
                                    </a>
                                    @else
                                    <a href="{{ route('admin.processing.supplies.print', [$student, $first]) }}"
                                        target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-shrink-0">
                                        <i class="fas fa-print me-1"></i>In phiếu
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center text-muted py-4 border rounded bg-light">
                                <i class="fas fa-box-open fa-2x mb-2 text-secondary d-block"></i>
                                Chưa có lịch sử phát vật tư.
                            </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>

            <script>
            (function() {
                const sel = document.getElementById('supply-warehouse-select');
                if (!sel) return;
                function togglePanels() {
                    document.querySelectorAll('.supply-items-panel').forEach(function(p) {
                        p.classList.toggle('d-none', p.dataset.warehouse !== sel.value);
                    });
                }
                sel.addEventListener('change', togglePanels);
                togglePanels();
            })();
            </script>

            @can('view_finance')
            <div class="section-card card">
                <div
                    class="card-header bg-white border-0  px-4 d-flex justify-content-between align-items-center section-header">
                    <h5 class="section-title">7) Tài chính</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm section-toggle collapsed" data-bs-toggle="collapse"
                            data-bs-target="#show-section-finance" aria-expanded="false"
                            aria-controls="show-section-finance" title="Thu gọn/Mở rộng section">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
                <div id="show-section-finance" class="collapse">
                    <div class="card-body px-4 pb-4">
                        @php
                            $availableCurrencies = \App\Models\Transaction::pluck('currency')->unique()->filter()->values();
                            if ($availableCurrencies->isEmpty()) {
                                $availableCurrencies = collect(['VND', 'USD', 'EUR']);
                            } else {
                                $availableCurrencies = $availableCurrencies->merge(['VND', 'USD', 'EUR'])->unique()->values();
                            }

                            $currencies = $student->fees->pluck('currency')->unique()->filter()->values();
                            if ($currencies->isEmpty()) {
                                $currencies = collect(['VND']);
                            }
                        @endphp

                        @foreach ($currencies as $curr)
                            @php
                                $incomeFees = $student->fees->where('type', 'income')->where('currency', $curr);
                                $expenseFees = $student->fees->where('type', 'expense')->where('currency', $curr);
                                $commissionFees = $student->fees->where('type', 'commission')->where('currency', $curr);
                                
                                $totalReceivable = $incomeFees->sum('amount');
                                $totalReceived = $incomeFees->where('status', 'đã đóng')->sum('amount');
                                $remainingReceivable = $totalReceivable - $totalReceived;
                                
                                $totalPayable = $expenseFees->sum('amount');
                                $totalPaid = $expenseFees->where('status', 'đã đóng')->sum('amount');
                                $remainingPayable = $totalPayable - $totalPaid;

                                $totalCommissionPayable = $commissionFees->sum('amount');
                                $totalCommissionPaid = $commissionFees->where('status', 'đã đóng')->sum('amount');
                                $remainingCommissionPayable = $totalCommissionPayable - $totalCommissionPaid;
                            @endphp

                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-dark px-3 py-2" style="font-size: 0.9rem;">Đơn vị tiền tệ: {{ $curr }}</span>
                                </div>
                                <div class="row g-3">
                                    <!-- Khoản thu -->
                                    <div class="col-md-3">
                                        <div class="p-3 border rounded bg-white h-100 shadow-sm">
                                            <div class="fw-bold text-primary mb-2 border-bottom pb-1"><i class="fas fa-file-invoice-dollar me-1"></i> Khoản phí thu</div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Tổng phải thu:</span>
                                                <span class="fw-bold text-primary">{{ number_format($totalReceivable) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Đã thu:</span>
                                                <span class="fw-bold text-success">{{ number_format($totalReceived) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted small">Còn phải thu:</span>
                                                <span class="fw-bold text-danger">{{ number_format($remainingReceivable) }} {{ $curr }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Khoản chi -->
                                    <div class="col-md-3">
                                        <div class="p-3 border rounded bg-white h-100 shadow-sm">
                                            <div class="fw-bold text-danger mb-2 border-bottom pb-1"><i class="fas fa-file-invoice me-1"></i> Khoản phí chi</div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Tổng phải chi:</span>
                                                <span class="fw-bold text-dark">{{ number_format($totalPayable) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Đã chi:</span>
                                                <span class="fw-bold text-dark">{{ number_format($totalPaid) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted small">Còn phải chi:</span>
                                                <span class="fw-bold text-info">{{ number_format($remainingPayable) }} {{ $curr }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hoa hồng chi -->
                                    <div class="col-md-3">
                                        <div class="p-3 border rounded bg-white h-100 shadow-sm">
                                            <div class="fw-bold text-warning mb-2 border-bottom pb-1"><i class="fas fa-hand-holding-usd me-1"></i> Khoản chi hoa hồng</div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Tổng hoa hồng:</span>
                                                <span class="fw-bold text-dark">{{ number_format($totalCommissionPayable) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Đã chi:</span>
                                                <span class="fw-bold text-dark">{{ number_format($totalCommissionPaid) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted small">Còn phải chi:</span>
                                                <span class="fw-bold text-info">{{ number_format($remainingCommissionPayable) }} {{ $curr }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Lợi nhuận -->
                                    <div class="col-md-3">
                                        <div class="p-3 border rounded bg-white h-100 shadow-sm">
                                            <div class="fw-bold text-success mb-2 border-bottom pb-1"><i class="fas fa-chart-line me-1"></i> Lợi nhuận</div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Tổng phải thu:</span>
                                                <span class="fw-bold text-primary">{{ number_format($totalReceivable) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted small">Tổng chi & hoa hồng:</span>
                                                <span class="fw-bold text-dark">{{ number_format($totalPayable + $totalCommissionPayable) }} {{ $curr }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between border-top pt-1 mt-1">
                                                <span class="text-muted small fw-bold">Thực tế lợi nhuận:</span>
                                                @php
                                                    $profit = $totalReceivable - $totalPayable - $totalCommissionPayable;
                                                    $profitClass = $profit >= 0 ? 'text-success' : 'text-danger';
                                                @endphp
                                                <span class="fw-bold {{ $profitClass }}">{{ number_format($profit) }} {{ $curr }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <form method="POST" action="{{ route('admin.processing.finance.section.update', $student) }}"
                            class="js-api-section" data-success-message="Đã cập nhật thông tin tài chính."
                            data-reload-on-success="1">
                            @csrf
                            @method('PUT')
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-primary"><i class="fas fa-file-invoice-dollar me-2"></i>7.1) Khoản phí thu (Phiếu thu)</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#finance-income-collapse">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                            </div>
                            
                            <div id="finance-income-collapse" class="collapse">
                                <div class="table-responsive mb-4">
                                    <table class="table table-modern align-middle">
                                        <thead>
                                            <tr>
                                                <th>Tên khoản phí</th>
                                                <th>Số tiền</th>
                                                <th>Tiền tệ</th>
                                                <th class="text-center">Trạng thái</th>
                                                <th class="text-center">Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody id="finance-income-existing-rows">
                                            @foreach ($student->fees->where('type', 'income') as $index => $fee)
                                                <tr class="fee-row">
                                                    <td>
                                                        <input type="hidden" name="fee_id[{{ $fee->id }}]" value="{{ $fee->id }}">
                                                        <input type="hidden" name="fee_delete[{{ $fee->id }}]" value="" class="js-fee-delete-input">
                                                        <input class="form-control" name="fee_name[{{ $fee->id }}]" value="{{ $fee->name }}" {{ $fee->status !== 'chưa đóng' || $isLocked ? 'readonly' : '' }}>
                                                    </td>
                                                    <td><input type="text" class="form-control js-money-input" name="fee_amount[{{ $fee->id }}]" value="{{ number_format($fee->amount, 0, ',', '.') }}" {{ $fee->status !== 'chưa đóng' || $isLocked ? 'readonly' : '' }}></td>
                                                    <td>
                                                        @if ($fee->status !== 'chưa đóng' || $isLocked)
                                                            <input type="hidden" name="fee_currency[{{ $fee->id }}]" value="{{ $fee->currency ?? 'VND' }}">
                                                            <input class="form-control" value="{{ $fee->currency ?? 'VND' }}" readonly>
                                                        @else
                                                            <select class="form-select" name="fee_currency[{{ $fee->id }}]">
                                                                @foreach ($availableCurrencies as $c)
                                                                    <option value="{{ $c }}" {{ ($fee->currency ?? 'VND') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                                                @endforeach
                                                            </select>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($fee->status === 'đã đóng')
                                                            <span class="badge rounded-pill bg-success px-3">Đã đóng</span>
                                                        @elseif($fee->status === 'chờ duyệt')
                                                            <span class="badge rounded-pill bg-warning text-dark px-3">Chờ duyệt</span>
                                                        @else
                                                            <span class="badge rounded-pill bg-secondary px-3">Chưa đóng</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-2">
                                                            @if($fee->status === 'chưa đóng' && !$isLocked)
                                                                 <button type="button" class="btn btn-sm btn-success rounded-pill px-3 js-fee-pay-btn" 
                                                                    data-url="{{ route('admin.processing.finance.pay', [$student, $fee]) }}"
                                                                    data-name="{{ $fee->name }}">
                                                                    <i class="fas fa-money-bill-wave me-1"></i>Đóng phí
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-link text-danger p-0 js-fee-delete-btn" {{ $isLocked ? 'disabled' : '' }}>
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tbody id="finance-income-new-rows"></tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="5">
                                                    <button type="button" class="btn btn-sm btn-link text-primary p-0" id="add-income-fee-row">
                                                        <i class="fas fa-plus-circle me-1"></i>Thêm khoản phí thu
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-danger"><i class="fas fa-file-invoice me-2"></i>7.2) Khoản phí chi (Phiếu chi)</h6>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#finance-expense-collapse">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                            </div>

                            <div id="finance-expense-collapse" class="collapse">
                                <div class="table-responsive">
                                    <table class="table table-modern align-middle">
                                        <thead>
                                            <tr>
                                                <th>Tên khoản chi</th>
                                                <th>Số tiền</th>
                                                <th>Tiền tệ</th>
                                                <th class="text-center">Trạng thái</th>
                                                <th class="text-center">Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody id="finance-expense-existing-rows">
                                            @foreach ($student->fees->where('type', 'expense') as $index => $fee)
                                                <tr class="fee-row">
                                                    <td>
                                                        <input type="hidden" name="fee_id[{{ $fee->id }}]" value="{{ $fee->id }}">
                                                        <input type="hidden" name="fee_delete[{{ $fee->id }}]" value="" class="js-fee-delete-input">
                                                        <input class="form-control" name="fee_name[{{ $fee->id }}]" value="{{ $fee->name }}" {{ $fee->status !== 'chưa đóng' || $isLocked ? 'readonly' : '' }}>
                                                    </td>
                                                    <td><input type="text" class="form-control js-money-input" name="fee_amount[{{ $fee->id }}]" value="{{ number_format($fee->amount, 0, ',', '.') }}" {{ $fee->status !== 'chưa đóng' || $isLocked ? 'readonly' : '' }}></td>
                                                    <td>
                                                        @if ($fee->status !== 'chưa đóng' || $isLocked)
                                                            <input type="hidden" name="fee_currency[{{ $fee->id }}]" value="{{ $fee->currency ?? 'VND' }}">
                                                            <input class="form-control" value="{{ $fee->currency ?? 'VND' }}" readonly>
                                                        @else
                                                            <select class="form-select" name="fee_currency[{{ $fee->id }}]">
                                                                @foreach ($availableCurrencies as $c)
                                                                    <option value="{{ $c }}" {{ ($fee->currency ?? 'VND') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                                                @endforeach
                                                            </select>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($fee->status === 'đã đóng')
                                                            <span class="badge rounded-pill bg-success px-3">Đã chi</span>
                                                        @elseif($fee->status === 'chờ duyệt')
                                                            <span class="badge rounded-pill bg-warning text-dark px-3">Chờ duyệt</span>
                                                        @else
                                                            <span class="badge rounded-pill bg-secondary px-3">Chưa chi</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-2">
                                                            @if($fee->status === 'chưa đóng' && !$isLocked)
                                                                <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 js-fee-pay-btn" 
                                                                    data-url="{{ route('admin.processing.finance.pay', [$student, $fee]) }}"
                                                                    data-name="{{ $fee->name }}"
                                                                    data-type="expense">
                                                                    <i class="fas fa-hand-holding-usd me-1"></i>Chi
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-link text-danger p-0 js-fee-delete-btn" {{ $isLocked ? 'disabled' : '' }}>
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tbody id="finance-expense-new-rows"></tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="5">
                                                    <button type="button" class="btn btn-sm btn-link text-danger p-0" id="add-expense-fee-row">
                                                        <i class="fas fa-plus-circle me-1"></i>Thêm khoản phí chi
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-warning"><i class="fas fa-hand-holding-usd me-2"></i>7.3) Khoản chi hoa hồng</h6>
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#finance-commission-collapse">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                            </div>

                            <div id="finance-commission-collapse" class="collapse">
                                <div class="table-responsive">
                                    <table class="table table-modern align-middle">
                                        <thead>
                                            <tr>
                                                <th>Tên khoản chi hoa hồng</th>
                                                <th>Số tiền</th>
                                                <th>Tiền tệ</th>
                                                <th class="text-center">Trạng thái</th>
                                                <th class="text-center">Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody id="finance-commission-existing-rows">
                                            @foreach ($student->fees->where('type', 'commission') as $index => $fee)
                                                <tr class="fee-row">
                                                    <td>
                                                        <input type="hidden" name="fee_id[{{ $fee->id }}]" value="{{ $fee->id }}">
                                                        <input type="hidden" name="fee_delete[{{ $fee->id }}]" value="" class="js-fee-delete-input">
                                                        <input class="form-control" name="fee_name[{{ $fee->id }}]" value="{{ $fee->name }}" {{ $fee->status !== 'chưa đóng' || $isLocked ? 'readonly' : '' }}>
                                                    </td>
                                                    <td><input type="text" class="form-control js-money-input" name="fee_amount[{{ $fee->id }}]" value="{{ number_format($fee->amount, 0, ',', '.') }}" {{ $fee->status !== 'chưa đóng' || $isLocked ? 'readonly' : '' }}></td>
                                                    <td>
                                                        @if ($fee->status !== 'chưa đóng' || $isLocked)
                                                            <input type="hidden" name="fee_currency[{{ $fee->id }}]" value="{{ $fee->currency ?? 'VND' }}">
                                                            <input class="form-control" value="{{ $fee->currency ?? 'VND' }}" readonly>
                                                        @else
                                                            <select class="form-select" name="fee_currency[{{ $fee->id }}]">
                                                                @foreach ($availableCurrencies as $c)
                                                                    <option value="{{ $c }}" {{ ($fee->currency ?? 'VND') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                                                @endforeach
                                                            </select>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($fee->status === 'đã đóng')
                                                            <span class="badge rounded-pill bg-success px-3">Đã chi</span>
                                                        @elseif($fee->status === 'chờ duyệt')
                                                            <span class="badge rounded-pill bg-warning text-dark px-3">Chờ duyệt</span>
                                                        @else
                                                            <span class="badge rounded-pill bg-secondary px-3">Chưa chi</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-2">
                                                            @if($fee->status === 'chưa đóng' && !$isLocked)
                                                                <button type="button" class="btn btn-sm btn-warning rounded-pill px-3 js-fee-pay-btn" 
                                                                    data-url="{{ route('admin.processing.finance.pay', [$student, $fee]) }}"
                                                                    data-name="{{ $fee->name }}"
                                                                    data-type="expense">
                                                                    <i class="fas fa-hand-holding-usd me-1"></i>Chi
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-link text-danger p-0 js-fee-delete-btn" {{ $isLocked ? 'disabled' : '' }}>
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tbody id="finance-commission-new-rows"></tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="5">
                                                    <button type="button" class="btn btn-sm btn-link text-warning p-0" id="add-commission-fee-row">
                                                        <i class="fas fa-plus-circle me-1"></i>Thêm khoản chi hoa hồng
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary rounded-pill px-4"
                                    {{ $isLocked ? 'disabled' : '' }}><i class="fas fa-save me-1"></i>Lưu tất cả</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endcan
        </div>
    </div>

    <form id="soft-delete-student-form" method="POST" action="{{ route('admin.processing.destroy', $student) }}"
        class="d-none js-api-section" data-success-message="Đã xóa mềm hồ sơ."
        data-redirect="{{ route('admin.processing.index') }}">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="{{ asset('js/modules/file-picker-module.js') }}"></script>
    <script>
        const availableCurrencies = @json($availableCurrencies ?? ['VND', 'USD', 'EUR']);
        let checklistNewIndex = 0;
        let deadlineNewIndex = 0;
        let financeNewIndex = 0;
        const filePickerModule = globalThis.AdminFilePicker?.create();

        async function submitSectionFormApi(form) {
            // Unformat money inputs before submission
            form.querySelectorAll('.js-money-input').forEach(input => {
                input.value = unformatMoney(input.value);
            });

            const formData = new FormData(form);
            const submitter = form.querySelector('button[type="submit"]');

            if (submitter) {
                submitter.disabled = true;
            }

            let payload = {};
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                payload = await response.json().catch(() => ({}));
                if (!response.ok) {
                    throw new Error(payload.message || 'Không thể lưu dữ liệu. Vui lòng thử lại.');
                }
                
                // ... rest of success logic
                const successMessage = form.dataset.successMessage || payload.message || 'Đã lưu thành công.';
                await Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: successMessage,
                    timer: 1200,
                    showConfirmButton: false,
                });

                const redirectUrl = form.dataset.redirect || payload.redirect;
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                    return;
                }

                if (form.id === 'processing-update-form') {
                    const statusInput = form.querySelector('select[name="status"]');
                    if (statusInput) {
                        const previousStatus = form.dataset.initialStatus ?? '';
                        const currentStatus = statusInput.value;

                        if (previousStatus !== currentStatus) {
                            window.location.reload();
                            return;
                        }

                        form.dataset.initialStatus = currentStatus;
                    }
                }

                if (form.dataset.reloadOnSuccess === '1') {
                    window.location.reload();
                }
            } catch (error) {
                let errorHtml = '';
                if (payload.errors) {
                    errorHtml = '<ul class="text-start mb-0 small">';
                    for (const field in payload.errors) {
                        payload.errors[field].forEach(err => {
                            errorHtml += `<li>${err}</li>`;
                        });
                    }
                    errorHtml += '</ul>';
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Lưu thất bại',
                    html: errorHtml || error.message || 'Đã có lỗi xảy ra.',
                });
            } finally {
                if (submitter) {
                    submitter.disabled = false;
                }
            }
        }

        function bindApiSectionForms() {
            document.querySelectorAll('form.js-api-section').forEach((form) => {
                if (form.id === 'processing-update-form') {
                    return;
                }

                if (form.dataset.apiBound === '1') return;

                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    event.stopPropagation();
                    submitSectionFormApi(this);
                });

                form.dataset.apiBound = '1';
            });
        }

        function createChecklistRow(index) {
            return `
            <div class="check-item shadow-sm">
                <div class="check-item-head">
                    <span class="check-index">Mới</span>
                </div>
                <div class="check-item-grid">
                    <div>
                        <label class="form-label" for="new-item-title-${index}">Hạng mục</label>
                        <input id="new-item-title-${index}" class="form-control" name="new_item_title[${index}]" placeholder="Ví dụ: Hộ chiếu">
                    </div>
                    <div>
                        <label class="form-label" for="new-item-status-${index}">Trạng thái</label>
                        <select id="new-item-status-${index}" class="form-select" name="new_item_status[${index}]">
                            <option value="missing">Chưa có</option>
                            <option value="need_more">Đã nhận - cần bổ sung</option>
                            <option value="completed">Hoàn thành</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="new-item-note-${index}">Ghi chú</label>
                        <input id="new-item-note-${index}" class="form-control" name="new_item_note[${index}]" placeholder="Ghi chú">
                    </div>
                </div>
                <div class="upload-box mt-2">
                    <label class="form-label" for="new-item-file-${index}">File đính kèm</label>
                    <div class="file-picker">
                        <input id="new-item-file-${index}" type="file" class="file-input js-file-input" data-file-label-id="new-item-file-label-${index}" data-file-preview-id="new-item-file-preview-${index}" name="new_item_attachments[${index}][]" multiple>
                        <label for="new-item-file-${index}" class="file-btn"><i class="fas fa-upload"></i>Chọn file</label>
                        <span id="new-item-file-label-${index}" class="file-hint">Chưa chọn file</span>
                        <span class="file-limit">Tối đa 5 file/mục</span>
                    </div>
                    <div id="new-item-file-preview-${index}" class="file-preview"></div>
                </div>
            </div>
        `;
        }

        function createDeadlineRow(index, optionsHtml) {
            return `
            <tr class="deadline-row">
                <td>
                    <input type="hidden" name="new_deadline_completed[${index}]" value="" class="js-deadline-complete-input">
                    <input type="hidden" class="js-deadline-delete-input">
                    <select class="form-select" name="new_deadline_type[${index}]">${optionsHtml}</select>
                </td>
                <td><input class="form-control" name="new_deadline_title[${index}]" placeholder="Tiêu đề"></td>
                <td><input type="date" class="form-control" name="new_deadline_due_date[${index}]"></td>
                <td><input class="form-control" name="new_deadline_note[${index}]" placeholder="Ghi chú"></td>
                <td class="text-center">
                    <div class="action-icons justify-content-center">
                        <button type="button" class="action-icon-btn js-deadline-complete-btn" title="Đánh dấu hoàn thành">
                            <i class="fas fa-check"></i>
                        </button>
                        <button type="button" class="action-icon-btn js-deadline-delete-btn" title="Xóa dòng mới">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        }

        function createFinanceRow(index, type = 'income') {
            let nameField = `new_income_fee_name[${index}]`;
            let amountField = `new_income_fee_amount[${index}]`;
            let currencyField = `new_income_fee_currency[${index}]`;
            let statusLabel = 'Chưa đóng';

            if (type === 'expense') {
                nameField = `new_expense_fee_name[${index}]`;
                amountField = `new_expense_fee_amount[${index}]`;
                currencyField = `new_expense_fee_currency[${index}]`;
                statusLabel = 'Chưa chi';
            } else if (type === 'commission') {
                nameField = `new_commission_fee_name[${index}]`;
                amountField = `new_commission_fee_amount[${index}]`;
                currencyField = `new_commission_fee_currency[${index}]`;
                statusLabel = 'Chưa chi';
            }
            
            let currencyOptions = '';
            availableCurrencies.forEach(c => {
                currencyOptions += `<option value="${c}">${c}</option>`;
            });
            
            return `
            <tr class="fee-row">
                <td>
                    <input type="hidden" class="js-fee-delete-input">
                    <input class="form-control" name="${nameField}" placeholder="Tên khoản phí">
                </td>
                <td><input type="text" class="form-control js-money-input" name="${amountField}" placeholder="0"></td>
                <td>
                    <select class="form-select" name="${currencyField}">
                        ${currencyOptions}
                    </select>
                </td>
                <td class="text-center"><span class="badge rounded-pill bg-secondary px-3">${statusLabel}</span></td>
                <td class="text-center">
                    <button type="button" class="btn btn-link text-danger js-fee-delete-btn">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;
        }

        function toggleDeadlineComplete(row, completeButton) {
            const completeInput = row?.querySelector('.js-deadline-complete-input');
            if (!row || !completeInput) {
                return;
            }

            const isActive = completeInput.value === '1';
            completeInput.value = isActive ? '' : '1';
            completeButton.classList.toggle('active-complete', !isActive);
        }

        function toggleDeadlineDelete(row, deleteButton) {
            if (!row) {
                return;
            }

            const deleteInput = row.querySelector('.js-deadline-delete-input');
            if (!deleteInput || !deleteInput.name) {
                row.remove();
                return;
            }

            const isDeleted = deleteInput.value === '1';
            deleteInput.value = isDeleted ? '' : '1';
            row.classList.toggle('marked-delete', !isDeleted);
            deleteButton.classList.toggle('active-delete', !isDeleted);
        }

        async function toggleFeeDelete(row, deleteButton) {
            if (!row) return;

            const deleteInput = row.querySelector('.js-fee-delete-input');
            const isNewRow = !deleteInput || !deleteInput.hasAttribute('name');
            const isMarked = deleteInput && deleteInput.value == '1';

            // Only ask for confirmation when marking for deletion (not undoing)
            if (!isMarked) {
                const result = await Swal.fire({
                    title: 'Xác nhận xóa?',
                    text: 'Bạn có chắc chắn muốn xóa khoản phí này không?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Đồng ý',
                    cancelButtonText: 'Hủy',
                    confirmButtonColor: '#d33',
                });

                if (!result.isConfirmed) return;
            }

            if (isNewRow) {
                row.remove();
                return;
            }

            // For existing rows, toggle the delete status
            const nowDeleted = deleteInput.value == '1';
            deleteInput.value = nowDeleted ? '' : '1';
            
            if (!nowDeleted) {
                row.style.opacity = '0.4';
                row.style.backgroundColor = '#fff5f5';
                deleteButton.innerHTML = '<i class="fas fa-undo"></i>';
                deleteButton.title = 'Hoàn tác xóa';
            } else {
                row.style.opacity = '1';
                row.style.backgroundColor = 'transparent';
                deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i>';
                deleteButton.title = 'Xóa khoản phí';
            }
        }

        function toggleChecklistItemDelete(deleteButton) {
            const item = deleteButton.closest('.check-item');
            const deleteInput = item?.querySelector('.js-item-delete-input');
            if (!item || !deleteInput) {
                return;
            }

            const isDeleted = deleteInput.value === '1';
            deleteInput.value = isDeleted ? '' : '1';
            deleteButton.classList.toggle('active', !isDeleted);
            item.style.opacity = isDeleted ? '1' : '.55';
            item.style.borderColor = isDeleted ? 'var(--pc-border)' : '#f3b3b3';
        }

        function bindPageActionEvents() {
            document.addEventListener('click', function(event) {
                const completeButton = event.target.closest('.js-deadline-complete-btn');
                if (completeButton) {
                    toggleDeadlineComplete(completeButton.closest('.deadline-row'), completeButton);
                    return;
                }

                const deadlineDeleteBtn = event.target.closest('.js-deadline-delete-btn');
                if (deadlineDeleteBtn) {
                    toggleDeadlineDelete(deadlineDeleteBtn.closest('.deadline-row'), deadlineDeleteBtn);
                    return;
                }

                const itemDeleteButton = event.target.closest('.js-item-delete-icon');
                if (itemDeleteButton) {
                    toggleChecklistItemDelete(itemDeleteButton);
                    return;
                }

                const feeDeleteButton = event.target.closest('.js-fee-delete-btn');
                if (feeDeleteButton) {
                    const row = feeDeleteButton.closest('.fee-row');
                    toggleFeeDelete(row, feeDeleteButton);
                    return;
                }

                const payButton = event.target.closest('.js-fee-pay-btn');
                if (payButton) {
                    const url = payButton.dataset.url;
                    const feeName = payButton.dataset.name;
                    handleFeePayment(url, feeName, payButton);
                }
            });
        }

        async function handleFeePayment(url, feeName, button) {
            const type = button.dataset.type || 'income';
            const actionText = type === 'expense' ? 'chi tiền' : 'đóng phí';
            const confirmTitle = type === 'expense' ? 'Xác nhận chi' : 'Xác nhận đóng phí';
            const confirmText = type === 'expense' ? `Bạn muốn tạo phiếu chi cho khoản: ${feeName}?` : `Bạn muốn tạo phiếu thu cho khoản phí: ${feeName}?`;

            const result = await Swal.fire({
                title: confirmTitle,
                text: confirmText,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Đồng ý',
                cancelButtonText: 'Hủy'
            });

            if (!result.isConfirmed) return;

            button.disabled = true;
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (response.ok) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Thành công',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    if (data.reload) window.location.reload();
                } else {
                    throw new Error(data.message || 'Có lỗi xảy ra');
                }
            } catch (error) {
                Swal.fire('Lỗi', error.message, 'error');
            } finally {
                button.disabled = false;
            }
        }

        document.getElementById('add-checklist-row')?.addEventListener('click', function() {
            const container = document.getElementById('new-checklist-rows');
            if (!container) return;
            container.insertAdjacentHTML('beforeend', createChecklistRow(checklistNewIndex++));
            filePickerModule?.init();
        });

        document.getElementById('add-deadline-row')?.addEventListener('click', function() {
            const tbody = document.getElementById('deadline-new-rows');
            if (!tbody) return;

            const source = document.querySelector('select[name^="deadline_type["]');
            const optionsHtml = source ? source.innerHTML : '';
            tbody.insertAdjacentHTML('beforeend', createDeadlineRow(deadlineNewIndex++, optionsHtml));
        });

        document.getElementById('add-income-fee-row')?.addEventListener('click', function() {
            const tbody = document.getElementById('finance-income-new-rows');
            if (!tbody) return;
            tbody.insertAdjacentHTML('beforeend', createFinanceRow(financeNewIndex++, 'income'));
            initMoneyInputs();
        });

        document.getElementById('add-expense-fee-row')?.addEventListener('click', function() {
            const tbody = document.getElementById('finance-expense-new-rows');
            if (!tbody) return;
            tbody.insertAdjacentHTML('beforeend', createFinanceRow(financeNewIndex++, 'expense'));
            initMoneyInputs();
        });

        document.getElementById('add-commission-fee-row')?.addEventListener('click', function() {
            const tbody = document.getElementById('finance-commission-new-rows');
            if (!tbody) return;
            tbody.insertAdjacentHTML('beforeend', createFinanceRow(financeNewIndex++, 'commission'));
            initMoneyInputs();
        });

        // Money input formatting
        function formatMoney(value) {
            // Remove all non-digit characters
            const cleanValue = value.replace(/\D/g, '');
            if (cleanValue === '') return '';
            // Format with thousand separators (dot for Vietnamese)
            return cleanValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function unformatMoney(value) {
            // Remove all non-digit characters
            return value.replace(/\D/g, '');
        }

        function initMoneyInputs() {
            const moneyInputs = document.querySelectorAll('.js-money-input');
            moneyInputs.forEach(input => {
                if (input.dataset.moneyInit === '1') return;
                input.dataset.moneyInit = '1';

                // Format on input (real-time formatting with thousand separators)
                input.addEventListener('input', function(e) {
                    const cursorPosition = this.selectionStart;
                    const originalLength = this.value.length;
                    const cleanValue = this.value.replace(/\D/g, '');
                    const formattedValue = formatMoney(cleanValue);
                    this.value = formattedValue;

                    // Adjust cursor position
                    const newLength = this.value.length;
                    const positionDiff = newLength - originalLength;
                    this.setSelectionRange(cursorPosition + positionDiff, cursorPosition + positionDiff);
                });

                // Ensure formatting on blur
                input.addEventListener('blur', function() {
                    if (this.value) {
                        this.value = formatMoney(this.value);
                    }
                });
            });
        }

        // Initialize existing money inputs
        initMoneyInputs();

        // Decoupled: Admissions are now standalone. No need to load by partner.
        function filterAdmissionsByMarket() {
            const marketSelect = document.getElementById('program_country');
            const yearSelect = document.getElementById('intake_year_filter');
            const admissionSelect = document.getElementById('education_admission_id_processing');
            
            if (!marketSelect || !yearSelect || !admissionSelect) return;

            const selectedMarket = marketSelect.value;
            const selectedYear = yearSelect.value;
            
            const allOptions = Array.from(admissionSelect.querySelectorAll('option')).filter(opt => opt.value !== "");

            // 1. Update Years
            const years = [...new Set(allOptions
                .filter(opt => !selectedMarket || opt.getAttribute('data-market') === selectedMarket)
                .map(opt => opt.getAttribute('data-year'))
            )].sort((a, b) => b - a);

            const currentYear = yearSelect.value;
            yearSelect.innerHTML = '<option value="">-- Chọn năm --</option>';
            years.forEach(y => {
                const opt = document.createElement('option');
                opt.value = y;
                opt.textContent = y;
                if (y === currentYear) opt.selected = true;
                yearSelect.appendChild(opt);
            });

            // 2. Update Final Admissions
            allOptions.forEach(opt => {
                const m = opt.getAttribute('data-market');
                const y = opt.getAttribute('data-year');

                const matchMarket = !selectedMarket || m === selectedMarket;
                const matchYear = !yearSelect.value || y === yearSelect.value;

                if (matchMarket && matchYear) {
                    opt.hidden = false;
                    opt.disabled = false;
                } else {
                    opt.hidden = true;
                    opt.disabled = true;
                    if (opt.selected) admissionSelect.value = "";
                }
            });
        }

        document.getElementById('intake_year_filter')?.addEventListener('change', filterAdmissionsByMarket);



        document.querySelectorAll('.incident-confirm-btn').forEach((btn) => {
            btn.addEventListener('click', function() {
                const formId = this.getAttribute('data-form-id');
                const title = this.getAttribute('data-title') || 'Xác nhận thao tác';
                const text = this.getAttribute('data-text') ||
                    'Bạn có chắc chắn muốn thực hiện thao tác này?';
                const form = formId ? document.getElementById(formId) : null;
                if (!form) return;

                Swal.fire({
                    title,
                    text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Xác nhận',
                    cancelButtonText: 'Hủy',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        document.getElementById('soft-delete-student-btn')?.addEventListener('click', async function() {
            const form = document.getElementById('soft-delete-student-form');
            if (!form) return;

            const result = await Swal.fire({
                title: 'Xóa hồ sơ?',
                text: 'Hồ sơ sẽ bị xoá. Bạn có chắc muốn thực hiện thao tác này không?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Xóa',
                cancelButtonText: 'Hủy',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
            });

            if (result.isConfirmed) {
                submitSectionFormApi(form);
            }
        });

        const profileForm = document.getElementById('processing-update-form');
        if (profileForm) {
            const statusInput = profileForm.querySelector('select[name="status"]');
            if (statusInput) {
                profileForm.dataset.initialStatus = statusInput.value;
            }
        }

        profileForm?.addEventListener('submit', function(event) {
            event.preventDefault();
            event.stopPropagation();

            if (!this.checkValidity()) {
                this.classList.add('was-validated');

                const firstInvalid = this.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.focus({
                        preventScroll: true
                    });
                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
                return;
            }

            const fullName = document.getElementById('full_name');
            const phone = document.getElementById('student_phone');
            if (fullName) fullName.value = fullName.value.trim();
            if (phone) phone.value = phone.value.trim();

            submitSectionFormApi(this);
        });

        bindApiSectionForms();
        bindPageActionEvents();
        filePickerModule?.init();

        // --- Collapse and Scroll Position Preservation Logic ---
        function updateSavedSections() {
            const storageKey = 'expanded_sections_' + window.location.pathname;
            const expanded = [];
            document.querySelectorAll('.section-card .collapse, #show-section-stage').forEach(el => {
                if (el.classList.contains('show')) {
                    expanded.push('#' + el.id);
                }
            });
            localStorage.setItem(storageKey, JSON.stringify(expanded));
        }

        // Restore section state immediately before full rendering
        (function() {
            const storageKey = 'expanded_sections_' + window.location.pathname;
            const isFirstLoad = localStorage.getItem(storageKey) === null;
            const expanded = isFirstLoad ? ['#show-section-student'] : (JSON.parse(localStorage.getItem(storageKey)) || []);

            document.querySelectorAll('.section-card .collapse, #show-section-stage').forEach(el => {
                const id = '#' + el.id;
                const shouldBeOpen = expanded.includes(id);
                const toggleBtn = document.querySelector(`[data-bs-target="${id}"]`);

                if (shouldBeOpen) {
                    el.classList.add('show');
                    if (toggleBtn) {
                        toggleBtn.classList.remove('collapsed');
                        toggleBtn.setAttribute('aria-expanded', 'true');
                    }
                } else {
                    el.classList.remove('show');
                    if (toggleBtn) {
                        toggleBtn.classList.add('collapsed');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        })();

        // Listen to Bootstrap collapse events to update state in real-time
        document.body.addEventListener('shown.bs.collapse', function(event) {
            if (event.target.classList.contains('collapse')) {
                updateSavedSections();
            }
        });

        document.body.addEventListener('hidden.bs.collapse', function(event) {
            if (event.target.classList.contains('collapse')) {
                updateSavedSections();
            }
        });

        // Sync toggle buttons class states
        document.querySelectorAll('.section-toggle').forEach((toggleBtn) => {
            const targetId = toggleBtn.getAttribute('data-bs-target');
            if (!targetId) return;

            const targetEl = document.querySelector(targetId);
            if (!targetEl) return;

            targetEl.addEventListener('shown.bs.collapse', function() {
                toggleBtn.classList.remove('collapsed');
                toggleBtn.setAttribute('aria-expanded', 'true');
            });

            targetEl.addEventListener('hidden.bs.collapse', function() {
                toggleBtn.classList.add('collapsed');
                toggleBtn.setAttribute('aria-expanded', 'false');
            });
        });

        // Save scroll position before reload/unload
        window.addEventListener('beforeunload', function() {
            const scrollKey = 'scroll_pos_' + window.location.pathname;
            localStorage.setItem(scrollKey, window.scrollY);
        });

        // Restore scroll position on reload or self-redirect
        document.addEventListener('DOMContentLoaded', function() {
            const isReload = (performance.getEntriesByType('navigation')[0]?.type === 'reload') || 
                             (window.performance && window.performance.navigation && window.performance.navigation.type === 1);
            const isSelfRedirect = document.referrer === window.location.href;

            if (isReload || isSelfRedirect) {
                const scrollKey = 'scroll_pos_' + window.location.pathname;
                const savedScroll = localStorage.getItem(scrollKey);
                if (savedScroll !== null) {
                    setTimeout(() => {
                        window.scrollTo(0, parseInt(savedScroll, 10));
                        localStorage.removeItem(scrollKey);
                    }, 150); // slight delay to let DOM and styles fully construct
                }
            } else {
                localStorage.removeItem('scroll_pos_' + window.location.pathname);
            }
        });

        // Initialize TomSelect for Markets
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tomselect-tags').forEach(function(el) {
                if (el.tomselect) return;
                const ts = new TomSelect(el, {
                    create: true,
                    persist: false,
                    allowEmptyOption: true,
                    placeholder: '-- Chọn hoặc nhập mới --'
                });

                if (el.id === 'program_country') {
                    ts.on('change', filterAdmissionsByMarket);
                }
            });

            // Initial pre-fill from selected admission (for Edit mode)
            const admissionSelect = document.getElementById('education_admission_id_processing');
            if (admissionSelect && admissionSelect.value) {
                const selectedOpt = admissionSelect.options[admissionSelect.selectedIndex];
                const yearFilter = document.getElementById('intake_year_filter');
                if (selectedOpt && yearFilter) {
                    // We need to run filter once to populate the year options first
                    filterAdmissionsByMarket(); 
                    yearFilter.value = selectedOpt.getAttribute('data-year');
                    // Re-run filter to ensure final select matches the year
                    filterAdmissionsByMarket();
                }
            }

            // Initial filter
            filterAdmissionsByMarket();

            // Toggle checkout date in Dormitory stay history modal
            document.querySelectorAll('.status-select').forEach(function(select) {
                select.addEventListener('change', function () {
                    const id = this.getAttribute('data-id');
                    const checkoutGroup = document.getElementById('checkout-group-' + id);
                    if (checkoutGroup) {
                        if (this.value === 'active') {
                            checkoutGroup.style.display = 'none';
                        } else {
                            checkoutGroup.style.display = 'block';
                        }
                    }
                });
            });
        });
    </script>
@endsection

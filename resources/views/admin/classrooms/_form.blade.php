@php
    $isEdit = isset($classroom) && $classroom !== null;
    $enrolledIds = $enrolledIds ?? [];
@endphp

<form action="{{ $isEdit ? route('admin.classrooms.update', $classroom) : route('admin.classrooms.store') }}" method="POST">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <div class="row">
        {{-- Cột chính --}}
        <div class="col-lg-8">
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white"><i class="fas fa-info-circle me-2"></i>Thông tin lớp học</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Mã lớp <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="code"
                                class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $isEdit ? $classroom->code : '') }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tên lớp <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $isEdit ? $classroom->name : '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Môn học / Ngôn ngữ</label>
                            <input type="text" name="subject" class="form-control"
                                value="{{ old('subject', $isEdit ? $classroom->subject : '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Phòng học</label>
                            <input type="text" name="room" class="form-control"
                                value="{{ old('room', $isEdit ? $classroom->room : '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Ca học</label>
                            <input type="text" name="shift" class="form-control" list="shift-options"
                                value="{{ old('shift', $isEdit ? $classroom->shift : '') }}"
                                placeholder="VD: Ca sáng">
                            <datalist id="shift-options">
                                <option value="Ca sáng">
                                <option value="Ca chiều">
                                <option value="Ca tối">
                            </datalist>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Giáo viên chủ nhiệm</label>
                            <select name="teacher_id" id="teacher-select" class="form-select">
                                <option value="">— Chưa phân công —</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('teacher_id', $isEdit ? $classroom->teacher_id : null) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Trạng thái</label>
                            <select name="status" class="form-select" required>
                                @foreach (['upcoming' => 'Sắp khai giảng', 'active' => 'Đang học', 'finished' => 'Đã kết thúc', 'cancelled' => 'Đã hủy'] as $val => $label)
                                    <option value="{{ $val }}"
                                        {{ old('status', $isEdit ? $classroom->status : 'upcoming') === $val ? 'selected' : '' }}>
                                        {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tiến độ thực tế</label>
                            @if ($isEdit && isset($teachingSessions) && $teachingSessions->isNotEmpty())
                                <select name="actual_progress" id="actual_progress_select" class="form-select">
                                    <option value="">— Chọn buổi dạy —</option>
                                    @foreach ($teachingSessions as $session)
                                        <option value="{{ $session->session_name ? $session->session_name . ' - ' . $session->title : $session->title }}"
                                            {{ old('actual_progress', $classroom->actual_progress) === ($session->session_name ? $session->session_name . ' - ' . $session->title : $session->title) ? 'selected' : '' }}>
                                            {{ $session->session_date->format('d/m/Y') }}: {{ $session->session_name ? $session->session_name . ' - ' . $session->title : $session->title }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" name="actual_progress" class="form-control"
                                    value="{{ old('actual_progress', $isEdit ? $classroom->actual_progress : '') }}"
                                    placeholder="VD: Đang học bài 5/20">
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Ngày khai giảng</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ old('start_date', $isEdit && $classroom->start_date ? $classroom->start_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Ngày kết thúc</label>
                            <input type="date" name="end_date" class="form-control"
                                value="{{ old('end_date', $isEdit && $classroom->end_date ? $classroom->end_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Sĩ số tối đa</label>
                            <input type="number" name="max_students" class="form-control"
                                value="{{ old('max_students', $isEdit ? $classroom->max_students : 30) }}" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-muted">Ghi chú</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $isEdit ? $classroom->notes : '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phụ --}}
        <div class="col-lg-4">
            {{-- Tom Select: Chọn học viên --}}
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white"><i class="fas fa-users me-2"></i>{{ $isEdit ? 'Danh sách học viên' : 'Thêm học viên vào lớp' }}</h6>
                </div>
                <div class="card-body p-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Chọn học viên</label>
                    <select name="student_ids[]" id="student-select" multiple placeholder="Gõ để tìm học viên...">
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}"
                                {{ in_array($s->id, old('student_ids', $enrolledIds)) ? 'selected' : '' }}>
                                {{ $s->full_name }}{{ $s->student_code ? ' — ' . $s->student_code : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text text-muted mt-2">
                        <i class="fas fa-info-circle me-1"></i>Gõ tên hoặc mã để tìm, chọn nhiều học viên cùng lúc.
                    </div>
                </div>
            </div>
            <div class="tech-card mb-4">
                <div class="card-body p-4">
                    <button type="submit" class="btn {{ $isEdit ? 'btn-primary' : 'btn-success' }} fw-bold w-100 mb-2">
                        <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Lưu thay đổi' : 'Tạo lớp học' }}
                    </button>
                    <a href="{{ $isEdit ? route('admin.classrooms.show', $classroom) : route('admin.classrooms.index') }}" class="btn btn-light w-100">Hủy bỏ</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Tom Select for teacher selection
    new TomSelect('#teacher-select', {
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });

    // Initialize Tom Select for student selection
    new TomSelect('#student-select', {
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        },
        maxItems: null
    });

    // Initialize Tom Select for actual progress (teaching sessions)
    @if ($isEdit && isset($teachingSessions) && $teachingSessions->isNotEmpty())
        new TomSelect('#actual_progress_select', {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            maxItems: 1
        });
    @endif
});
</script>
@endpush

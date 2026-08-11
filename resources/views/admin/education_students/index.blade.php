@extends('layouts.admin')

@section('title', 'Danh sách Học viên Đào tạo')

@section('styles')
<style>
    .classroom-card {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1.5px solid #e2e8f0 !important;
        background-color: #ffffff;
    }
    .classroom-card:hover {
        border-color: #3b82f6 !important;
        background-color: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .classroom-card.selected,
    .classroom-card:has(.classroom-checkbox:checked) {
        border-color: #3b82f6 !important;
        background-color: #eff6ff !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.08);
    }
    .classroom-checkbox {
        width: 1.25rem;
        height: 1.25rem;
        cursor: pointer;
        border: 2px solid #cbd5e1;
        border-radius: 4px;
        transition: all 0.15s ease-in-out;
    }
    .classroom-checkbox:checked {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
    .form-check-list {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
        padding-right: 4px;
    }
    .form-check-list::-webkit-scrollbar {
        width: 6px;
    }
    .form-check-list::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 8px;
    }
    .form-check-list::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 8px;
    }
</style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Danh sách Hồ sơ học viên</h1>
            <p class="mb-0 text-muted small">Quản lý và theo dõi thông tin chi tiết từng tiến trình học viên.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <div class="fw-bold mb-1">Có lỗi khi thao tác dữ liệu:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Statistic Grids -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Tổng hồ sơ -->
        <div class="col-6 col-md-4 col-lg">
            <a href="{{ route('admin.education-students.index') }}" class="text-decoration-none">
                <div
                    class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden {{ empty(request()->except('page')) ? 'bg-primary text-white' : 'bg-white stat-card-hover' }}">
                    <div class="card-body text-center p-4">
                        <div class="d-inline-flex justify-content-center align-items-center rounded-3 mb-3 {{ empty(request()->except('page')) ? 'bg-white bg-opacity-25 text-white' : 'bg-primary bg-opacity-10 text-primary' }}"
                            style="width: 50px; height: 50px;">
                            <i class="fas fa-users fs-4"></i>
                        </div>
                        <div class="fw-bold text-uppercase mb-1 {{ empty(request()->except('page')) ? 'text-white-50' : 'text-muted' }}"
                            style="font-size: 0.75rem; letter-spacing: 0.5px;">TỔNG HỒ SƠ</div>
                        <h3 class="fw-bolder mb-0 {{ empty(request()->except('page')) ? 'text-white' : 'text-dark' }}">
                            {{ number_format($statTotal) }}</h3>
                        <div class="mt-3 {{ empty(request()->except('page')) ? 'bg-white' : 'bg-primary' }} opacity-75 mx-auto"
                            style="height: 3px; width: 60%; border-radius: 3px;"></div>
                    </div>
                </div>
            </a>
        </div>

        @foreach($profileTypes as $type => $data)
        <!-- Card: {{ $data['label'] }} -->
        <div class="col-6 col-md-4 col-lg">
            <a href="{{ route('admin.education-students.index', ['profile_type' => $type]) }}"
                class="text-decoration-none">
                <div
                    class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden {{ request('profile_type') == $type ? 'bg-' . $data['color'] . ' text-white' : 'bg-white stat-card-hover' }}">
                    <div class="card-body text-center p-4">
                        <div class="d-inline-flex justify-content-center align-items-center rounded-3 mb-3 {{ request('profile_type') == $type ? 'bg-white bg-opacity-25 text-white' : 'bg-' . $data['color'] . ' bg-opacity-10 text-' . $data['color'] }}"
                            style="width: 50px; height: 50px;">
                            <i class="{{ $data['icon'] }} fs-4"></i>
                        </div>
                        <div class="fw-bold text-uppercase mb-1 {{ request('profile_type') == $type ? 'text-white-50' : 'text-muted' }}"
                            style="font-size: 0.75rem; letter-spacing: 0.5px;">{{ mb_strtoupper($data['label']) }}</div>
                        <h3
                            class="fw-bolder mb-0 {{ request('profile_type') == $type ? 'text-white' : 'text-dark' }}">
                            {{ number_format($data['count']) }}</h3>
                        <div class="mt-3 {{ request('profile_type') == $type ? 'bg-white' : 'bg-' . $data['color'] }} opacity-75 mx-auto"
                            style="height: 3px; width: 60%; border-radius: 3px;"></div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>


    <div class="tech-card h-100 education-students-table">
        <div class="tech-header d-flex flex-column"
            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <form method="GET" action="{{ route('admin.education-students.index') }}" id="filterForm" class="w-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-user-graduate me-2 bg-white bg-opacity-25 rounded-circle p-2"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                        Danh sách
                    </h6>

                    <div class="d-flex align-items-center flex-wrap gap-2 flex-grow-1 justify-content-md-end">
                        <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm flex-shrink-0">
                            <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển
                                thị</small>
                            <select name="per_page" class="border-0 bg-transparent fw-bold text-dark p-0 outline-none"
                                style="box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                                <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            </select>
                        </div>

                        <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 250px; max-width: 350px;">
                            <div class="position-relative">
                                <i
                                    class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"></i>
                                <input type="text" name="search"
                                    class="form-control border-0 bg-transparent rounded-pill ps-5 pe-3 py-2 outline-none shadow-none"
                                    placeholder="Tìm tên, mã, số điện thoại..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <button type="button"
                            class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm d-flex align-items-center flex-shrink-0 btn-hover-primary"
                            data-bs-toggle="collapse" data-bs-target="#advancedFilter"
                            aria-expanded="{{ request()->except(['page', 'per_page', 'search']) ? 'true' : 'false' }}">
                            <i class="fas fa-filter text-primary me-2"></i> Bộ lọc nâng cao
                        </button>

                        @if (request()->except(['page']))
                            <a href="{{ route('admin.education-students.index') }}"
                                class="btn bg-white bg-opacity-25 rounded-pill fw-bold text-white px-3 py-2 shadow-sm d-flex align-items-center flex-shrink-0 btn-hover-danger">
                                <i class="fas fa-rotate-left me-2"></i> Xóa lọc
                            </a>
                        @endif

                        <button type="button" onclick="exportExcel()"
                            class="btn btn-warning text-white rounded-pill fw-bold px-3 py-2 shadow-sm d-flex align-items-center flex-shrink-0 ms-md-2"
                            style="background:#f59e0b; border:none;">
                            <i class="fas fa-file-excel me-2"></i> Xuất Excel
                        </button>

                        <button type="button" data-bs-toggle="modal" data-bs-target="#importExcelModal"
                            class="btn btn-info text-white rounded-pill fw-bold px-3 py-2 shadow-sm d-flex align-items-center flex-shrink-0 ms-md-2"
                            style="background:#0284c7; border:none;">
                            <i class="fas fa-file-import me-2"></i> Nhập Excel
                        </button>

                        <a href="{{ route('admin.processing.create') }}"
                            class="btn btn-success rounded-pill fw-bold px-3 py-2 shadow-sm d-flex align-items-center flex-shrink-0 ms-md-2"
                            style="background:#0d9488; border:none;">
                            <i class="fas fa-plus me-2"></i> Thêm mới
                        </a>
                    </div>
                </div>

                {{-- Advanced Filter Collapse --}}
                <div class="collapse mt-3 {{ request()->except(['page', 'per_page', 'search']) ? 'show' : '' }}"
                    id="advancedFilter">
                    <div class="card card-body bg-white border-0 shadow-sm" style="border-radius: 16px;">
                        <h6 class="fw-bold text-primary mb-3 text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 0.5px;">
                            <i class="fas fa-sliders-h me-1"></i> Bộ lọc nâng cao
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-id-card me-1 text-primary"></i> Loại hồ sơ</label>
                                <select name="profile_type" class="form-select form-select-sm rounded-3">
                                    <option value="">-- Tất cả --</option>
                                    @foreach($profileTypes as $type => $data)
                                        <option value="{{ $type }}" {{ request('profile_type') == $type ? 'selected' : '' }}>
                                            {{ $data['label'] }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-globe-asia me-1 text-info"></i> Quốc gia</label>
                                <input type="text" name="program_country"
                                    class="form-control form-control-sm rounded-3" placeholder="VD: Nhật Bản, Hàn Quốc..."
                                    value="{{ request('program_country') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-info-circle me-1 text-success"></i> Trạng thái hồ sơ</label>
                                <select name="status" class="form-select form-select-sm rounded-3 select2">
                                    <option value="">-- Tất cả --</option>
                                    @foreach ((new \App\Http\Controllers\Admin\StudentProcessingController)->allStatusOptions() as $statusOpt)
                                        <option value="{{ $statusOpt }}"
                                            {{ request('status') === $statusOpt ? 'selected' : '' }}>
                                            {{ $statusOpt }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-exclamation-triangle me-1 text-warning"></i> Mức rủi ro</label>
                                <select name="risk_level" class="form-select form-select-sm rounded-3">
                                    <option value="">-- Tất cả --</option>
                                    <option value="low" {{ request('risk_level') == 'low' ? 'selected' : '' }}>Rủi ro
                                        Nhỏ</option>
                                    <option value="medium" {{ request('risk_level') == 'medium' ? 'selected' : '' }}>Rủi
                                        ro
                                        Vừa</option>
                                    <option value="high" {{ request('risk_level') == 'high' ? 'selected' : '' }}>Rủi ro
                                        Lớn</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-chalkboard-teacher me-1 text-primary"></i> Lớp học</label>
                                <select name="classroom_id" class="form-select form-select-sm rounded-3">
                                    <option value="">-- Tất cả --</option>
                                    @foreach ($classrooms as $cls)
                                        <option value="{{ $cls->id }}"
                                            {{ request('classroom_id') == $cls->id ? 'selected' : '' }}>
                                            {{ $cls->code }} - {{ $cls->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-clock me-1 text-info"></i> Kỳ nhập học</label>
                                <select name="education_admission_id"
                                    class="form-select form-select-sm rounded-3 select2">
                                    <option value="">-- Tất cả --</option>
                                    @foreach ($admissions as $adm)
                                        <option value="{{ $adm->id }}"
                                            {{ request('education_admission_id') == $adm->id ? 'selected' : '' }}>
                                            {{ $adm->market ?? 'N/A' }} ({{ $adm->program_type }} -
                                            {{ $adm->intake_label }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-user-tie me-1 text-dark"></i> Cán bộ xử lý</label>
                                <select name="processor_id" class="form-select form-select-sm rounded-3 select2">
                                    <option value="">-- Tất cả --</option>
                                    @foreach ($processors as $proc)
                                        <option value="{{ $proc->id }}"
                                            {{ request('processor_id') == $proc->id ? 'selected' : '' }}>
                                            {{ $proc->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-user me-1 text-dark"></i> Cán bộ tư vấn</label>
                                <select name="consultant_id" class="form-select form-select-sm rounded-3 select2">
                                    <option value="">-- Tất cả --</option>
                                    @foreach ($consultants as $cons)
                                        <option value="{{ $cons->id }}"
                                            {{ request('consultant_id') == $cons->id ? 'selected' : '' }}>
                                            {{ $cons->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><i
                                        class="fas fa-calendar-alt me-1 text-danger"></i> Ngày đăng ký (Từ ngày - Đến
                                    ngày)</label>
                                <div class="input-group input-group-sm">
                                    <input type="date" name="registration_from" class="form-control rounded-start-3"
                                        value="{{ request('registration_from') }}">
                                    <span class="input-group-text bg-light text-muted border-0">-</span>
                                    <input type="date" name="registration_to" class="form-control rounded-end-3"
                                        value="{{ request('registration_to') }}">
                                </div>
                            </div>

                            <div class="col-md-12 d-flex justify-content-end mt-4">
                                <button type="submit"
                                    class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm d-flex align-items-center">
                                    <i class="fas fa-search me-2"></i> Lọc dữ liệu
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <x-admin.table-header style="min-width: 130px;" key="student_code" label="Mã học viên" :sortColumn="$sortColumn"
                                :sortOrder="$sortOrder" />
                            <x-admin.table-header key="full_name" label="Học viên" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th>Loại hồ sơ</th>
                            <th>Thị trường</th>
                            <th>Trạng thái hồ sơ</th>
                            <th>Trạng thái học tập</th>
                            <th>Ngày đăng ký</th>
                            <th>Địa chỉ</th>
                            <th>Lớp học</th>
                            <th>Tiến độ thực tế</th>
                            <th class="text-end pe-4" style="width: 120px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $student->student_code }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $student->full_name }}</div>
                                    <div class="small text-muted">{{ $student->student_phone }}</div>
                                    <div class="small text-muted">
                                        {{ optional($student->date_of_birth)->format('d/m/Y') ?: '—' }}</div>
                                </td>
                                <td>
                                    @php
                                        $typeMeta = $profileTypes[$student->profile_type] ?? null;
                                    @endphp
                                    @if($typeMeta)
                                        <span class="badge bg-{{ $typeMeta['color'] }} bg-opacity-10 text-{{ $typeMeta['color'] }} border border-{{ $typeMeta['color'] }} px-2 py-1">
                                            {{ $typeMeta['label'] }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1">{{ $student->profile_type }}</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="fw-semibold text-dark">{{ $student->program_country ?: '—' }}</span>
                                </td>
                                <td>
                                    @if ($student->status)
                                        @php
                                            $statusColor = 'secondary';
                                            $lowerStatus = mb_strtolower($student->status);
                                            if (str_contains($lowerStatus, 'đỗ') || str_contains($lowerStatus, 'hoàn tất') || str_contains($lowerStatus, 'đã xuất cảnh')) {
                                                $statusColor = 'success';
                                            } elseif (str_contains($lowerStatus, 'trượt') || str_contains($lowerStatus, 'rút')) {
                                                $statusColor = 'danger';
                                            } elseif (str_contains($lowerStatus, 'bảo lưu') || str_contains($lowerStatus, 'phát sinh')) {
                                                $statusColor = 'warning';
                                            } elseif (str_contains($lowerStatus, 'đang') || str_contains($lowerStatus, 'tiến cử') || str_contains($lowerStatus, 'nộp')) {
                                                $statusColor = 'info';
                                            }
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} border border-{{ $statusColor }} px-2 py-1" style="font-size: 0.75rem;">
                                            {{ $student->status }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($student->study_status)
                                         @php
                                             $studyStatusColor = 'secondary';
                                             $lowerStudyStatus = mb_strtolower($student->study_status);
                                             if ($lowerStudyStatus === 'đang học') {
                                                 $studyStatusColor = 'info';
                                             } elseif ($lowerStudyStatus === 'bảo lưu') {
                                                 $studyStatusColor = 'warning';
                                             } elseif ($lowerStudyStatus === 'nghỉ học') {
                                                 $studyStatusColor = 'danger';
                                             } elseif ($lowerStudyStatus === 'đã tốt nghiệp') {
                                                 $studyStatusColor = 'success';
                                             }
                                         @endphp
                                         <div class="d-flex flex-column align-items-start gap-1">
                                             <span class="badge bg-{{ $studyStatusColor }} bg-opacity-10 text-{{ $studyStatusColor }} border border-{{ $studyStatusColor }} px-2 py-1" style="font-size: 0.75rem;">
                                                 {{ $student->study_status }}
                                             </span>
                                             @if ($student->study_status_date)
                                                 <small class="text-muted" style="font-size: 0.7rem;" title="Ngày cập nhật trạng thái học tập">
                                                     <i class="far fa-calendar-alt me-1"></i>{{ $student->study_status_date->format('d/m/Y') }}
                                                 </small>
                                             @endif
                                         </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-primary">
                                        {{ $student->registration_date ? \Carbon\Carbon::parse($student->registration_date)->format('d/m/Y') : '—' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="small text-muted d-block"
                                        style="max-width: 300px; white-space: normal;">{{ $student->address }}</span>
                                </td>
                                <td>
                                    @can('update_classroom')
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2"
                                                onclick="openClassroomModal({{ $student->id }}, '{{ addslashes($student->full_name) }}')">
                                                <i class="fas fa-chalkboard me-1"></i>
                                            </button>
                                            @if ($student->classrooms && $student->classrooms->isNotEmpty())
                                                @foreach ($student->classrooms as $cls)
                                                    <a href="{{ route('admin.classrooms.show', $cls->id) }}"
                                                        class="badge bg-primary bg-opacity-10 text-primary border border-primary text-decoration-none"
                                                        style="font-size: 0.7rem;">
                                                        {{ $cls->name }}
                                                    </a>
                                                @endforeach
                                            @else
                                                <span class="small text-muted fst-italic">Chưa xếp lớp</span>
                                            @endif
                                        </div>
                                    @else
                                        @if ($student->classrooms && $student->classrooms->isNotEmpty())
                                            @foreach ($student->classrooms as $cls)
                                                <div class="mb-1">
                                                    <a href="{{ route('admin.classrooms.show', $cls->id) }}"
                                                        class="badge bg-primary bg-opacity-10 text-primary border border-primary text-decoration-none">
                                                        <i class="fas fa-chalkboard me-1"></i> {{ $cls->name }}
                                                    </a>
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="small text-muted fst-italic">Chưa xếp lớp</span>
                                        @endif
                                    @endcan
                                </td>
                                <td>
                                    @if ($student->classrooms && $student->classrooms->isNotEmpty())
                                        @foreach ($student->classrooms as $cls)
                                            <div class="mb-1">
                                                @if ($cls->actual_progress)
                                                    <span class="fw-bold text-dark small">{{ $cls->actual_progress }}</span>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
    <div class="d-flex justify-content-end align-items-center gap-2">
        <a href="{{ route('admin.processing.show', $student) }}"
            class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
            style="width:32px;height:32px;" title="Xem chi tiết">
            <i class="fas fa-eye"></i>
        </a>
        
        <a href="{{ route('admin.processing.id-card', $student) }}"
            class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
            style="width:32px;height:32px;" title="Xem thẻ học viên">
            <i class="fas fa-id-card"></i> 
        </a>
        
        <form action="{{ route('admin.education-students.destroy', $student) }}"
            method="POST" class="m-0 p-0 d-inline-flex flex-shrink-0" id="delete-student-{{ $student->id }}">
            @csrf
            @method('DELETE')
            <button type="button"
                class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                style="width:32px;height:32px;" title="Xóa"
                onclick="confirmDeleteStudent({{ $student->id }}, '{{ addslashes($student->full_name) }}')">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </div>
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-user-graduate fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Chưa có học viên phù hợp bộ lọc</h6>
                                        <p class="text-muted small mb-0">Hãy thử đổi điều kiện tìm kiếm để xem thêm dữ
                                            liệu.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $students->links() }}
            </div>
        </div>
    </div>

    <!-- ===== CLASSROOM SELECTION MODAL ===== -->
    <div class="modal fade" id="classroomModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                    <h5 class="modal-title fw-bold text-white">
                        <i class="fas fa-chalkboard me-2"></i> Xếp lớp học
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="modal-student-id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Học viên</label>
                        <div class="form-control bg-light" id="modal-student-name">—</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Chọn lớp học</label>
                        <div class="form-check-list" style="max-height: 320px; overflow-y: auto;">
                            @foreach ($classrooms as $cls)
                                <div class="classroom-card p-3 mb-2 border rounded-3 cursor-pointer d-flex align-items-start gap-3"
                                    onclick="toggleClassroomCard(this, event)">
                                    <div class="pt-0.5">
                                        <input class="form-check-input classroom-checkbox m-0" type="checkbox" 
                                            value="{{ $cls->id }}" id="classroom-{{ $cls->id }}">
                                    </div>
                                    <div class="w-100 cursor-pointer m-0">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold text-dark fs-6">{{ $cls->name }}</span>
                                            <span class="badge bg-{{ $cls->status_color }} bg-opacity-10 text-{{ $cls->status_color }} border border-{{ $cls->status_color }} px-2.5 py-0.5" style="font-size: 0.65rem;">{{ $cls->status_label }}</span>
                                        </div>
                                        <div class="small text-muted d-flex flex-wrap align-items-center gap-x-3 gap-y-1">
                                            <span>
                                                <i class="fas fa-door-open me-1 text-primary opacity-75"></i>Phòng: <strong class="text-dark">{{ $cls->room ?: '—' }}</strong>
                                            </span>
                                            <span class="text-secondary opacity-50">|</span>
                                            <span>
                                                <i class="fas fa-clock me-1 text-info opacity-75"></i>Ca: <strong class="text-dark">{{ $cls->shift ?: '—' }}</strong>
                                            </span>
                                            <span class="text-secondary opacity-50">|</span>
                                            <span>
                                                <i class="fas fa-users me-1 text-success opacity-75"></i>Sĩ số: <strong class="text-dark">{{ $cls->active_students_count }}/{{ $cls->max_students }}</strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Huỷ</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="saveClassroomSelection()">
                        <i class="fas fa-save me-1"></i> Lưu
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== NEW IMPORT EXCEL MODAL (WIZARD) ===== -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                
                {{-- Header --}}
                <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            <i class="fas fa-file-excel me-2"></i> Nhập Học Viên Hàng Loạt
                        </h5>
                        <p class="small mb-0 opacity-75">Tải file Excel, cấu hình thông tin, kiểm tra trước khi nhập dữ liệu</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="resetImportWizard()"></button>
                </div>

                {{-- Wizard Steps Navigation Bar --}}
                <div class="bg-light px-4 py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <span id="step-indicator-1" class="badge rounded-pill px-3 py-2 fw-bold text-white bg-primary">
                            1. Tải file & Cấu hình
                        </span>
                        <i class="fas fa-chevron-right text-muted small"></i>
                        <span id="step-indicator-2" class="badge rounded-pill px-3 py-2 fw-bold text-muted bg-secondary bg-opacity-25">
                            2. Ánh xạ cột
                        </span>
                        <i class="fas fa-chevron-right text-muted small"></i>
                        <span id="step-indicator-3" class="badge rounded-pill px-3 py-2 fw-bold text-muted bg-secondary bg-opacity-25">
                            3. Kiểm tra dữ liệu
                        </span>
                        <i class="fas fa-chevron-right text-muted small"></i>
                        <span id="step-indicator-4" class="badge rounded-pill px-3 py-2 fw-bold text-muted bg-secondary bg-opacity-25">
                            4. Hoàn thành
                        </span>
                    </div>
                </div>

                {{-- Step 1 Panel: Upload & Config --}}
                <div id="panel-step-1" class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div id="dropzone" class="import-drop-zone border rounded-4 d-flex flex-column align-items-center justify-content-center text-center p-5"
                                 style="border: 2px dashed #0d9488 !important; background: #f0fdfa; min-height: 250px;"
                                 onclick="document.getElementById('excelFileInput').click()"
                                 ondragover="handleDragOver(event)"
                                 ondragleave="handleDragLeave(event)"
                                 ondrop="handleDropFile(event)">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0d9488, #14b8a6);">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-white"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Kéo thả file Excel vào đây</h5>
                                <p class="text-muted small mb-3">hoặc nhấn để duyệt file từ máy tính</p>
                                <span class="badge bg-white text-muted border px-3 py-2" style="font-size:0.75rem;">
                                    <i class="fas fa-file-excel text-success me-1"></i> .xlsx &nbsp;·&nbsp;
                                    <i class="fas fa-file-excel text-success me-1"></i> .xls &nbsp;·&nbsp; Tối đa 10MB
                                </span>
                                <div id="selected-file-info" class="mt-3 d-none">
                                    <div class="badge rounded-pill bg-success px-3 py-2 d-inline-flex align-items-center gap-2">
                                        <i class="fas fa-check-circle"></i>
                                        <span id="selected-file-name">file_name.xlsx</span>
                                        <span class="opacity-75">|</span>
                                        <span id="selected-file-size">120 KB</span>
                                    </div>
                                </div>
                            </div>
                            <input type="file" id="excelFileInput" class="d-none" accept=".xlsx, .xls" onchange="handleFileSelected(event)">
                        </div>

                        <div class="col-lg-4 d-flex flex-column gap-3">
                            <!-- Template Download -->
                            <div class="card border border-success border-opacity-25 rounded-4 shadow-sm bg-success bg-opacity-5">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-success" style="width: 40px; height: 40px;">
                                            <i class="fas fa-file-download fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-success mb-0" style="font-size:0.85rem;">File mẫu chuẩn</h6>
                                            <p class="text-muted mb-0 small" style="font-size:0.75rem;">Chứa cấu trúc và dữ liệu mẫu</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.education-students.import-template') }}" class="btn btn-success btn-sm rounded-pill fw-bold w-100 py-2 shadow-sm">
                                        <i class="fas fa-download me-1"></i> Tải File Mẫu
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Step 2 Panel: Column Mapping --}}
                <div id="panel-step-2" class="modal-body p-4" style="display: none;">
                    <div class="alert alert-info border-0 rounded-4 small mb-4 shadow-sm bg-info bg-opacity-10 text-info-emphasis">
                        <i class="fas fa-info-circle me-2"></i> Kéo các cột Excel từ bên trái thả vào các ô trường tương ứng bên phải để ánh xạ dữ liệu.
                    </div>
                    
                    <div class="row g-4">
                        <!-- Left Panel: Excel Columns -->
                        <div class="col-lg-4 border-end pe-lg-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="fw-bold text-dark mb-0">
                                    <i class="fas fa-file-excel text-success me-2"></i> Cột trong Excel
                                </h6>
                                <span class="badge bg-secondary rounded-pill" id="available-columns-count">0</span>
                            </div>
                            <div id="available-columns-list" class="overflow-auto pe-1" style="max-height: 400px; min-height: 250px;">
                                <!-- Draggable Excel columns list -->
                            </div>
                        </div>

                        <!-- Right Panel: System Fields Drop Targets -->
                        <div class="col-lg-8 ps-lg-4">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="fas fa-database text-primary me-2"></i> Trường trên Hệ thống
                            </h6>
                            <div id="system-fields-list" class="row g-3" style="max-height: 400px; overflow-y: auto;">
                                <!-- System fields with drop targets -->
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 3 Panel: Preview & Validation --}}
                <div id="panel-step-3" class="modal-body p-4" style="display: none;">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="card border rounded-3 text-center bg-light">
                                <div class="card-body p-3">
                                    <div class="text-muted small fw-bold">TỔNG BẢN GHI</div>
                                    <h4 class="fw-bolder mb-0 text-dark" id="preview-total-count">0</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border border-success border-opacity-25 rounded-3 text-center bg-success bg-opacity-5">
                                <div class="card-body p-3">
                                    <div class="text-success small fw-bold">HỢP LỆ (SẼ NHẬP)</div>
                                    <h4 class="fw-bolder mb-0 text-success" id="preview-valid-count">0</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border border-danger border-opacity-25 rounded-3 text-center bg-danger bg-opacity-5">
                                <div class="card-body p-3">
                                    <div class="text-danger small fw-bold">LỖI (SẼ BỎ QUA)</div>
                                    <h4 class="fw-bolder mb-0 text-danger" id="preview-invalid-count">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="preview-validation-alert" class="alert alert-warning border-0 rounded-3 small mb-3 d-none">
                        <i class="fas fa-exclamation-triangle me-2"></i> Có một số dòng bị lỗi dữ liệu (sđt không hợp lệ, thiếu thông tin bắt buộc, v.v.). Hệ thống sẽ <strong>tự động bỏ qua</strong> các dòng lỗi này và chỉ nhập các dòng hợp lệ.
                    </div>

                    <h6 class="fw-bold text-dark mb-2">Xem trước dữ liệu nhận diện:</h6>
                    <div class="table-responsive rounded-3 border" style="max-height: 350px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle mb-0" id="preview-table">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th class="text-center" style="width: 50px;">Dòng</th>
                                    <th>Trạng thái</th>
                                    <th>Họ tên (*)</th>
                                    <th>Ngày sinh (*)</th>
                                    <th>Số điện thoại (*)</th>
                                    <th>Địa chỉ (*)</th>
                                    <th>Loại hồ sơ (*)</th>
                                    <th>Thị trường</th>
                                    <th>Ngày đăng ký</th>
                                </tr>
                            </thead>
                            <tbody id="preview-table-body">
                                <!-- Preview rows will be rendered here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Step 4 Panel: Execute & Result --}}
                <div id="panel-step-4" class="modal-body p-5 text-center" style="display: none;">
                    <!-- Loading State -->
                    <div id="import-loading-state">
                        <div class="spinner-border text-primary mb-3" style="width: 4rem; height: 4rem;" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Đang tải dữ liệu lên hệ thống...</h5>
                        <p class="text-muted">Vui lòng chờ trong giây lát, hệ thống đang lưu trữ thông tin học viên.</p>
                    </div>

                    <!-- Success/Result State -->
                    <div id="import-result-state" class="d-none">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-check-circle fa-3x"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-3">Hoàn Thành Nhập Dữ Liệu!</h4>
                        <div class="card border-0 bg-light rounded-4 mx-auto p-4 mb-4 text-start shadow-sm" style="max-width:550px;">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Nhập thành công:</span>
                                <strong class="text-success" id="result-success-count">0 học viên</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Bỏ qua do lỗi:</span>
                                <strong class="text-danger" id="result-skipped-count">0 học viên</strong>
                            </div>
                            <div id="result-errors-container" class="mt-3 border-top pt-3 d-none">
                                <span class="fw-bold text-danger small d-block mb-2">Chi tiết các dòng bị bỏ qua:</span>
                                <div class="overflow-auto bg-white border rounded p-2 text-muted small" style="max-height: 150px; font-family: monospace;" id="result-errors-list">
                                    <!-- Error rows listed here -->
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary rounded-pill fw-bold px-5 py-2 shadow-sm" onclick="location.reload()">
                            Đóng & Làm mới trang
                        </button>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-secondary rounded-pill fw-bold px-4" data-bs-dismiss="modal" onclick="resetImportWizard()">Hủy</button>
                    <div class="d-flex gap-2">
                        <button type="button" id="btn-import-prev" class="btn btn-outline-primary rounded-pill fw-bold px-4" style="display: none;" onclick="goToPrevStep()">
                            <i class="fas fa-arrow-left me-1"></i> Quay lại
                        </button>
                        <button type="button" id="btn-import-next" class="btn btn-primary rounded-pill fw-bold px-4" disabled onclick="goToNextStep()">
                            Tiếp tục <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                        <button type="button" id="btn-import-submit" class="btn btn-success rounded-pill fw-bold px-5 text-white" style="display: none; background:#0d9488; border:none;" onclick="submitImportData()">
                            <i class="fas fa-check-circle me-1"></i> Xác nhận Nhập dữ liệu
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .stat-card-hover {
            transition: all 0.3s ease;
        }

        .stat-card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
        }

        .education-students-table .table-modern tbody tr {
            transition: background-color 0.2s ease;
        }

        .education-students-table .table-modern tbody tr:hover {
            transform: none;
            box-shadow: none;
        }

        /* Import modal */
        .import-drop-zone { cursor: pointer; transition: background 0.2s, border-color 0.2s; }
        .import-drop-zone:hover { background: #ccfbf1 !important; border-color: #0f766e !important; }
        .import-drop-zone.drag-over { background: #ccfbf1 !important; border-color: #0f766e !important; border-style: solid !important; }
        .import-drop-zone * { pointer-events: none; }

        /* Drag-and-drop mapping */
        .column-drag-card {
            cursor: grab;
            transition: all 0.2s ease;
            user-select: none;
            border-left: 4px solid #0d9488 !important;
        }
        .column-drag-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.08) !important;
            background-color: #f0fdfa !important;
        }
        .column-drag-card:active {
            cursor: grabbing;
        }
        
        .column-drop-target {
            border: 2px dashed #cbd5e1;
            transition: all 0.2s ease;
            min-height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
            position: relative;
        }
        .column-drop-target.drag-hover {
            border-color: #0d9488 !important;
            background-color: #ccfbf1 !important;
            color: #0f766e !important;
            transform: scale(1.01);
        }
        .column-drop-target.mapped {
            border: 1px solid #10b981 !important;
            background-color: #ecfdf5 !important;
            color: #065f46 !important;
        }

        /* Select2 Custom Styling for small filters */
        .select2-container--bootstrap-5 .select2-selection {
            font-size: 0.875rem;
            min-height: 31px;
            border-radius: 0.5rem !important;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
            padding-top: 2px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        let classroomModal;
        let currentStudentClassrooms = [];

        document.addEventListener("DOMContentLoaded", function() {
            classroomModal = new bootstrap.Modal(document.getElementById('classroomModal'));
        });

        // Toggle checkbox when clicking classroom card
        function toggleClassroomCard(card, event) {
            // If click was directly on the checkbox input, let it handle natively
            if (event.target.classList.contains('classroom-checkbox')) {
                if (event.target.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
                return;
            }
            
            const checkbox = card.querySelector('.classroom-checkbox');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                if (checkbox.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
            }
        }

        // Mở modal chọn lớp học
        function openClassroomModal(studentId, studentName) {
            document.getElementById('modal-student-id').value = studentId;
            document.getElementById('modal-student-name').textContent = studentName;
            
            // Reset checkboxes and card selected classes
            document.querySelectorAll('.classroom-checkbox').forEach(cb => {
                cb.checked = false;
                const card = cb.closest('.classroom-card');
                if (card) card.classList.remove('selected');
            });
            
            // Load current classrooms for student
            fetch(`/admin/education-students/${studentId}/classrooms`)
                .then(response => response.json())
                .then(data => {
                    currentStudentClassrooms = data.classrooms || [];
                    currentStudentClassrooms.forEach(clsId => {
                        const cb = document.getElementById(`classroom-${clsId}`);
                        if (cb) {
                            cb.checked = true;
                            const card = cb.closest('.classroom-card');
                            if (card) card.classList.add('selected');
                        }
                    });
                });
            
            classroomModal.show();
        }

        // Lưu chọn lớp học
        function saveClassroomSelection() {
            const studentId = document.getElementById('modal-student-id').value;
            const selectedClassrooms = [];
            
            document.querySelectorAll('.classroom-checkbox:checked').forEach(cb => {
                selectedClassrooms.push(cb.value);
            });
            
            fetch(`/admin/education-students/${studentId}/update-classrooms`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    classroom_ids: selectedClassrooms
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    classroomModal.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã lưu',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    location.reload();
                } else {
                    Swal.fire('Lỗi', data.message || 'Không thể cập nhật lớp học.', 'error');
                }
            })
            .catch(err => {
                Swal.fire('Lỗi', 'Không thể kết nối tới máy chủ.', 'error');
            });
        }

        function exportExcel() {
            const form = document.getElementById('filterForm');
            const url = new URL('{{ route("admin.education-students.export") }}');
            const formData = new FormData(form);
            
            for (const [key, value] of formData.entries()) {
                if (value) {
                    url.searchParams.append(key, value);
                }
            }
            
            window.location.href = url.toString();
        }

        function confirmDeleteStudent(id, name) {
            Swal.fire({
                title: 'Bạn có chắc chắn?',
                html: `Xóa hồ sơ học viên <strong>${name}</strong>? Hành động này không thể hoàn tác!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-student-' + id).submit();
                }
            });
        }

        // =====================================================
        // EXCEL IMPORT — rebuilt from scratch
        // =====================================================
        const IMPORT_JSON_URL = "{{ route('admin.education-students.import-json') }}";

        const IMPORT_FIELDS = [
            { key: 'full_name',         label: 'Họ tên (*)',         required: true,  aliases: ['ho ten','hoten','ten','name','fullname','full name','ho va ten'] },
            { key: 'date_of_birth',     label: 'Ngày sinh (*)',       required: true,  aliases: ['ngay sinh','ngaysinh','dob','date of birth','dateofbirth','sinh','ngay_sinh'] },
            { key: 'student_phone',     label: 'Số điện thoại (*)',   required: true,  aliases: ['sdt','phone','dien thoai','dienthoai','so dien thoai','sodienthoai','dien_thoai','sdt_hoc_vien'] },
            { key: 'address',           label: 'Địa chỉ (*)',         required: true,  aliases: ['dia chi','diachi','address','dia_chi','thuong tru','noi o'] },
            { key: 'profile_type',      label: 'Loại hồ sơ (*)',      required: true,  aliases: ['loai ho so','loaihoso','profile type','profiletype','type','loai','loai_ho_so'] },
            { key: 'program_country',   label: 'Thị trường',      required: false, aliases: ['thi truong','thitruong','market','quoc gia','quocgia','program country','thi_truong','nuoc'] },
            { key: 'registration_date', label: 'Ngày đăng ký',    required: false, aliases: ['ngay dang ky','ngaydangky','registration date','registrationdate','registered','ngay_dang_ky'] },
        ];

        let _importFile = null;
        let _excelHeaders = [];   // [{ idx, label }]
        let _excelRows = [];      // [[val1, val2, ...], ...]
        let _mappings = {};       // { field_key -> colIdx }
        let _parsedRecords = [];  // [{ full_name: '...', ... }]
        let _currentStep = 1;

        // ── Wizard Navigation ──
        function goToStep(step) {
            _currentStep = step;
            
            // Hide all panels
            document.getElementById('panel-step-1').style.display = 'none';
            document.getElementById('panel-step-2').style.display = 'none';
            document.getElementById('panel-step-3').style.display = 'none';
            document.getElementById('panel-step-4').style.display = 'none';
            
            // Show active panel
            document.getElementById(`panel-step-${step}`).style.display = 'block';
            
            // Update buttons
            const btnPrev = document.getElementById('btn-import-prev');
            const btnNext = document.getElementById('btn-import-next');
            const btnSubmit = document.getElementById('btn-import-submit');
            
            if (step === 1) {
                btnPrev.style.display = 'none';
                btnNext.style.display = 'inline-block';
                btnSubmit.style.display = 'none';
                btnNext.disabled = !_importFile;
                btnNext.innerHTML = 'Tiếp tục <i class="fas fa-arrow-right ms-1"></i>';
            } else if (step === 2) {
                btnPrev.style.display = 'inline-block';
                btnNext.style.display = 'inline-block';
                btnSubmit.style.display = 'none';
                btnNext.innerHTML = 'Tiếp tục <i class="fas fa-arrow-right ms-1"></i>';
                validateMappings(); // check if required fields are mapped to enable next
            } else if (step === 3) {
                btnPrev.style.display = 'inline-block';
                btnNext.style.display = 'none';
                btnSubmit.style.display = 'inline-block';
                
                // Count valid records
                const validCount = _parsedRecords.filter(r => r._isValid).length;
                btnSubmit.disabled = (validCount === 0);
            } else if (step === 4) {
                btnPrev.style.display = 'none';
                btnNext.style.display = 'none';
                btnSubmit.style.display = 'none';
            }
            
            updateStepIndicators();
        }

        function goToPrevStep() {
            if (_currentStep > 1) goToStep(_currentStep - 1);
        }

        function goToNextStep() {
            if (_currentStep === 1) {
                renderMappingUI();
                goToStep(2);
            } else if (_currentStep === 2) {
                refreshParsedData();
                goToStep(3);
            }
        }

        function updateStepIndicators() {
            for (let i = 1; i <= 4; i++) {
                const indicator = document.getElementById(`step-indicator-${i}`);
                if (i === _currentStep) {
                    indicator.className = 'badge rounded-pill px-3 py-2 fw-bold text-white bg-primary';
                } else if (i < _currentStep) {
                    indicator.className = 'badge rounded-pill px-3 py-2 fw-bold text-white bg-success';
                } else {
                    indicator.className = 'badge rounded-pill px-3 py-2 fw-bold text-muted bg-secondary bg-opacity-25';
                }
            }
        }

        // ── Drag & Drop ──
        function handleDragOver(e) {
            e.preventDefault();
            document.getElementById('dropzone').style.borderColor = '#0f766e';
            document.getElementById('dropzone').style.background = '#ccfbf1';
        }

        // ── Normalize Vietnamese for matching ──
        function _normVN(s) {
            return (s || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/\u0111/g, 'd')   // đ
                .replace(/[^a-z0-9 ]/g, '')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function handleDragLeave(e) {
            e.preventDefault();
            document.getElementById('dropzone').style.borderColor = '#0d9488';
            document.getElementById('dropzone').style.background = '#f0fdfa';
        }

        function handleDropFile(e) {
            e.preventDefault();
            handleDragLeave(e);
            if (e.dataTransfer.files.length > 0) {
                const file = e.dataTransfer.files[0];
                processFile(file);
            }
        }

        function handleFileSelected(e) {
            if (e.target.files.length > 0) {
                processFile(e.target.files[0]);
            }
        }

        function processFile(file) {
            if (!file.name.match(/\.(xlsx|xls)$/i)) {
                Swal.fire('Lỗi định dạng', 'Chỉ chấp nhận file Excel (.xlsx hoặc .xls).', 'error');
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                Swal.fire('Lỗi dung lượng', 'Dung lượng file tối đa là 10MB.', 'error');
                return;
            }

            _importFile = file;

            // Update UI
            document.getElementById('selected-file-name').textContent = file.name;
            document.getElementById('selected-file-size').textContent = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('selected-file-info').classList.remove('d-none');
            document.getElementById('btn-import-next').disabled = false;

            // Pre-parse the file in background to extract headers
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' }); // raw: no cellDates, get serial numbers for date cells
                    const sheetName = workbook.SheetNames[0];
                    const worksheet = workbook.Sheets[sheetName];
                    
                    // raw: true gets Date objects for cellDates:true, serials for numeric dates, strings for texts
                    const rawRows = XLSX.utils.sheet_to_json(worksheet, { header: 1, raw: true, defval: '' });
                    
                    if (rawRows.length === 0) {
                        Swal.fire('File rỗng', 'Không tìm thấy dữ liệu trong file Excel.', 'error');
                        resetImportWizard();
                        return;
                    }

                    // Look for header row: pick the row with the most keyword matches in the first 15 rows
                    const headerKeywords = ['hoten','hoten','ngaysinh','sodienthoai','sdt','dienthoai','diachi','loaihoso','loai','phone','name','address','birthday','market','country'];
                    let bestScore = 0;
                    let headerIdx = 0;
                    for (let i = 0; i < Math.min(15, rawRows.length); i++) {
                        const cellsNorm = (rawRows[i] || []).map(cell => normalizeStringForMatching(String(cell)));
                        const rowStr = cellsNorm.join(' ');
                        const score = headerKeywords.filter(k => rowStr.includes(k)).length;
                        if (score > bestScore) {
                            bestScore = score;
                            headerIdx = i;
                        }
                    }

                    // Extract headers
                    _excelHeaders = [];
                    const headerRow = rawRows[headerIdx] || [];
                    for (let c = 0; c < headerRow.length; c++) {
                        const label = String(headerRow[c] || '').trim();
                        if (label) {
                            _excelHeaders.push({ idx: c, label: label });
                        }
                    }

                    if (_excelHeaders.length === 0) {
                        // Fallback: use first row
                        for (let c = 0; c < headerRow.length; c++) {
                            _excelHeaders.push({ idx: c, label: `Cột ${c + 1}` });
                        }
                    }

                    // Extract data rows
                    _excelRows = rawRows.slice(headerIdx + 1).filter(row => row && row.some(cell => cell !== null && cell !== undefined && String(cell).trim() !== ''));

                    // Auto match columns
                    autoMapColumns();

                } catch (err) {
                    console.error(err);
                    Swal.fire('Lỗi đọc file', 'Có lỗi xảy ra khi phân tích cấu trúc file Excel: ' + err.message, 'error');
                    resetImportWizard();
                }
            };
            reader.readAsArrayBuffer(file);
        }

        // ── Auto matching columns ──
        function autoMapColumns() {
            _mappings = {};
            IMPORT_FIELDS.forEach(field => {
                _mappings[field.key] = ''; // default: unmapped
                
                for (let i = 0; i < _excelHeaders.length; i++) {
                    const h = _excelHeaders[i];
                    const normHeader = normalizeStringForMatching(h.label);
                    
                    const isMatch = field.aliases.some(alias => {
                        const normAlias = normalizeStringForMatching(alias);
                        return normHeader === normAlias || normHeader.includes(normAlias);
                    });
                    
                    if (isMatch) {
                        _mappings[field.key] = h.idx;
                        break;
                    }
                }
            });
        }

        function normalizeStringForMatching(str) {
            return (str || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/[^a-z0-9]/g, '')
                .trim();
        }

        // ── Step 2 Drag & Drop Mapping Event Handlers & Rendering ──
        let _draggedColIdx = null;

        function dragColumnStart(e, idx) {
            _draggedColIdx = idx;
            e.dataTransfer.setData('text/plain', idx);
            // Highlight empty target dropzones
            document.querySelectorAll('.column-drop-target').forEach(el => {
                if (!el.classList.contains('mapped')) {
                    el.style.borderColor = '#0d9488';
                    el.style.borderStyle = 'solid';
                }
            });
        }

        function dragColumnEnd(e) {
            _draggedColIdx = null;
            document.querySelectorAll('.column-drop-target').forEach(el => {
                el.style.borderColor = '';
                el.style.borderStyle = '';
            });
        }

        function allowDrop(e) {
            e.preventDefault();
        }

        function dragEnterTarget(e, fieldKey) {
            e.preventDefault();
            e.currentTarget.classList.add('drag-hover');
        }

        function dragLeaveTarget(e, fieldKey) {
            e.preventDefault();
            e.currentTarget.classList.remove('drag-hover');
        }

        function dropOnTarget(e, fieldKey) {
            e.preventDefault();
            e.currentTarget.classList.remove('drag-hover');
            
            const colIdxStr = e.dataTransfer.getData('text/plain');
            const colIdx = colIdxStr !== '' ? parseInt(colIdxStr, 10) : _draggedColIdx;
            
            if (colIdx === null || colIdx === undefined || isNaN(colIdx)) return;
            
            // If the column was mapped to another field, clear that mapping
            IMPORT_FIELDS.forEach(f => {
                if (_mappings[f.key] === colIdx) {
                    _mappings[f.key] = '';
                }
            });
            
            // Map the column to this field
            _mappings[fieldKey] = colIdx;
            
            renderMappingUI();
        }

        function unmapField(fieldKey, e) {
            if (e) {
                e.stopPropagation();
                e.preventDefault();
            }
            _mappings[fieldKey] = '';
            renderMappingUI();
        }

        function renderMappingUI() {
            // 1. Render Available Columns (those not mapped)
            const availableContainer = document.getElementById('available-columns-list');
            availableContainer.innerHTML = '';
            
            const mappedIndices = Object.values(_mappings).filter(val => val !== '' && val !== null && val !== undefined);
            const availableHeaders = _excelHeaders.filter(h => !mappedIndices.includes(h.idx));
            
            document.getElementById('available-columns-count').textContent = availableHeaders.length;
            
            if (availableHeaders.length === 0) {
                availableContainer.innerHTML = `<div class="text-center py-4 text-muted small"><i class="fas fa-check-circle text-success me-1"></i> Tất cả các cột đã được ánh xạ</div>`;
            } else {
                availableHeaders.forEach(h => {
                    const card = document.createElement('div');
                    card.className = 'column-drag-card card p-2.5 mb-2 border shadow-sm rounded-3 bg-white bg-opacity-75';
                    card.draggable = true;
                    card.setAttribute('ondragstart', `dragColumnStart(event, ${h.idx})`);
                    card.setAttribute('ondragend', `dragColumnEnd(event)`);
                    
                    const colLetter = XLSX.utils.encode_col(h.idx);
                    card.innerHTML = `
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-grip-vertical text-muted"></i>
                                <span class="badge bg-light text-dark border">Cột ${colLetter}</span>
                                <span class="text-truncate fw-semibold text-dark" style="max-width: 140px;" title="${h.label}">${h.label}</span>
                            </div>
                        </div>
                    `;
                    availableContainer.appendChild(card);
                });
            }
            
            // 2. Render System Fields Drop Targets
            const fieldsContainer = document.getElementById('system-fields-list');
            fieldsContainer.innerHTML = '';
            
            IMPORT_FIELDS.forEach(field => {
                const colIdx = _mappings[field.key];
                const isMapped = colIdx !== '' && colIdx !== null && colIdx !== undefined;
                
                const colWrapper = document.createElement('div');
                colWrapper.className = 'col-md-6';
                
                let badgeHtml = '';
                if (isMapped) {
                    badgeHtml = `<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 0.62rem;"><i class="fas fa-check me-0.5"></i> Đã khớp</span>`;
                } else if (field.required) {
                    badgeHtml = `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 0.62rem;">Bắt buộc</span>`;
                } else {
                    badgeHtml = `<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 rounded-pill px-2.5 py-0.5" style="font-size: 0.62rem;">Tùy chọn</span>`;
                }
                
                let targetContent = '';
                if (isMapped) {
                    const header = _excelHeaders.find(h => h.idx === colIdx);
                    const label = header ? header.label : 'Cột ' + colIdx;
                    const colLetter = XLSX.utils.encode_col(colIdx);
                    targetContent = `
                        <div class="d-flex align-items-center justify-content-between w-100 bg-success bg-opacity-10 text-success-emphasis border border-success border-opacity-25 rounded-3 px-3 py-1.5 fw-semibold">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                <i class="fas fa-check-circle text-success"></i>
                                <span class="badge bg-success text-white">Cột ${colLetter}</span>
                                <span class="text-truncate" style="max-width: 160px;" title="${label}">${label}</span>
                            </div>
                            <button type="button" class="btn-close btn-close-sm ms-2" onclick="unmapField('${field.key}', event)" style="font-size:0.6rem;"></button>
                        </div>
                    `;
                } else {
                    targetContent = `<span class="text-muted"><i class="fas fa-arrows-alt me-1.5 opacity-50"></i> Thả cột Excel vào đây</span>`;
                }
                
                colWrapper.innerHTML = `
                    <div class="card border border-light shadow-sm rounded-4 h-100 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-secondary text-uppercase ${field.required && !isMapped ? 'text-danger-emphasis' : ''}" style="font-size: 0.72rem;">
                                ${field.label}
                            </span>
                            ${badgeHtml}
                        </div>
                        <div class="column-drop-target rounded-3 p-2 text-center text-muted small ${isMapped ? 'mapped' : ''}"
                             data-field-key="${field.key}"
                             ondragover="allowDrop(event)"
                             ondragenter="dragEnterTarget(event, '${field.key}')"
                             ondragleave="dragLeaveTarget(event, '${field.key}')"
                             ondrop="dropOnTarget(event, '${field.key}')">
                             ${targetContent}
                        </div>
                    </div>
                `;
                fieldsContainer.appendChild(colWrapper);
            });
            
            validateMappings();
        }

        function validateMappings() {
            let isValid = true;
            IMPORT_FIELDS.forEach(field => {
                if (field.required) {
                    const mappedVal = _mappings[field.key];
                    if (mappedVal === null || mappedVal === undefined || mappedVal === '') {
                        isValid = false;
                    }
                }
            });
            document.getElementById('btn-import-next').disabled = !isValid;
        }

        // ── Step 3 Parse, Normalize & Preview ──
        function refreshParsedData() {
            _parsedRecords = [];

            _excelRows.forEach((row, rIdx) => {
                const record = {};
                
                IMPORT_FIELDS.forEach(field => {
                    const colIdx = _mappings[field.key];
                    let val = '';
                    if (colIdx !== null && colIdx !== undefined && colIdx !== '') {
                        val = row[colIdx];
                    }
                    record[field.key] = normalizeValue(val, field.key);
                });

                // Validation
                const errors = validateRow(record, rIdx + 1);
                record._isValid = (errors.length === 0);
                record._errors = errors;
                record._rowIndex = rIdx + 1;

                _parsedRecords.push(record);
            });

            renderPreviewTable();
        }

        function normalizeValue(value, fieldKey) {
            if (value === null || value === undefined || String(value).trim() === '') {
                return '';
            }

            // ── Numeric serial (Excel date cell read without cellDates) ──
            // Use XLSX.SSF.parse_date_code() which extracts {y, m, d} directly from
            // the Excel serial number with ZERO timezone conversion — permanently
            // fixing any day-off-by-one issue caused by JS Date / UTC offsets.
            if (typeof value === 'number' && (fieldKey === 'date_of_birth' || fieldKey === 'registration_date')) {
                try {
                    const parts = XLSX.SSF.parse_date_code(value);
                    if (parts && parts.y) {
                        const year  = parts.y;
                        const month = String(parts.m).padStart(2, '0');
                        const day   = String(parts.d).padStart(2, '0');
                        return `${year}-${month}-${day}`;
                    }
                } catch(e) { /* fall through to string parse */ }
            }

            // ── JS Date object (shouldn't appear with cellDates off, but just in case) ──
            if (value instanceof Date) {
                const year  = value.getFullYear();
                const month = String(value.getMonth() + 1).padStart(2, '0');
                const day   = String(value.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            // ── String value ──
            const text = String(value).trim();
            if (fieldKey === 'date_of_birth' || fieldKey === 'registration_date') {
                const parsed = parseStringDate(text, 'DD/MM/YYYY');
                return parsed || text;
            }

            return text;
        }

        function parseStringDate(str, defaultFormat) {
            if (!str) return null;
            const s = str.trim().replace(/\./g, '/').replace(/-/g, '/').replace(/\s+/g, ' ');
            
            // 1. YYYY/MM/DD
            let m = s.match(/^(\d{4})[\/\s](\d{1,2})[\/\s](\d{1,2})$/);
            if (m) {
                return `${m[1]}-${m[2].padStart(2, '0')}-${m[3].padStart(2, '0')}`;
            }
            
            // 2. DD/MM/YYYY or MM/DD/YYYY
            m = s.match(/^(\d{1,2})[\/\s](\d{1,2})[\/\s](\d{4})$/);
            if (m) {
                const p1 = parseInt(m[1], 10);
                const p2 = parseInt(m[2], 10);
                const year = m[3];
                
                if (p1 > 12 && p2 <= 12) {
                    return `${year}-${String(p2).padStart(2, '0')}-${String(p1).padStart(2, '0')}`;
                }
                if (p2 > 12 && p1 <= 12) {
                    return `${year}-${String(p1).padStart(2, '0')}-${String(p2).padStart(2, '0')}`;
                }
                
                if (defaultFormat === 'MM/DD/YYYY') {
                    return `${year}-${String(p1).padStart(2, '0')}-${String(p2).padStart(2, '0')}`;
                } else {
                    return `${year}-${String(p2).padStart(2, '0')}-${String(p1).padStart(2, '0')}`;
                }
            }
            
            // 3. DD/MM/YY
            m = s.match(/^(\d{1,2})[\/\s](\d{1,2})[\/\s](\d{2})$/);
            if (m) {
                const p1 = parseInt(m[1], 10);
                const p2 = parseInt(m[2], 10);
                const yy = parseInt(m[3], 10);
                const year = yy <= 50 ? 2000 + yy : 1900 + yy;
                
                if (p1 > 12 && p2 <= 12) {
                    return `${year}-${String(p2).padStart(2, '0')}-${String(p1).padStart(2, '0')}`;
                }
                if (p2 > 12 && p1 <= 12) {
                    return `${year}-${String(p1).padStart(2, '0')}-${String(p2).padStart(2, '0')}`;
                }
                
                if (defaultFormat === 'MM/DD/YYYY') {
                    return `${year}-${String(p1).padStart(2, '0')}-${String(p2).padStart(2, '0')}`;
                } else {
                    return `${year}-${String(p2).padStart(2, '0')}-${String(p1).padStart(2, '0')}`;
                }
            }
            
            return null;
        }

        function validateRow(record, rowIndex) {
            const errors = [];
            
            if (!record.full_name || !record.full_name.trim()) {
                errors.push("Thiếu họ tên");
            }
            
            if (!record.date_of_birth || !record.date_of_birth.trim()) {
                errors.push("Thiếu ngày sinh");
            } else {
                const regexYMD = /^\d{4}-\d{2}-\d{2}$/;
                if (!regexYMD.test(record.date_of_birth)) {
                    errors.push("Ngày sinh sai định dạng (" + record.date_of_birth + ")");
                } else {
                    const parts = record.date_of_birth.split('-');
                    const year = parseInt(parts[0], 10);
                    const month = parseInt(parts[1], 10);
                    const day = parseInt(parts[2], 10);
                    const date = new Date(year, month - 1, day);
                    if (date.getFullYear() !== year || date.getMonth() + 1 !== month || date.getDate() !== day) {
                        errors.push("Ngày sinh không hợp lệ");
                    } else if (date > new Date()) {
                        errors.push("Ngày sinh ở tương lai");
                    }
                }
            }
            
            if (!record.student_phone || !record.student_phone.trim()) {
                errors.push("Thiếu SĐT");
            } else {
                const phoneRegex = /^(?:\+84|0)(?:[1-9])[0-9]{8,9}$/;
                if (!phoneRegex.test(record.student_phone.trim())) {
                    errors.push("SĐT không hợp lệ");
                }
            }
            
            if (!record.address || !record.address.trim()) {
                errors.push("Thiếu địa chỉ");
            }
            
            if (!record.profile_type || !record.profile_type.trim()) {
                errors.push("Thiếu loại hồ sơ");
            }
            
            if (record.registration_date && record.registration_date.trim()) {
                const regexYMD = /^\d{4}-\d{2}-\d{2}$/;
                if (!regexYMD.test(record.registration_date)) {
                    errors.push("Ngày ĐK sai định dạng");
                } else {
                    const parts = record.registration_date.split('-');
                    const year = parseInt(parts[0], 10);
                    const month = parseInt(parts[1], 10);
                    const day = parseInt(parts[2], 10);
                    const date = new Date(year, month - 1, day);
                    if (date.getFullYear() !== year || date.getMonth() + 1 !== month || date.getDate() !== day) {
                        errors.push("Ngày ĐK không hợp lệ");
                    }
                }
            }
            
            return errors;
        }

        function renderPreviewTable() {
            const total = _parsedRecords.length;
            const valid = _parsedRecords.filter(r => r._isValid).length;
            const invalid = total - valid;

            document.getElementById('preview-total-count').textContent = total;
            document.getElementById('preview-valid-count').textContent = valid;
            document.getElementById('preview-invalid-count').textContent = invalid;

            const alertEl = document.getElementById('preview-validation-alert');
            if (invalid > 0) {
                alertEl.classList.remove('d-none');
            } else {
                alertEl.classList.add('d-none');
            }

            const tbody = document.getElementById('preview-table-body');
            tbody.innerHTML = '';

            _parsedRecords.forEach(record => {
                const tr = document.createElement('tr');
                if (!record._isValid) {
                    tr.className = 'table-danger table-opacity-10';
                }

                // Row index
                const tdIdx = document.createElement('td');
                tdIdx.className = 'text-center fw-bold text-muted';
                tdIdx.textContent = record._rowIndex;
                tr.appendChild(tdIdx);

                // Validation Status
                const tdStatus = document.createElement('td');
                if (record._isValid) {
                    tdStatus.innerHTML = `<span class="badge bg-success"><i class="fas fa-check me-1"></i> Hợp lệ</span>`;
                } else {
                    tdStatus.innerHTML = `<span class="badge bg-danger d-block mb-1" title="${record._errors.join(', ')}"><i class="fas fa-times me-1"></i> Lỗi</span>
                                          <div class="text-danger small" style="font-size:0.68rem; line-height:1.2;">${record._errors.join('<br>')}</div>`;
                }
                tr.appendChild(tdStatus);

                // Fields
                ['full_name', 'date_of_birth', 'student_phone', 'address', 'profile_type', 'program_country', 'registration_date'].forEach(key => {
                    const td = document.createElement('td');
                    let val = record[key] || '';
                    
                    if (key === 'date_of_birth' || key === 'registration_date') {
                        if (val && val.match(/^\d{4}-\d{2}-\d{2}$/)) {
                            // display parsed date format cleanly
                            const parts = val.split('-');
                            td.innerHTML = `<span class="text-success fw-semibold"><i class="fas fa-calendar-check me-1"></i>${parts[2]}/${parts[1]}/${parts[0]}</span>`;
                        } else {
                            td.textContent = val || '—';
                        }
                    } else {
                        td.textContent = val || '—';
                    }
                    tr.appendChild(td);
                });

                tbody.appendChild(tr);
            });

            document.getElementById('btn-import-submit').disabled = (valid === 0);
        }

        // ── Submit data to backend via JSON ──
        async function submitImportData() {
            const recordsToSubmit = _parsedRecords.filter(r => r._isValid).map(r => {
                const obj = {};
                IMPORT_FIELDS.forEach(f => {
                    obj[f.key] = r[f.key];
                });
                return obj;
            });

            if (recordsToSubmit.length === 0) {
                Swal.fire('Không có dữ liệu', 'Không có bản ghi nào hợp lệ để nhập.', 'info');
                return;
            }

            goToStep(4);
            document.getElementById('import-loading-state').classList.remove('d-none');
            document.getElementById('import-result-state').classList.add('d-none');

            try {
                const response = await fetch(IMPORT_JSON_URL, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ records: recordsToSubmit })
                });

                const result = await response.json();
                
                document.getElementById('import-loading-state').classList.add('d-none');
                document.getElementById('import-result-state').classList.remove('d-none');

                if (response.ok && result.success) {
                    document.getElementById('result-success-count').textContent = `${result.success_count || recordsToSubmit.length} học viên`;
                    
                    const skipped = result.skipped_count || 0;
                    document.getElementById('result-skipped-count').textContent = `${skipped} học viên`;
                    
                    if (skipped > 0 && result.skipped_details && result.skipped_details.length > 0) {
                        document.getElementById('result-errors-container').classList.remove('d-none');
                        const errList = document.getElementById('result-errors-list');
                        errList.innerHTML = result.skipped_details.map(err => `<div>• ${err}</div>`).join('');
                    } else {
                        document.getElementById('result-errors-container').classList.add('d-none');
                    }
                } else {
                    Swal.fire('Lỗi máy chủ', result.message || 'Lỗi không xác định khi lưu dữ liệu.', 'error').then(() => {
                        goToStep(3);
                    });
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Lỗi kết nối', 'Không thể kết nối tới máy chủ.', 'error').then(() => {
                    goToStep(3);
                });
            }
        }

        // ── Reset wizard state ──
        function resetImportWizard() {
            _importFile = null;
            _excelHeaders = [];
            _excelRows = [];
            _mappings = {};
            _parsedRecords = [];
            _currentStep = 1;

            document.getElementById('excelFileInput').value = '';
            document.getElementById('selected-file-info').classList.add('d-none');
            document.getElementById('btn-import-next').disabled = true;
            document.getElementById('preview-validation-alert').classList.add('d-none');
            
            document.getElementById('dropzone').style.borderColor = '#0d9488';
            document.getElementById('dropzone').style.background = '#f0fdfa';

            goToStep(1);
        }

        // Prevent default drag & drop behaviors on window to allow drop zone to handle it
        window.addEventListener("dragover", function(e) {
            e.preventDefault();
        }, false);
        window.addEventListener("drop", function(e) {
            e.preventDefault();
        }, false);
    </script>
@endsection

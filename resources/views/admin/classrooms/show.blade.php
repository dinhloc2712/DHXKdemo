@extends('layouts.admin')

@section('title', $classroom->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">
                <span class="badge me-2 px-3 py-1"
                    style="background:#4e73df; font-size:1rem; border-radius:10px;">{{ $classroom->code }}</span>
                {{ $classroom->name }}
            </h1>
            <p class="mb-0 text-muted small">
                <i class="fas fa-user-tie me-1"></i> GVCN: <strong>{{ $classroom->teacher->name ?? '—' }}</strong>
                @if ($classroom->room)
                    &bull; <i class="fas fa-door-open me-1"></i> Phòng: <strong>{{ $classroom->room }}</strong>
                @endif
                &bull;
                <span class="badge bg-{{ $classroom->status_color }}">{{ $classroom->status_label }}</span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.classrooms.teaching.index', $classroom) }}" class="btn btn-success rounded-pill px-3">
                <i class="fas fa-chalkboard-teacher me-1"></i> Lịch giảng dạy
            </a>
            <a href="{{ route('admin.classrooms.edit', $classroom) }}" class="btn btn-primary rounded-pill px-3">
                <i class="fas fa-edit me-1"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.classrooms.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Đã có lỗi xảy ra khi lưu dữ liệu:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- ===== THÔNG TIN LỚP (full-width) ===== --}}
    <div class="tech-card mb-4">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding:16px 20px;">
            <h6 class="mb-0 fw-bold text-white"><i class="fas fa-info-circle me-2"></i>Thông tin lớp</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Môn học</div>
                            <div class="fw-semibold">{{ $classroom->subject ?: '—' }}</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Ngày khai giảng</div>
                            <div class="fw-semibold">{{ $classroom->start_date?->format('d/m/Y') ?: '—' }}</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Ngày kết thúc</div>
                            <div class="fw-semibold">{{ $classroom->end_date?->format('d/m/Y') ?: '—' }}</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Sĩ số / Tối đa</div>
                            <div class="fw-semibold">{{ $allStudents->count() }} / {{ $classroom->max_students }}</div>
                        </div>
                    </div>
                    @if ($classroom->notes)
                        <div class="mt-3 p-3 rounded-3" style="background:#f8f9fc;">
                            <div class="small text-muted fw-bold text-uppercase mb-1">Ghi chú</div>
                            <div class="small">{{ $classroom->notes }}</div>
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <div
                        class="small text-muted fw-bold text-uppercase mb-2 d-flex justify-content-between align-items-center">
                        Tiến độ khóa học
                        <a href="{{ route('admin.classrooms.teaching.index', $classroom) }}"
                            class="text-decoration-none small text-primary fw-normal" title="Lịch giảng dạy">Chi tiết</a>
                    </div>
                    @if ($totalSessions > 0)
                        @php
                            $progressPercent = (int) round(($completedSessions / $totalSessions) * 100);
                        @endphp
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted" title="{{ $completedSessions }} buổi đã học">{{ $completedSessions }}
                                buổi</span>
                            <span class="fw-bold text-primary">{{ $progressPercent }}%</span>
                            <span class="text-muted" title="Tổng cộng {{ $totalSessions }} buổi">{{ $totalSessions }}
                                buổi</span>
                        </div>
                        <div class="progress" style="height:10px; border-radius:5px;">
                            <div class="progress-bar bg-primary progress-bar-striped"
                                style="width:{{ $progressPercent }}%;"></div>
                        </div>
                    @else
                        <div class="small text-muted fst-italic">Chưa có dữ liệu lịch dạy (quy trình).</div>
                        <a href="{{ route('admin.classrooms.teaching.index', $classroom) }}"
                            class="btn btn-sm btn-outline-primary mt-2 rounded-pill px-3">Tạo quy trình ngay</a>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <div class="row g-4 mt-1">
        {{-- Nhật ký điểm danh --}}
        <div class="col-lg-6">
            <div class="tech-card">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding:16px 20px;">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <h6 class="mb-0 fw-bold text-white text-nowrap"><i class="fas fa-history me-2"></i>Điểm danh gần đây
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-white bg-opacity-25 rounded-pill">{{ count($recentAttendances) }}
                                buổi</span>
                            @if (!$allStudents->isEmpty())
                                <button type="button" class="btn btn-sm fw-bold d-flex align-items-center gap-1"
                                    style="background:rgba(255,255,255,.2); color:#fff; border:1.5px solid rgba(255,255,255,.4); border-radius:8px; white-space:nowrap;"
                                    data-bs-toggle="modal" data-bs-target="#attendanceModal">
                                    <i class="fas fa-clipboard-check"></i>
                                    <span class="d-none d-sm-inline">Điểm danh</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#f8f9fc; font-size:.75rem; text-transform:uppercase; color:#6c757d;">
                                <tr>
                                    <th class="ps-4">Ngày</th>
                                    <th>Cữ/Buổi</th>
                                    <th>Hiện diện</th>
                                    <th>Ghi chú buổi học</th>
                                    <th class="text-end pe-4">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAttendances as $att)
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary">{{ $att->date->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($att->session)
                                                <span
                                                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">{{ $att->session }}</span>
                                            @else
                                                <span class="badge bg-light text-dark">Nguyên ngày</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success"
                                                title="Có mặt">{{ $att->present_count }}</span>
                                            @if ($att->late_count)
                                                <span class="badge bg-warning bg-opacity-10 text-warning"
                                                    title="Đi trễ">{{ $att->late_count }}</span>
                                            @endif
                                            @if ($att->absent_count)
                                                <span class="badge bg-danger bg-opacity-10 text-danger"
                                                    title="Vắng">{{ $att->absent_count }}</span>
                                            @endif
                                        </td>
                                        <td class="small text-muted text-truncate" style="max-width:150px;">
                                            {{ $att->note ?: '—' }}</td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-info rounded-3 px-2 py-1"
                                                title="Xem chi tiết"
                                                onclick="openAttendanceViewModal({{ $att->id }}, '{{ $att->date->format('Y-m-d') }}', '{{ addslashes($att->session ?? '') }}', '{{ addslashes($att->note ?? '') }}')">
                                                <i class="fas fa-eye small me-1"></i>Xem chi tiết
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted small">
                                            <i class="fas fa-clipboard-list fa-2x opacity-25 mb-2 d-block"></i>
                                            Chưa có nhật ký điểm danh.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Thống kê điểm số --}}
        <div class="col-lg-6">
            <div class="tech-card h-100">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); padding:16px 20px;">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <h6 class="mb-0 fw-bold text-white text-nowrap"><i class="fas fa-chart-line me-2"></i>Thống kê
                            điểm số</h6>
                        @if (!$allStudents->isEmpty())
                            <button type="button" class="btn btn-sm fw-bold d-flex align-items-center gap-1"
                                style="background:rgba(255,255,255,.2); color:#fff; border:1.5px solid rgba(255,255,255,.4); border-radius:8px; white-space:nowrap;"
                                data-bs-toggle="modal" data-bs-target="#gradeModal">
                                <i class="fas fa-star-half-alt"></i>
                                <span class="d-none d-sm-inline">Nhập điểm</span>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body p-3">
                    @forelse($grades as $type => $group)
                        <div class="mb-4 last-child-mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="small fw-bold text-uppercase text-muted mb-0">
                                    {{ $type }}
                                </h6>
                                <div>
                                    <span class="badge bg-light text-dark border px-2 me-1">{{ $group->count() }} học viên
                                        đã có điểm</span>
                                    <button class="btn btn-sm btn-outline-info rounded-3 px-2 py-0"
                                        style="padding-top: 2px; padding-bottom: 2px;" title="Xem chi tiết"
                                        onclick="openGradeViewModal('{{ $type }}')">
                                        <i class="fas fa-eye small"></i>
                                    </button>
                                </div>
                            </div>

                            @php
                                $totalSum = 0;
                                $validCount = 0;
                                foreach ($group as $item) {
                                    if (is_array($item->scores)) {
                                        $studentScore = 0;
                                        $studentMax = 0;
                                        foreach ($item->scores as $col) {
                                            $studentScore += floatval($col['score'] ?? 0);
                                            $studentMax += floatval($col['max_score'] ?? 10);
                                        }
                                        if ($studentMax > 0) {
                                            $totalSum += $studentScore / $studentMax;
                                            $validCount++;
                                        }
                                    }
                                }
                                $avgPct = $validCount > 0 ? ($totalSum / $validCount) * 100 : 0;
                                $color = $avgPct >= 80 ? 'success' : ($avgPct >= 50 ? 'warning' : 'danger');
                            @endphp

                            <div class="d-flex align-items-center gap-3">
                                <div class="progress flex-grow-1"
                                    style="height:10px; border-radius:5px; background: #e9ecef;">
                                    <div class="progress-bar bg-{{ $color }} progress-bar-striped progress-bar-animated"
                                        role="progressbar" style="width:{{ $avgPct }}%"></div>
                                </div>
                                <div class="text-end" style="min-width:65px;">
                                    <span
                                        class="fw-bold text-{{ $color }} fs-5">{{ number_format($avgPct, 1) }}%</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted small">
                            <i class="fas fa-star-half-alt fa-2x opacity-25 mb-2 d-block"></i>
                            Chưa có dữ liệu thống kê điểm số.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ===== BẢNG TỔNG KẾT CUỐI KỲ ===== --}}
    <div class="tech-card mt-4 mb-4 shadow-sm border-0">
        <div class="tech-header"
            style="background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%); padding:20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center gap-2">
                    <i class="fas fa-graduation-cap bg-white bg-opacity-25 rounded-circle p-2"
                        style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"></i>
                    Bảng điểm tổng kết khóa học (30-50-20)
                </h6>
                <button type="button"
                    class="btn btn-sm btn-light fw-bold text-primary shadow-sm px-3 border-0 py-2 rounded-3"
                    data-bs-toggle="modal" data-bs-target="#configFinalGradeModal">
                    <i class="fas fa-cog me-1"></i>
                    @if ($savedFinalGrades->count() > 0)
                        Thiết lập & Tính lại điểm
                    @else
                        Thiết lập thành phần điểm
                    @endif
                </button>
            </div>
        </div>
        <div class="card-body p-4 bg-white">
            @if ($savedFinalGrades->count() > 0)
                <div
                    class="alert alert-info border-0 shadow-sm rounded-3 py-2 mb-4 bg-opacity-10 bg-info d-flex align-items-center">
                    <i class="fas fa-check-circle me-2 text-info fs-5"></i>
                    <div>
                        <small class="fw-bold d-block">Dữ liệu hiện tại:</small>
                        <small>Kết quả bên dưới là điểm <strong>Chính thức</strong> đã được lưu. Bạn có thể thay đổi cấu
                            hình và tính toán lại nếu muốn cập nhật.</small>
                    </div>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:.9rem;">
                    @php
                        $dCols30 = [];
                        $dCols50 = [];
                        if ($savedFinalGrades->count() > 0) {
                            $savedConfig = $savedFinalGrades->first()->config;
                            if (is_string($savedConfig)) {
                                $savedConfig = json_decode($savedConfig, true);
                            }
                            $dCols30 = $savedConfig['checks30'] ?? [];
                            $dCols50 = $savedConfig['checks50'] ?? [];
                        }
                    @endphp
                    <thead id="final-grades-thead"
                        style="background:#f8f9fc; font-size:.7rem; text-transform:uppercase; color:#4e73df; border-bottom: 2px solid #e3e6f0;">
                        <tr>
                            <th class="ps-3 py-3" style="width:50px;">#</th>
                            <th class="py-3">Học viên</th>

                            @foreach ($dCols30 as $c30)
                                @php $cName = explode('||', $c30); @endphp
                                <th class="py-3 text-center" style="background:#e8f4fc; font-size:.65rem;">
                                    {{ end($cName) }} (30%)</th>
                            @endforeach
                            <th class="py-3 text-center">QT (30%)</th>

                            @foreach ($dCols50 as $c50)
                                @php $cName = explode('||', $c50); @endphp
                                <th class="py-3 text-center" style="background:#fce8fa; font-size:.65rem;">
                                    {{ end($cName) }} (50%)</th>
                            @endforeach
                            <th class="py-3 text-center">CK (50%)</th>

                            <th class="py-3 text-center">CC (20%)</th>
                            <th class="py-3 text-center">Tổng Kết (100)</th>
                            <th class="pe-3 py-3 text-end" style="width:160px;">Đánh giá</th>
                        </tr>
                    </thead>
                    <tbody id="final-grades-tbody">
                        @forelse($savedFinalGrades as $index => $fg)
                            @php
                                $fgDetails = is_string($fg->details)
                                    ? json_decode($fg->details, true)
                                    : $fg->details ?? [];
                            @endphp
                            <tr data-sid="{{ $fg->student_id }}" data-s30="{{ $fg->score_30 }}"
                                data-s50="{{ $fg->score_50 }}" data-s20="{{ $fg->score_20 }}"
                                data-total="{{ $fg->total_score }}" data-details="{{ json_encode($fgDetails) }}">
                                <td class="ps-3 text-muted small">{{ $index + 1 }}</td>
                                <td class="fw-semibold">
                                    {{ optional($fg->student)->full_name ?? 'N/A (Đã xóa)' }} <br>
                                    <small class="text-muted">{{ optional($fg->student)->student_code ?? '' }}</small>
                                </td>

                                @foreach ($dCols30 as $c30)
                                    <td class="text-center" style="background:#f2f9ff;">
                                        {{ isset($fgDetails[$c30]) ? number_format($fgDetails[$c30], 1) : '-' }}
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <span class="fw-bold text-primary">{{ number_format($fg->score_30, 1) }}</span>
                                </td>

                                @foreach ($dCols50 as $c50)
                                    <td class="text-center" style="background:#fff2fd;">
                                        {{ isset($fgDetails[$c50]) ? number_format($fgDetails[$c50], 1) : '-' }}
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <span class="fw-bold text-primary">{{ number_format($fg->score_50, 1) }}</span>
                                </td>

                                <td class="text-center">
                                    <span class="fw-bold text-success">{{ number_format($fg->score_20, 1) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="px-2 py-1 rounded-pill bg-dark fw-bold text-white fs-6 d-inline-block"
                                        style="min-width:60px;">
                                        {{ number_format($fg->total_score, 1) }}
                                    </div>
                                </td>
                                <td class="pe-3 text-end">
                                    <span
                                        class="badge bg-{{ $fg->total_score >= 50 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $fg->total_score >= 50 ? 'success' : 'danger' }} px-3 py-1 rounded-pill mb-1"
                                        style="font-size:.7rem;">
                                        <i
                                            class="fas {{ $fg->total_score >= 50 ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                        {{ $fg->total_score >= 50 ? 'Đã tốt nghiệp' : 'Chưa tốt nghiệp' }}
                                    </span>
                                    <br>
                                    <span class="badge bg-primary rounded-pill px-2" style="font-size: 0.6rem;">Đã chốt
                                        {{ $fg->created_at->format('d/m') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="mb-2"><i class="fas fa-calculator fa-3x opacity-10"></i></div>
                                    <small class="d-block mb-1">Chưa có kết quả tổng kết nào được chốt cho lớp này.</small>
                                    <small>Vui lòng bấm <strong>Thiết lập thành phần điểm</strong> để bắt đầu tính
                                        toán.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="final-save-container" class="mt-4 text-center {{ $savedFinalGrades->count() > 0 ? '' : 'd-none' }}">
                <div class="d-flex justify-content-center align-items-center flex-wrap gap-3">
                    <button class="btn btn-success fw-bold px-5 py-3 rounded-pill shadow-lg border-0"
                        onclick="saveFinalGrades()"
                        style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                        <i class="fas fa-save me-2"></i>
                        {{ $savedFinalGrades->count() > 0 ? 'Cập nhật kết quả' : 'Lưu kết quả chính thức' }}
                    </button>

                    @if ($savedFinalGrades->count() > 0)
                        <div class="dropdown">
                            <button class="btn btn-outline-dark fw-bold px-4 py-3 rounded-pill border-2" type="button"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-file-export me-2"></i> Xuất dữ liệu
                            </button>
                            <ul class="dropdown-menu shadow-lg border-0 mt-2">
                                <li><a class="dropdown-item py-2 fw-semibold" href="#"><i
                                            class="fas fa-file-excel me-2 text-success"></i> Xuất Excel (.xlsx)</a></li>
                                <li><a class="dropdown-item py-2 fw-semibold" href="#"><i
                                            class="fas fa-file-pdf me-2 text-danger"></i> Xuất PDF (.pdf)</a></li>
                            </ul>
                        </div>
                    @endif
                </div>
                @if ($savedFinalGrades->count() > 0)
                    <div class="mt-3 text-muted" style="font-size: 0.75rem;">
                        <i class="fas fa-history me-1"></i> Lần cuối cập nhật bởi:
                        <strong>{{ $savedFinalGrades->first()->recorder->name ?? 'Hệ thống' }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== DANH SÁCH HỌC VIÊN (full-width) ===== --}}
    <div class="tech-card mt-4">
        <div class="tech-header"
            style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding:20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center gap-2">
                    <i class="fas fa-users bg-white bg-opacity-25 rounded-circle p-2"
                        style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"></i>
                    Danh sách học viên
                    <span class="badge bg-white bg-opacity-25 rounded-pill ms-1">{{ $allStudents->count() }} học
                        viên</span>
                </h6>

                <form method="GET" action="{{ request()->url() }}" class="d-flex align-items-center flex-wrap gap-2">
                    {{-- Per page --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size:.65rem;">Hiển thị</small>
                        <select name="per_page"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width:auto;box-shadow:none;cursor:pointer;" onchange="this.form.submit()">
                            @foreach ([10, 20, 50] as $pp)
                                <option value="{{ $pp }}" {{ $perPage == $pp ? 'selected' : '' }}>
                                    {{ $pp }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex:1;min-width:200px;max-width:280px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index:5;"></i>
                            <input type="text" name="search"
                                class="form-control form-control-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tìm tên, mã, SĐT..." value="{{ $search }}">
                        </div>
                    </div>

                    {{-- Lọc trạng thái --}}
                    <div class="dropdown">
                        <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1 text-secondary"></i>
                            @if ($statusFilter)
                                <span class="text-primary">Đã lọc</span>
                            @else
                                Lọc
                            @endif
                        </button>
                        <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="min-width:220px;">
                            <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Trạng thái học
                                viên</h6>
                            <select name="status_filter" class="form-select form-select-sm mb-3">
                                <option value="">-- Tất cả --</option>
                                <option value="active" {{ $statusFilter == 'active' ? 'selected' : '' }}>Đang học</option>
                                <option value="dropped" {{ $statusFilter == 'dropped' ? 'selected' : '' }}>Bỏ học</option>
                                <option value="graduated" {{ $statusFilter == 'graduated' ? 'selected' : '' }}>Tốt nghiệp
                                </option>
                            </select>
                            <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">Áp dụng</button>
                            @if ($statusFilter || $search)
                                <a href="{{ request()->url() }}"
                                    class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </div>

                    {{-- Hidden sort inputs --}}
                    <input type="hidden" name="sort" value="{{ $sortCol }}">
                    <input type="hidden" name="order" value="{{ $sortOrder }}">
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            @if ($allStudents->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-user-slash fa-2x opacity-30 mb-2 d-block"></i>
                    <p class="mb-0">Chưa có học viên nào trong lớp.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:.9rem;">
                        <thead style="background:#f8f9fc;font-size:.75rem;text-transform:uppercase;color:#6c757d;">
                            <tr>
                                <th class="ps-4 py-3">#</th>
                                <th class="py-3">
                                    @php $nOrd = ($sortCol==='full_name' && $sortOrder==='asc') ? 'desc' : 'asc'; @endphp
                                    <a href="?{{ http_build_query(array_merge(request()->query(), ['sort' => 'full_name', 'order' => $nOrd])) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Họ và tên @if ($sortCol === 'full_name')
                                            <i
                                            class="fas fa-sort-{{ $sortOrder === 'asc' ? 'up' : 'down' }} text-primary fa-xs"></i>@else<i
                                                class="fas fa-sort text-secondary fa-xs opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th class="py-3">
                                    @php $nOrd = ($sortCol==='student_code' && $sortOrder==='asc') ? 'desc' : 'asc'; @endphp
                                    <a href="?{{ http_build_query(array_merge(request()->query(), ['sort' => 'student_code', 'order' => $nOrd])) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Mã HV @if ($sortCol === 'student_code')
                                            <i
                                            class="fas fa-sort-{{ $sortOrder === 'asc' ? 'up' : 'down' }} text-primary fa-xs"></i>@else<i
                                                class="fas fa-sort text-secondary fa-xs opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th class="py-3">SĐT</th>
                                <th class="py-3">
                                    @php $nOrd = ($sortCol==='enrolled_at' && $sortOrder==='asc') ? 'desc' : 'asc'; @endphp
                                    <a href="?{{ http_build_query(array_merge(request()->query(), ['sort' => 'enrolled_at', 'order' => $nOrd])) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Ngày nhập học @if ($sortCol === 'enrolled_at')
                                            <i
                                            class="fas fa-sort-{{ $sortOrder === 'asc' ? 'up' : 'down' }} text-primary fa-xs"></i>@else<i
                                                class="fas fa-sort text-secondary fa-xs opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th class="py-3">
                                    @php $nOrd = ($sortCol==='status' && $sortOrder==='asc') ? 'desc' : 'asc'; @endphp
                                    <a href="?{{ http_build_query(array_merge(request()->query(), ['sort' => 'status', 'order' => $nOrd])) }}"
                                        class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                        Trạng thái @if ($sortCol === 'status')
                                            <i
                                            class="fas fa-sort-{{ $sortOrder === 'asc' ? 'up' : 'down' }} text-primary fa-xs"></i>@else<i
                                                class="fas fa-sort text-secondary fa-xs opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th class="py-3" style="width: 140px;">Thái độ</th>
                                <th class="py-3 text-end px-4">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $i => $s)
                                <tr id="row-student-{{ $s->id }}">
                                    <td class="ps-4 text-muted small">{{ $students->firstItem() + $i }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $s->full_name }}</div>
                                        @if ($s->student_phone)
                                            <div class="text-muted small">{{ $s->student_phone }}</div>
                                        @endif
                                    </td>
                                    <td><span
                                            class="badge bg-light text-dark border px-2">{{ $s->student_code ?: '—' }}</span>
                                    </td>
                                    <td class="small text-muted">{{ $s->student_phone ?: '—' }}</td>
                                    <td class="small text-muted">
                                        {{ $s->pivot->enrolled_at ? \Carbon\Carbon::parse($s->pivot->enrolled_at)->format('d/m/Y') : '—' }}
                                    </td>
                                    <td>
                                        @php
                                            $pivotStatus = $s->pivot->status ?? 'active';
                                            $pivotLabel = match ($pivotStatus) {
                                                'active' => 'Đang học',
                                                'dropped' => 'Bỏ học',
                                                'graduated' => 'Tốt nghiệp',
                                                default => $pivotStatus,
                                            };
                                            $pivotColor = match ($pivotStatus) {
                                                'active' => 'success',
                                                'dropped' => 'danger',
                                                'graduated' => 'primary',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span
                                            class="badge bg-{{ $pivotColor }} bg-opacity-15 text-white rounded-pill px-2">{{ $pivotLabel }}</span>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm attitude-select fw-bold border-0" 
                                                style="width: 125px; border-radius: 8px; font-size: 0.8rem; box-shadow: none; cursor: pointer;"
                                                data-student-id="{{ $s->id }}">
                                            <option value="" class="text-muted">-- Chưa ĐG --</option>
                                            <option value="5" {{ ($s->pivot->attitude ?? null) == 5 ? 'selected' : '' }}>Xuất sắc</option>
                                            <option value="4" {{ ($s->pivot->attitude ?? null) == 4 ? 'selected' : '' }}>Tốt</option>
                                            <option value="3" {{ ($s->pivot->attitude ?? null) == 3 ? 'selected' : '' }}>Khá</option>
                                            <option value="2" {{ ($s->pivot->attitude ?? null) == 2 ? 'selected' : '' }}>Trung bình</option>
                                            <option value="1" {{ ($s->pivot->attitude ?? null) == 1 ? 'selected' : '' }}>Yếu</option>
                                        </select>
                                    </td>
                                    <td class="px-4 text-end">
                                                <a href="{{ route('admin.processing.show', $s) }}"
            class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
            style="width:32px;height:32px;" title="Xem chi tiết">
            <i class="fas fa-eye"></i>
        </a>
        
        <a href="{{ route('admin.processing.id-card', $s) }}"
            class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
            style="width:32px;height:32px;" title="Xem thẻ học viên">
            <i class="fas fa-id-card"></i> 
        </a>
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="removeStudent({{ $classroom->id }}, {{ $s->id }}, this)"
                                            title="Bỏ học viên khỏi lớp">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-search fa-2x opacity-25 mb-2 d-block"></i>
                                        Không tìm thấy học viên nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($students->hasPages())
                    <div class="p-3 border-top">{{ $students->links() }}</div>
                @endif
            @endif
        </div>
    </div>


    <div class="modal fade" id="attendanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content tech-card border-0 shadow-lg" style="border-radius:16px;">
                <div class="modal-header border-bottom-0 px-4 py-4"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border-radius: 16px 16px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1">
                            <i class="fas fa-clipboard-check me-2"></i>Điểm danh học viên
                        </h5>
                        <p class="small text-white-50 mb-0">
                            Lớp: {{ $classroom->name }} &bull; <span id="att-date-label" class="text-white"></span>
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Ngày điểm danh</label>
                            <input type="date" id="att-date" class="form-control"
                                value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Cữ/Buổi</label>
                            <select id="att-session" class="form-select">
                                <option value="Sáng">Sáng</option>
                                <option value="Chiều">Chiều</option>
                                <option value="Tối">Tối</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Ghi chú buổi học</label>
                            <input type="text" id="att-note" class="form-control"
                                placeholder="VD: Buổi 5 — Ngữ pháp N5...">
                        </div>
                    </div>

                    {{-- Nút chọn nhanh --}}
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3"
                            onclick="markAll('present')">
                            <i class="fas fa-check me-1"></i>Có mặt tất cả
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                            onclick="markAll('absent')">
                            <i class="fas fa-times me-1"></i>Vắng tất cả
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.9rem;">
                            <thead style="background:#f8f9fc; font-size:.75rem; text-transform:uppercase; color:#6c757d;">
                                <tr>
                                    <th class="ps-3 py-2">#</th>
                                    <th class="py-2">Họ và tên</th>
                                    <th class="py-2">Mã HV</th>
                                    <th class="py-2 text-center" style="min-width:150px;">Trạng thái</th>
                                    <th class="py-2">Ghi chú HV</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classroom->students as $i => $s)
                                    <tr>
                                        <td class="ps-3 text-muted small">{{ $i + 1 }}</td>
                                        <td class="fw-semibold">{{ $s->full_name }}</td>
                                        <td><span
                                                class="badge bg-light text-dark border">{{ $s->student_code ?: '—' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group attendance-toggle" role="group"
                                                data-student-id="{{ $s->id }}">
                                                <input type="radio" class="btn-check" name="att_{{ $s->id }}"
                                                    id="att_p_{{ $s->id }}" value="present" checked
                                                    autocomplete="off">
                                                <label class="btn btn-sm btn-outline-success"
                                                    for="att_p_{{ $s->id }}" title="Có mặt">
                                                    <i class="fas fa-check"></i>
                                                </label>

                                                <input type="radio" class="btn-check" name="att_{{ $s->id }}"
                                                    id="att_l_{{ $s->id }}" value="late" autocomplete="off">
                                                <label class="btn btn-sm btn-outline-warning"
                                                    for="att_l_{{ $s->id }}" title="Đi trễ">
                                                    <i class="fas fa-clock"></i>
                                                </label>

                                                <input type="radio" class="btn-check" name="att_{{ $s->id }}"
                                                    id="att_a_{{ $s->id }}" value="absent" autocomplete="off">
                                                <label class="btn btn-sm btn-outline-danger"
                                                    for="att_a_{{ $s->id }}" title="Vắng">
                                                    <i class="fas fa-times"></i>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                id="att_note_{{ $s->id }}" placeholder="Ghi chú...">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4 pt-3 d-flex justify-content-between bg-white"
                    style="border-radius:0 0 16px 16px;">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm"
                        style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border:none;"
                        onclick="submitAttendance()">
                        <i class="fas fa-save me-1"></i> Lưu điểm danh
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL XEM ĐIỂM DANH (READ-ONLY) ===================== --}}
    <div class="modal fade" id="viewAttendanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content tech-card border-0 shadow-lg" style="border-radius:16px;">
                <div class="modal-header border-bottom-0 px-4 py-4"
                    style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); border-radius: 16px 16px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1">
                            <i class="fas fa-eye me-2"></i>Chi tiết điểm danh
                        </h5>
                        <p class="small text-white-50 mb-0">
                            Lớp: {{ $classroom->name }} &bull; <span id="view-att-date-label" class="text-white"></span>
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Ngày điểm danh</label>
                            <input type="text" id="view-att-date" class="form-control" readonly disabled>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Cữ/Buổi</label>
                            <input type="text" id="view-att-session" class="form-control" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Ghi chú buổi học</label>
                            <input type="text" id="view-att-note" class="form-control" readonly disabled
                                placeholder="Tải dữ liệu...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.9rem;">
                            <thead style="background:#f8f9fc; font-size:.75rem; text-transform:uppercase; color:#6c757d;">
                                <tr>
                                    <th class="ps-3 py-2">#</th>
                                    <th class="py-2">Họ và tên</th>
                                    <th class="py-2">Mã HV</th>
                                    <th class="py-2 text-center" style="min-width:150px;">Trạng thái</th>
                                    <th class="py-2">Ghi chú HV</th>
                                </tr>
                            </thead>
                            <tbody id="view-att-tbody">
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted"><i
                                            class="fas fa-spinner fa-spin me-2"></i>Đang tải dữ liệu điểm danh...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4 pt-3 d-flex justify-content-end bg-white"
                    style="border-radius:0 0 16px 16px;">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold shadow-sm"
                        data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL NHẬP ĐIỂM ===================== --}}
    <div class="modal fade" id="gradeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content tech-card border-0 shadow-lg" style="border-radius:16px;">
                <div class="modal-header border-bottom-0 px-4 py-4"
                    style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); border-radius: 16px 16px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1">
                            <i class="fas fa-star-half-alt me-2"></i>Nhập điểm học viên
                        </h5>
                        <p class="small text-white-50 mb-0">Thiết lập điểm số các kỳ cho lớp {{ $classroom->name }}</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted text-uppercase">Mẫu cấu trúc điểm</label>
                            <select id="grade-config" class="form-select fw-semibold ps-3"
                                style="border: 1.5px solid #d1d3e2; border-radius: 8px;">
                                <option value="">-- Chọn mẫu cấu trúc --</option>
                                @foreach ($gradeConfigs as $config)
                                    <option value="{{ $config->id }}" data-group="{{ $config->group_name }}">
                                        {{ $config->group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tên bài thi / Đợt thi cụ
                                thể</label>
                            <input type="text" id="grade-exam-name" class="form-control fw-bold ps-3"
                                placeholder="VD: Kiểm tra cuối khóa lần 1, Quiz 1..."
                                style="border: 1.5px solid #d1d3e2; border-radius: 8px;">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted text-uppercase">Ngày thi</label>
                            <input type="date" id="grade-date" class="form-control ps-3"
                                value="{{ now()->format('Y-m-d') }}"
                                style="border: 1.5px solid #d1d3e2; border-radius: 8px;">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.9rem;">
                            <thead style="background:#f8f9fc; font-size:.75rem; text-transform:uppercase; color:#6c757d;"
                                id="grade-thead">
                                <tr>
                                    <th class="ps-3 py-2">#</th>
                                    <th class="py-2">Họ và tên</th>
                                    <th class="py-2">Mã HV</th>
                                    <th class="py-2 text-center" style="min-width:120px;">Cột điểm</th>
                                    <th class="py-2">Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody id="grade-tbody">
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Vui lòng chọn Đợt thi / Cấu
                                        trúc điểm.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Summary --}}
                    <div class="mt-3 p-3 rounded-3 d-flex gap-4" style="background:#f8f9fc;">
                        <div class="text-center">
                            <div class="fw-bold text-primary fs-5" id="grade-avg">—</div>
                            <div class="small text-muted">Điểm TB</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold text-success fs-5" id="grade-max">—</div>
                            <div class="small text-muted">Cao nhất</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold text-danger fs-5" id="grade-min">—</div>
                            <div class="small text-muted">Thấp nhất</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold text-warning fs-5" id="grade-pass">—</div>
                            <div class="small text-muted">Đạt (≥5)</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4 pt-3 d-flex justify-content-between bg-white"
                    style="border-radius:0 0 16px 16px;">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-warning rounded-pill px-5 fw-bold shadow-sm text-white"
                        style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); border:none;"
                        onclick="submitGrades()">
                        <i class="fas fa-save me-1"></i> Lưu điểm
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL XEM ĐIỂM SỐ (READ-ONLY) ===================== --}}
    <div class="modal fade" id="viewGradeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content tech-card border-0 shadow-lg" style="border-radius:16px;">
                <div class="modal-header border-bottom-0 px-4 py-4"
                    style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); border-radius: 16px 16px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1">
                            <i class="fas fa-eye me-2"></i>Chi tiết điểm số
                        </h5>
                        <p class="small text-white-50 mb-0">Lớp: {{ $classroom->name }} &bull; <span
                                id="view-grade-title" class="text-white"></span></p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:.9rem;">
                            <thead style="background:#f8f9fc; font-size:.75rem; text-transform:uppercase; color:#6c757d;"
                                id="view-grade-thead">
                                <tr>
                                    <th class="ps-3 py-2">#</th>
                                    <th class="py-2">Họ và tên</th>
                                    <th class="py-2">Mã HV</th>
                                    <!-- Dynamic Columns -->
                                    <th class="py-2">Ngày thi</th>
                                    <th class="py-2">Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody id="view-grade-tbody">
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted"><i
                                            class="fas fa-spinner fa-spin me-2"></i>Đang tải dữ liệu...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Summary --}}
                    <div class="mt-3 p-3 rounded-3 d-flex gap-4" style="background:#f8f9fc;">
                        <div class="text-center">
                            <div class="fw-bold text-primary fs-5" id="view-grade-avg">—</div>
                            <div class="small text-muted">Điểm TB</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold text-success fs-5" id="view-grade-max">—</div>
                            <div class="small text-muted">Cao nhất</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold text-danger fs-5" id="view-grade-min">—</div>
                            <div class="small text-muted">Thấp nhất</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold text-warning fs-5" id="view-grade-pass">—</div>
                            <div class="small text-muted" id="view-grade-pass-label">Đạt</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4 pt-3 d-flex justify-content-end bg-white"
                    style="border-radius:0 0 16px 16px;">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold shadow-sm"
                        data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // ── Cập nhật label ngày điểm danh ──
        const attDateInput = document.getElementById('att-date');
        const attDateLabel = document.getElementById('att-date-label');

        const enrolledStudents = @json($allStudents);
        const gradesData = @json($grades);
        const gradeConfigs = @json($gradeConfigs);

        // Render input dynamically when config changes
        document.getElementById('grade-config')?.addEventListener('change', function() {
            const configId = this.value;
            const thead = document.getElementById('grade-thead');
            const tbody = document.getElementById('grade-tbody');
            const examNameInput = document.getElementById('grade-exam-name');

            if (!configId) {
                examNameInput.value = '';
                thead.innerHTML =
                    `<tr><th class="ps-3 py-2">#</th><th class="py-2">Họ và tên</th><th class="py-2">Mã HV</th><th class="py-2 text-center" style="min-width:120px;">Cột điểm</th><th class="py-2">Ghi chú</th></tr>`;
                tbody.innerHTML =
                    `<tr><td colspan="5" class="text-center py-4 text-muted">Vui lòng chọn Đợt thi / Cấu trúc điểm.</td></tr>`;
                document.getElementById('grade-avg').textContent = '—';
                document.getElementById('grade-max').textContent = '—';
                document.getElementById('grade-min').textContent = '—';
                document.getElementById('grade-pass').textContent = '—';
                return;
            }

            const config = gradeConfigs.find(c => c.id == configId);
            const columns = config.columns || [];

            // Auto-fill exam name if empty
            if (config) {
                examNameInput.value = config.group_name;
            }

            let headHtml =
                `<tr><th class="ps-3 py-2">#</th><th class="py-2">Họ và tên</th><th class="py-2">Mã HV</th>`;
            columns.forEach(col => {
                headHtml +=
                    `<th class="py-2 text-center" style="min-width:100px;">${col.name} <br><small class="fw-normal text-muted">(/${col.max_score||10})</small></th>`;
            });
            headHtml += `<th class="py-2">Ghi chú</th></tr>`;
            thead.innerHTML = headHtml;

            let bodyHtml = '';
            enrolledStudents.forEach((student, index) => {
                let colsHtml = columns.map(col => `
                    <td class="text-center">
                        <input type="number" class="form-control form-control-sm text-center grade-input fw-bold"
                            data-student="${student.id}" data-col="${col.name}" data-max="${col.max_score||10}"
                            min="0" max="${col.max_score||10}" step="0.1" placeholder="—"
                            style="width:70px; margin:0 auto; border-radius:8px; font-size:1rem;">
                    </td>
                `).join('');

                bodyHtml += `
                    <tr>
                        <td class="ps-3 text-muted small">${index + 1}</td>
                        <td class="fw-semibold">${student.full_name}</td>
                        <td><span class="badge bg-light text-dark border">${student.student_code || '—'}</span></td>
                        ${colsHtml}
                        <td>
                            <input type="text" class="form-control form-control-sm" id="grade_note_${student.id}" placeholder="Ghi chú...">
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = bodyHtml;
        });

        function openGradeViewModal(type) {
            const gradeModal = new bootstrap.Modal(document.getElementById('viewGradeModal'));
            const tbody = document.getElementById('view-grade-tbody');
            const thead = document.getElementById('view-grade-thead');
            const group = gradesData[type] || [];

            if (group.length === 0) {
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center py-4 text-muted">Không có dữ liệu điểm.</td></tr>';
                gradeModal.show();
                return;
            }

            document.getElementById('view-grade-title').textContent = type;

            let configId = group[0].classroom_grades_config_id;
            let config = gradeConfigs.find(c => c.id == configId);
            let columns = config ? (config.columns || []) : [];

            if (columns.length === 0 && group[0].scores) {
                Object.keys(group[0].scores).forEach(k => {
                    columns.push({
                        name: k,
                        max_score: group[0].scores[k].max_score || 10
                    });
                });
            }

            let headHtml = `<tr><th class="ps-3 py-2">#</th><th class="py-2">Họ và tên</th><th class="py-2">Mã HV</th>`;
            columns.forEach(col => {
                headHtml +=
                    `<th class="py-2 text-center" style="min-width:100px;">${col.name} <br><small class="fw-normal text-muted">(/${col.max_score||10})</small></th>`;
            });
            headHtml += `<th class="py-2">Ngày thi</th><th class="py-2">Ghi chú</th></tr>`;
            thead.innerHTML = headHtml;

            let html = '';
            let validPcts = [];

            enrolledStudents.forEach((student, index) => {
                const record = group.find(g => g.student_id === student.id);
                let dateText = '—';
                let noteText = '';

                let colsHtml = '';
                if (record && record.scores) {
                    let totalS = 0;
                    let totalM = 0;
                    columns.forEach(col => {
                        let cell = record.scores[col.name];
                        if (cell) {
                            let ss = parseFloat(cell.score);
                            totalS += ss;
                            totalM += (parseFloat(cell.max_score) || 10);
                            let scoreText = ss % 1 === 0 ? ss : ss.toFixed(1);
                            colsHtml +=
                                `<td class="text-center"><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1" style="font-size:.9rem; border-radius:8px;">${scoreText}</span></td>`;
                        } else {
                            colsHtml += `<td class="text-center text-muted">—</td>`;
                        }
                    });

                    if (totalM > 0) validPcts.push((totalS / totalM) * 100);

                    if (record.graded_at) {
                        const d = new Date(record.graded_at);
                        dateText = d.toLocaleDateString('vi-VN');
                    }
                    noteText = record.note || '';
                } else {
                    columns.forEach(() => colsHtml += `<td class="text-center text-muted">—</td>`);
                }

                html += `
                    <tr>
                        <td class="ps-3 text-muted small">${index + 1}</td>
                        <td class="fw-semibold">${student.full_name}</td>
                        <td><span class="badge bg-light text-dark border">${student.student_code || '—'}</span></td>
                        ${colsHtml}
                        <td class="text-muted small">${dateText}</td>
                        <td><span class="small text-muted">${noteText}</span></td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;

            if (validPcts.length > 0) {
                const avg = validPcts.reduce((a, b) => a + b, 0) / validPcts.length;
                const max = Math.max(...validPcts);
                const min = Math.min(...validPcts);
                const passCount = validPcts.filter(v => v >= 50).length;

                document.getElementById('view-grade-avg').textContent = avg.toFixed(1) + '%';
                document.getElementById('view-grade-max').textContent = max.toFixed(1) + '%';
                document.getElementById('view-grade-min').textContent = min.toFixed(1) + '%';
                document.getElementById('view-grade-pass').textContent = passCount + '/' + validPcts.length;
                document.getElementById('view-grade-pass-label').textContent = 'Đạt (≥50%)';
            } else {
                ['view-grade-avg', 'view-grade-max', 'view-grade-min', 'view-grade-pass'].forEach(id => document
                    .getElementById(id).textContent = '—');
                document.getElementById('view-grade-pass-label').textContent = 'Đạt';
            }

            gradeModal.show();
        }

        function updateAttLabel() {
            if (attDateInput && attDateLabel) {
                const d = new Date(attDateInput.value);
                attDateLabel.textContent = d.toLocaleDateString('vi-VN', {
                    weekday: 'long',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            }
        }
        attDateInput?.addEventListener('change', updateAttLabel);
        updateAttLabel();

        // ── Chọn nhanh điểm danh ──
        function markAll(status) {
            document.querySelectorAll(`#attendanceModal input[value="${status}"]`).forEach(r => {
                r.checked = true;
            });
        }

        // ── Gửi điểm danh (AJAX thực tế) ──
        function submitAttendance() {
            const dateInput = document.getElementById('att-date');
            const noteInput = document.getElementById('att-note');
            const sessionInput = document.getElementById('att-session');
            const date = dateInput ? dateInput.value : '';
            if (!date) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Vui lòng chọn ngày điểm danh!'
                });
                return;
            }

            const rows = [];
            document.querySelectorAll('#attendanceModal .attendance-toggle').forEach(group => {
                const sidRaw = group.dataset.studentId || group.getAttribute('data-student-id');
                const sid = parseInt(sidRaw, 10);
                const checkedInput = group.querySelector('input[type="radio"]:checked') || group.querySelector('input:checked');
                const status = checkedInput ? checkedInput.value : 'present';
                const noteEl = document.getElementById('att_note_' + sidRaw);
                const note = noteEl ? noteEl.value : '';

                if (!isNaN(sid) && sid > 0) {
                    rows.push({
                        student_id: sid,
                        status: status || 'present',
                        note: note || ''
                    });
                }
            });

            if (rows.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Không tìm thấy danh sách học viên để điểm danh!'
                });
                return;
            }

            Swal.fire({
                title: 'Xác nhận',
                text: 'Lưu kết quả điểm danh ngày ' + (new Date(date)).toLocaleDateString('vi-VN') + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Đúng, lưu ngay',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = document.querySelector('button[onclick="submitAttendance()"]');
                    const originalText = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

                    fetch(`/admin/classrooms/{{ $classroom->id }}/attendance`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                date,
                                note: noteInput.value,
                                session: sessionInput.value,
                                rows
                            }),
                        })
                        .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
                        .then(res => {
                            if (res.ok && res.data.success) {
                                bootstrap.Modal.getInstance(document.getElementById('attendanceModal')).hide();
                                Toast.fire({
                                    icon: 'success',
                                    title: res.data.message
                                });
                                setTimeout(() => location.reload(), 1000);
                            } else {
                                showAjaxError(res.data, 'Không thể lưu điểm danh.');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: 'Đã có lỗi xảy ra khi gửi dữ liệu.'
                            });
                        })
                        .finally(() => {
                            btn.disabled = false;
                            btn.innerHTML = originalText;
                        });
                }
            });
        }

        // ── Xem chi tiết điểm danh (Read-Only) ──
        const recentAttendancesObj = @json($recentAttendances);

        function openAttendanceViewModal(attId, dateStr, session, note) {
            // Hiển thị modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewAttendanceModal'));

            // Tìm dữ liệu attendance
            const att = recentAttendancesObj.find(a => a.id === attId);

            // Format ngày để hiển thị label
            const dStr = dateStr + 'T00:00:00';
            const d = new Date(dStr);
            document.getElementById('view-att-date-label').textContent = isNaN(d) ? dateStr : d.toLocaleDateString(
                'vi-VN', {
                    weekday: 'long',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });

            document.getElementById('view-att-date').value = dateStr;
            document.getElementById('view-att-session').value = session || 'Nguyên ngày';
            document.getElementById('view-att-note').value = note || 'Không có ghi chú';

            const tbody = document.getElementById('view-att-tbody');

            if (!att) {
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Không tìm thấy dữ liệu.</td></tr>';
                viewModal.show();
                return;
            }

            let html = '';
            enrolledStudents.forEach((student, index) => {
                // Find student record in att
                const record = att.attendance_students.find(s => s.student_id === student.id);
                const status = record ? record.status : 'absent';
                const sNote = record ? (record.note || '') : '';

                let checkP = status === 'present' ? 'checked' : '';
                let checkL = status === 'late' ? 'checked' : '';
                let checkA = status === 'absent' ? 'checked' : '';

                html += `
                    <tr>
                        <td class="ps-3 text-muted small">${index + 1}</td>
                        <td class="fw-semibold">${student.full_name}</td>
                        <td><span class="badge bg-light text-dark border">${student.student_code || '—'}</span></td>
                        <td class="text-center">
                            <div class="btn-group attendance-toggle">
                                <input type="radio" class="btn-check" disabled ${checkP}>
                                <label class="btn btn-sm ${checkP ? 'btn-success' : 'btn-outline-success'} disabled" style="opacity: ${checkP ? 1 : 0.5}" title="Có mặt"><i class="fas fa-check"></i></label>
                                
                                <input type="radio" class="btn-check" disabled ${checkL}>
                                <label class="btn btn-sm ${checkL ? 'btn-warning text-white' : 'btn-outline-warning'} disabled" style="opacity: ${checkL ? 1 : 0.5}" title="Đi trễ"><i class="fas fa-clock"></i></label>
                                
                                <input type="radio" class="btn-check" disabled ${checkA}>
                                <label class="btn btn-sm ${checkA ? 'btn-danger' : 'btn-outline-danger'} disabled" style="opacity: ${checkA ? 1 : 0.5}" title="Vắng"><i class="fas fa-times"></i></label>
                            </div>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" value="${sNote}" readonly disabled>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
            viewModal.show();
        }

        // ── Tính thống kê điểm tự động ──
        document.addEventListener('input', function(e) {
            if (!e.target.classList.contains('grade-input')) return;
            const map = {};
            document.querySelectorAll('.grade-input').forEach(inp => {
                const sid = inp.dataset.student;
                const max = parseFloat(inp.dataset.max) || 10;
                const val = parseFloat(inp.value);
                if (!map[sid]) map[sid] = {
                    s: 0,
                    m: 0,
                    hasVal: false
                };
                if (!isNaN(val)) {
                    map[sid].s += val;
                    map[sid].m += max;
                    map[sid].hasVal = true;
                }
            });
            let validPcts = [];
            Object.values(map).forEach(o => {
                if (o.hasVal && o.m > 0) validPcts.push((o.s / o.m) * 100);
            });

            if (validPcts.length === 0) {
                ['grade-avg', 'grade-max', 'grade-min', 'grade-pass'].forEach(id => document.getElementById(id)
                    .textContent = '—');
                return;
            }

            const avg = validPcts.reduce((a, b) => a + b, 0) / validPcts.length;
            const max = Math.max(...validPcts);
            const min = Math.min(...validPcts);
            const passCount = validPcts.filter(v => v >= 50).length;

            document.getElementById('grade-avg').textContent = avg.toFixed(1) + '%';
            document.getElementById('grade-max').textContent = max.toFixed(1) + '%';
            document.getElementById('grade-min').textContent = min.toFixed(1) + '%';
            document.getElementById('grade-pass').textContent = passCount + '/' + validPcts.length;
        });

        // ── Gửi điểm (AJAX thực tế) ──
        function submitGrades() {
            const configId = document.getElementById('grade-config').value;
            const examName = document.getElementById('grade-exam-name').value.trim();
            const date = document.getElementById('grade-date').value;
            const config = gradeConfigs.find(c => c.id == configId);

            if (!config) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Vui lòng chọn Mẫu cấu trúc điểm!'
                });
                document.getElementById('grade-config').focus();
                return;
            }

            if (!examName) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Vui lòng nhập Tên bài thi / Đợt thi!'
                });
                document.getElementById('grade-exam-name').focus();
                return;
            }

            const rowsMap = {};
            document.querySelectorAll('.grade-input').forEach(inp => {
                const sid = inp.dataset.student;
                const colName = inp.dataset.col;
                const maxScore = parseFloat(inp.dataset.max) || 10;

                if (inp.value !== '') {
                    if (!rowsMap[sid]) {
                        rowsMap[sid] = {
                            student_id: sid,
                            note: document.getElementById('grade_note_' + sid)?.value || '',
                            scores: {}
                        };
                    }
                    rowsMap[sid].scores[colName] = {
                        score: parseFloat(inp.value),
                        max_score: maxScore
                    };
                }
            });

            const rows = Object.values(rowsMap);
            if (rows.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Vui lòng nhập điểm cho ít nhất một học viên!'
                });
                return;
            }

            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

            fetch(`/admin/classrooms/{{ $classroom->id }}/grades`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        classroom_grades_config_id: config.id,
                        grade_type: examName,
                        graded_at: date,
                        rows,
                    }),
                })
                .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
                .then(res => {
                    if (res.ok && res.data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('gradeModal')).hide();
                        Toast.fire({
                            icon: 'success',
                            title: res.data.message
                        });
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showAjaxError(res.data, 'Không thể lưu điểm.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: 'Đã có lỗi xảy ra khi gửi dữ liệu.'
                    });
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
        }

        const studentFinalData = @json($studentFinalData);

        function calculateFinalGrades() {
            const checks30 = Array.from(document.querySelectorAll('.final-col-check-30:checked')).map(c => c.value);
            const checks50 = Array.from(document.querySelectorAll('.final-col-check-50:checked')).map(c => c.value);
            const tbody = document.getElementById('final-grades-tbody');
            const thead = document.getElementById('final-grades-thead');

            if (checks30.length === 0 && checks50.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Vui lòng chọn ít nhất một cột điểm cho mốc 30% hoặc 50%!'
                });
                return;
            }

            // Rebuild the header to show dynamic columns
            let dTh30 = '';
            checks30.forEach(c => {
                const cName = c.split('||')[1];
                dTh30 +=
                    `<th class="py-3 text-center" style="background:#e8f4fc; font-size:.65rem;">${cName} (30%)</th>`;
            });
            let dTh50 = '';
            checks50.forEach(c => {
                const cName = c.split('||')[1];
                dTh50 +=
                    `<th class="py-3 text-center" style="background:#fce8fa; font-size:.65rem;">${cName} (50%)</th>`;
            });

            thead.innerHTML = `
                <tr>
                    <th class="ps-3 py-3" style="width:50px;">#</th>
                    <th class="py-3">Học viên</th>
                    ${dTh30}
                    <th class="py-3 text-center text-primary">QT (30%)</th>
                    ${dTh50}
                    <th class="py-3 text-center text-primary">CK (50%)</th>
                    <th class="py-3 text-center text-success">CC (20%)</th>
                    <th class="py-3 text-center">Tổng Kết (100)</th>
                    <th class="pe-3 py-3 text-end" style="width:160px;">Đánh giá</th>
                </tr>
            `;

            let html = '';
            let index = 1;

            for (const [sid, data] of Object.entries(studentFinalData)) {
                let detailsObj = {};

                // Tính điểm 30%
                let s30_earned = 0,
                    s30_total = 0;
                let td30 = '';
                checks30.forEach(key => {
                    const parts = key.split('||');
                    let score = null;
                    if (data.exams[parts[0]] && data.exams[parts[0]][parts[1]]) {
                        score = data.exams[parts[0]][parts[1]].s;
                        s30_earned += data.exams[parts[0]][parts[1]].s;
                        s30_total += data.exams[parts[0]][parts[1]].m;
                    }
                    detailsObj[key] = score;
                    td30 +=
                        `<td class="text-center" style="background:#f2f9ff;">${score !== null ? score.toFixed(1) : '-'}</td>`;
                });
                let score30 = s30_total > 0 ? (s30_earned / s30_total) * 100 : 0;

                // Tính điểm 50%
                let s50_earned = 0,
                    s50_total = 0;
                let td50 = '';
                checks50.forEach(key => {
                    const parts = key.split('||');
                    let score = null;
                    if (data.exams[parts[0]] && data.exams[parts[0]][parts[1]]) {
                        score = data.exams[parts[0]][parts[1]].s;
                        s50_earned += data.exams[parts[0]][parts[1]].s;
                        s50_total += data.exams[parts[0]][parts[1]].m;
                    }
                    detailsObj[key] = score;
                    td50 +=
                        `<td class="text-center" style="background:#fff2fd;">${score !== null ? score.toFixed(1) : '-'}</td>`;
                });
                let score50 = s50_total > 0 ? (s50_earned / s50_total) * 100 : 0;

                let score20 = data.attendance || 0;

                // Weighted total
                let total = (score30 * 0.3) + (score50 * 0.5) + (score20 * 0.2);

                let statusClass = total >= 50 ? 'success' : 'danger';
                let statusText = total >= 50 ? 'Đạt' : 'Chưa đạt';

                html += `
                    <tr data-sid="${sid}" 
                        data-s30="${score30.toFixed(2)}" 
                        data-s50="${score50.toFixed(2)}" 
                        data-s20="${score20.toFixed(2)}" 
                        data-total="${total.toFixed(2)}"
                        data-details='${JSON.stringify(detailsObj)}'
                        style="background-color: rgba(255, 193, 7, 0.05);">
                        <td class="ps-3 text-muted small">${index++}</td>
                        <td class="fw-semibold">${data.name} <br><small class="text-muted">${data.code}</small></td>
                        ${td30}
                        <td class="text-center">
                            <span class="fw-bold ${checks30.length > 0 ? 'text-primary' : 'text-muted'}">${score30.toFixed(1)}</span>
                            ${checks30.length > 0 ? '<br><small class="text-muted">x 0.3</small>' : ''}
                        </td>
                        ${td50}
                        <td class="text-center">
                            <span class="fw-bold ${checks50.length > 0 ? 'text-primary' : 'text-muted'}">${score50.toFixed(1)}</span>
                            ${checks50.length > 0 ? '<br><small class="text-muted">x 0.5</small>' : ''}
                        </td>
                        <td class="text-center">
                            <span class="fw-bold text-success">${score20.toFixed(1)}</span>
                            <br><small class="text-muted">x 0.2</small>
                        </td>
                        <td class="text-center">
                            <div class="px-2 py-1 rounded-pill bg-light border fw-bold text-dark fs-6 d-inline-block" style="min-width:60px;">
                                ${total.toFixed(1)}
                            </div>
                        </td>
                        <td class="pe-3 text-end">
                            <span class="badge bg-${statusClass} bg-opacity-10 text-${statusClass} px-3 py-1 rounded-pill mb-1" style="font-size:.75rem;">
                                <i class="fas ${total >= 50 ? 'fa-check-circle' : 'fa-times-circle'} me-1"></i> ${statusText}
                            </span>
                            <br>
                            <span class="badge bg-warning text-dark rounded-pill px-2" style="font-size: 0.6rem;"><i class="fas fa-clock me-1"></i> Dự kiến (Chưa lưu)</span>
                        </td>
                    </tr>
                `;
            }

            tbody.innerHTML = html;

            // Hiện nút lưu
            document.getElementById('final-save-container').classList.remove('d-none');

            // Tự động cuộn xuống bảng kết quả để người dùng thấy
            tbody.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });

            // Đóng modal
            const modalEl = document.getElementById('configFinalGradeModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        }

        /** AJAX: Lưu điểm tổng hợp */
        function saveFinalGrades() {
            const rows = [];
            const tbody = document.getElementById('final-grades-tbody');
            tbody.querySelectorAll('tr').forEach(tr => {
                const sid = tr.dataset.sid;
                const s30 = tr.dataset.s30;
                const s50 = tr.dataset.s50;
                const s20 = tr.dataset.s20;
                const total = tr.dataset.total;
                let details = null;
                try {
                    details = JSON.parse(tr.dataset.details);
                } catch (e) {}

                if (sid && total) {
                    rows.push({
                        student_id: sid,
                        score_30: s30,
                        score_50: s50,
                        score_20: s20,
                        total: total,
                        details: details
                    });
                }
            });

            if (rows.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thông báo',
                    text: 'Không có dữ liệu để lưu!'
                });
                return;
            }

            // Tạo ghi chú từ các cột đã chọn
            const checks30 = Array.from(document.querySelectorAll('.final-col-check-30:checked')).map(c => c.value);
            const checks50 = Array.from(document.querySelectorAll('.final-col-check-50:checked')).map(c => c.value);
            const notes = `Tỉ lệ 30% (Cột: ${checks30.join(', ')}) + 50% (Cột: ${checks50.join(', ')}) + 20% Chuyên cần.`;

            Swal.fire({
                title: 'Xác nhận lưu điểm',
                text: 'Hệ thống sẽ lưu điểm Tổng Kết cho toàn bộ học viên trong danh sách. Bạn có chắc chắn?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Đồng ý lưu',
                cancelButtonText: 'Kiểm tra lại'
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = document.querySelector('button[onclick="saveFinalGrades()"]');
                    const originalHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang lưu...';

                    fetch(`/admin/classrooms/{{ $classroom->id }}/final-grades`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                config: {
                                    checks30,
                                    checks50
                                },
                                notes: notes,
                                rows: rows
                            }),
                        })
                        .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
                        .then(res => {
                            if (res.ok && res.data.success) {
                                Toast.fire({
                                    icon: 'success',
                                    title: res.data.message
                                });
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                showAjaxError(res.data, 'Có lỗi xảy ra khi lưu điểm.');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: 'Lỗi kết nối máy chủ.'
                            });
                        })
                        .finally(() => {
                            btn.disabled = false;
                            btn.innerHTML = originalHtml;
                        });
                }
            });
        }

        // ── Helper hiển thị lỗi AJAX chi tiết ──
        function showAjaxError(data, defaultMsg = 'Đã có lỗi xảy ra.') {
            let errorMessages = [];

            if (data && data.errors && typeof data.errors === 'object') {
                Object.values(data.errors).forEach(err => {
                    if (Array.isArray(err)) {
                        err.forEach(msg => errorMessages.push(msg));
                    } else if (typeof err === 'string') {
                        errorMessages.push(err);
                    }
                });
            }

            if (errorMessages.length === 0 && data && data.message) {
                errorMessages.push(data.message);
            }

            if (errorMessages.length === 0) {
                errorMessages.push(defaultMsg);
            }

            const htmlContent = `
                <div class="text-start">
                    <ul class="mb-0 ps-3 text-danger">
                        ${errorMessages.map(msg => `<li class="mb-1">${msg}</li>`).join('')}
                    </ul>
                </div>
            `;

            Swal.fire({
                icon: 'error',
                title: 'Lỗi khi lưu dữ liệu',
                html: htmlContent,
                confirmButtonText: 'Đóng'
            });
        }

        // ── Toast helper ──
        function showToast(icon, title) {
            Toast.fire({
                icon: icon,
                title: title
            });
        }

        function removeStudent(classroomId, studentId, btn) {
            Swal.fire({
                title: 'Xác nhận xóa',
                html: `
                    <div class="text-start">
                        <p class="mb-3 text-muted">Học viên sẽ bị xóa hẳn khỏi lớp học này. Bạn có chắc chắn?</p>
                        <label class="form-label small fw-bold text-muted mb-1">Cập nhật trạng thái học tập của học viên: <span class="text-danger">*</span></label>
                        <select id="swal-study-status" class="form-select mb-2">
                            <option value="">-- Chọn trạng thái học tập --</option>
                            <option value="Đang học">Đang học</option>
                            <option value="Bảo lưu">Bảo lưu</option>
                            <option value="Đã tốt nghiệp">Đã tốt nghiệp</option>
                            <option value="Nghỉ học">Nghỉ học</option>
                        </select>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                confirmButtonText: 'Đúng, xóa khỏi lớp',
                cancelButtonText: 'Hủy',
                preConfirm: () => {
                    const status = Swal.getPopup().querySelector('#swal-study-status').value;
                    if (!status) {
                        Swal.showValidationMessage(`Vui lòng chọn trạng thái học tập cho học viên!`);
                        return false;
                    }
                    return { studyStatus: status };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const studyStatus = result.value.studyStatus;
                    btn.disabled = true;
                    fetch(`/admin/classrooms/${classroomId}/remove-student`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                student_id: studentId,
                                study_status: studyStatus
                            }),
                        })
                        .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
                        .then(res => {
                            if (res.ok && res.data.success) {
                                const row = document.getElementById('row-student-' + studentId);
                                if (row) {
                                    row.style.transition = 'opacity 0.3s ease';
                                    row.style.opacity = '0';
                                    setTimeout(() => row.remove(), 300);
                                }
                                Toast.fire({
                                    icon: 'success',
                                    title: 'Đã xóa học viên khỏi lớp.'
                                });
                            } else {
                                btn.disabled = false;
                                showAjaxError(res.data, 'Không thể thực hiện tác vụ xóa học viên.');
                            }
                        })
                        .catch(err => {
                            btn.disabled = false;
                            console.error(err);
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: 'Không thể thực hiện tác vụ này.'
                            });
                        });
                }
            });
        }

        function styleAttitudeSelect(select) {
            const val = select.value;
            if (val === '5') {
                select.style.backgroundColor = '#d1e7dd';
                select.style.color = '#0f5132';
            } else if (val === '4') {
                select.style.backgroundColor = '#cfe2ff';
                select.style.color = '#084298';
            } else if (val === '3') {
                select.style.backgroundColor = '#fff3cd';
                select.style.color = '#664d03';
            } else if (val === '2') {
                select.style.backgroundColor = '#e2e3e5';
                select.style.color = '#41464b';
            } else if (val === '1') {
                select.style.backgroundColor = '#f8d7da';
                select.style.color = '#842029';
            } else {
                select.style.backgroundColor = '#f8f9fc';
                select.style.color = '#6c757d';
            }
        }

        document.querySelectorAll('.attitude-select').forEach(select => {
            styleAttitudeSelect(select);
            
            select.addEventListener('change', function() {
                styleAttitudeSelect(this);
                const studentId = this.dataset.studentId;
                const attitude = this.value;

                fetch(`/admin/classrooms/{{ $classroom->id }}/update-attitude`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        student_id: studentId,
                        attitude: attitude || null
                    }),
                })
                .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
                .then(res => {
                    if (res.ok && res.data.success) {
                        Toast.fire({
                            icon: 'success',
                            title: res.data.message
                        });
                    } else {
                        showAjaxError(res.data, 'Không thể cập nhật thái độ học tập.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: 'Đã xảy ra lỗi khi kết nối với máy chủ.'
                    });
                });
            });
        });
    </script>

    {{-- MODAL CẤU HÌNH ĐIỂM TỔNG KẾT --}}
    <div class="modal fade" id="configFinalGradeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white p-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-cog me-2"></i>Thiết lập thành phần điểm tổng kết</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase mb-2">Mốc 30% (Quá
                                trình)</label>
                            <div class="bg-white border rounded p-3 shadow-sm"
                                style="max-height: 350px; overflow-y: auto; border: 1.5px solid #d1d3e2 !important;">
                                @forelse($availableExamColumns as $exam => $cols)
                                    <div class="fw-bold small text-dark mb-1 d-flex align-items-center">
                                        <span class="badge bg-primary me-2"
                                            style="width:4px; height:12px; padding:0;"></span>
                                        {{ $exam }}
                                    </div>
                                    @foreach ($cols as $col)
                                        <div class="form-check ms-3 mb-1">
                                            <input class="form-check-input final-col-check-30" type="checkbox"
                                                value="{{ $exam }}||{{ $col }}"
                                                id="m30_{{ $loop->parent->index }}_{{ $loop->index }}">
                                            <label class="form-check-label small" style="cursor:pointer;"
                                                for="m30_{{ $loop->parent->index }}_{{ $loop->index }}">{{ $col }}</label>
                                        </div>
                                    @endforeach
                                    <hr class="my-2 opacity-25">
                                @empty
                                    <div class="text-center py-3 text-muted small italic">Chưa có dữ liệu bài thi</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase mb-2">Mốc 50% (Cuối
                                kỳ)</label>
                            <div class="bg-white border rounded p-3 shadow-sm"
                                style="max-height: 350px; overflow-y: auto; border: 1.5px solid #d1d3e2 !important;">
                                @forelse($availableExamColumns as $exam => $cols)
                                    <div class="fw-bold small text-dark mb-1 d-flex align-items-center">
                                        <span class="badge bg-primary me-2"
                                            style="width:4px; height:12px; padding:0;"></span>
                                        {{ $exam }}
                                    </div>
                                    @foreach ($cols as $col)
                                        <div class="form-check ms-3 mb-1">
                                            <input class="form-check-input final-col-check-50" type="checkbox"
                                                value="{{ $exam }}||{{ $col }}"
                                                id="m50_{{ $loop->parent->index }}_{{ $loop->index }}">
                                            <label class="form-check-label small" style="cursor:pointer;"
                                                for="m50_{{ $loop->parent->index }}_{{ $loop->index }}">{{ $col }}</label>
                                        </div>
                                    @endforeach
                                    <hr class="my-2 opacity-25">
                                @empty
                                    <div class="text-center py-3 text-muted small italic">Chưa có dữ liệu bài thi</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white p-3">
                    <div class="me-auto">
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Cách tính: Tổng điểm / Tổng mốc
                            tối
                            đa</small>
                    </div>
                    <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary fw-bold px-4" onclick="calculateFinalGrades()">
                        <i class="fas fa-calculator me-1"></i> Xác nhận & Tính điểm
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

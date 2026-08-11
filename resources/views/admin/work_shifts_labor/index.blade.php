@extends('layouts.admin')

@section('title', 'Cài đặt Ca làm - Lao động')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Cài đặt Ca làm - Lao động</h1>
            <p class="mb-0 text-muted small">Quản lý các ca làm việc và cài đặt giờ cho lao động xuất khẩu</p>
        </div>
    </div>
    <style>
        .attendance-table th, .attendance-table td {
            font-size: 0.8rem;
            padding: 8px 10px;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            border: 1px solid #e9ecef;
        }
        .attendance-table th.sticky-col, .attendance-table td.sticky-col {
            position: sticky;
            left: 0;
            background-color: #fff;
            z-index: 10;
            text-align: left;
            border-right: 2px solid #dee2e6;
            min-width: 150px;
        }
        .attendance-table th.sticky-col-second, .attendance-table td.sticky-col-second {
            position: sticky;
            left: 150px;
            background-color: #fff;
            z-index: 10;
            text-align: left;
            border-right: 2px solid #dee2e6;
            min-width: 130px;
        }
        .attendance-table tr:hover td.sticky-col, .attendance-table tr:hover td.sticky-col-second {
            background-color: #f8f9fa !important;
        }
        .attendance-cell {
            min-width: 45px;
            font-weight: 600;
        }
        /* Cell statuses */
        .cell-late {
            background-color: #fffbeb !important; /* light yellow */
            color: #d97706 !important;
        }
        .cell-under8 {
            background-color: #f3f4f6 !important; /* light grey */
            color: #4b5563 !important;
        }
        .cell-full8 {
            background-color: #f0fdf4 !important; /* light green */
            color: #16a34a !important;
        }
        .cell-absent {
            background-color: #fef2f2 !important; /* light red */
            color: #dc2626 !important;
        }
        .conclusion-badge {
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 600;
        }
        .badge-success-custom {
            background-color: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        .badge-danger-custom {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }
        .badge-warning-custom {
            background-color: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }
    </style>

    @php
        $firstTabId = 'shifts';
    @endphp

    <div class="mb-4">
        <ul class="nav nav-pills nav-pills-tech" id="workShiftLaborTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link mt-2" id="shifts-tab" data-bs-toggle="tab" data-bs-target="#shifts"
                    type="button" role="tab">
                    <i class="fas fa-clock"></i> Danh sách ca làm
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link mt-2" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance"
                    type="button" role="tab">
                    <i class="fas fa-calendar-check"></i> Bảng chấm công
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="workShiftLaborTabsContent">

        {{-- Tab: Danh sách ca làm --}}
        <div class="tab-pane fade" id="shifts" role="tabpanel" tabindex="0">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form thêm ca mới --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0"><i class="fas fa-plus-circle me-2 text-primary"></i>Thêm ca làm mới</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.work-shifts-labor.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Tên ca</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Ca sáng, Ca chiều..." value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Giờ bắt đầu</label>
                                <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
                                    value="{{ old('start_time', '08:00') }}" required>
                                @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Giờ kết thúc</label>
                                <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
                                    value="{{ old('end_time', '17:00') }}" required>
                                @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Nới rộng vào (phút)</label>
                                <div class="input-group">
                                    <input type="number" name="late_tolerance_minutes" class="form-control" min="0" max="120"
                                        value="{{ old('late_tolerance_minutes', 0) }}">
                                    <span class="input-group-text">phút</span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Nới rộng ra (phút)</label>
                                <div class="input-group">
                                    <input type="number" name="early_leave_tolerance_minutes" class="form-control" min="0" max="120"
                                        value="{{ old('early_leave_tolerance_minutes', 0) }}">
                                    <span class="input-group-text">phút</span>
                                </div>
                            </div>
                            <div class="col-md-1 d-flex align-items-end gap-2">
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input" type="checkbox" name="is_overtime" value="1"
                                        id="is_overtime_new" {{ old('is_overtime') ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="is_overtime_new">OT</label>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">
                                    <i class="fas fa-plus me-2"></i>Thêm ca
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Danh sách ca hiện có --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0"><i class="fas fa-list me-2 text-primary"></i>Danh sách ca làm ({{ $shifts->count() }})</h6>
                </div>
                <div class="card-body p-0">
                    @if($shifts->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-clock fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Chưa có ca làm nào. Hãy thêm ca làm đầu tiên.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4">Tên ca</th>
                                        <th>Giờ bắt đầu</th>
                                        <th>Giờ kết thúc</th>
                                        <th>Nới rộng vào</th>
                                        <th>Nới rộng ra</th>
                                        <th>Loại</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end px-4">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($shifts as $shift)
                                        <tr>
                                            <td class="px-4 fw-semibold">{{ $shift->name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</td>
                                            <td>{{ $shift->late_tolerance_minutes }} phút</td>
                                            <td>{{ $shift->early_leave_tolerance_minutes }} phút</td>
                                            <td>
                                                @if($shift->is_overtime)
                                                    <span class="badge bg-warning text-dark">Tăng ca</span>
                                                @else
                                                    <span class="badge bg-info">Thường</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($shift->is_active)
                                                    <span class="badge bg-success">Đang dùng</span>
                                                @else
                                                    <span class="badge bg-secondary">Tạm dừng</span>
                                                @endif
                                            </td>
                                            <td class="text-end px-4">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill"
                                                    data-bs-toggle="modal" data-bs-target="#editShiftModal{{ $shift->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.work-shifts-labor.destroy', $shift) }}" method="POST" class="d-inline"
                                                    onsubmit="return confirm('Xóa ca làm này?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        {{-- Edit Modal --}}
                                        <div class="modal fade" id="editShiftModal{{ $shift->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content border-0 shadow rounded-4">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-bold">
                                                            <i class="fas fa-edit me-2 text-primary"></i>Sửa ca làm
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('admin.work-shifts-labor.update', $shift) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <div class="modal-body p-4">
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold small text-muted text-uppercase">Tên ca</label>
                                                                    <input type="text" name="name" class="form-control" value="{{ $shift->name }}" required>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label fw-semibold small text-muted text-uppercase">Giờ bắt đầu</label>
                                                                    <input type="time" name="start_time" class="form-control"
                                                                        value="{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}" required>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label fw-semibold small text-muted text-uppercase">Giờ kết thúc</label>
                                                                    <input type="time" name="end_time" class="form-control"
                                                                        value="{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}" required>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label fw-semibold small text-muted text-uppercase">Nới rộng vào (phút)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" name="late_tolerance_minutes" class="form-control"
                                                                            min="0" max="120" value="{{ $shift->late_tolerance_minutes }}">
                                                                        <span class="input-group-text">phút</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label fw-semibold small text-muted text-uppercase">Nới rộng ra (phút)</label>
                                                                    <div class="input-group">
                                                                        <input type="number" name="early_leave_tolerance_minutes" class="form-control"
                                                                            min="0" max="120" value="{{ $shift->early_leave_tolerance_minutes }}">
                                                                        <span class="input-group-text">phút</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-check form-switch mt-4">
                                                                        <input class="form-check-input" type="checkbox" name="is_overtime"
                                                                            value="1" id="ot_{{ $shift->id }}" {{ $shift->is_overtime ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="ot_{{ $shift->id }}">Tăng ca (OT)</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-check form-switch mt-4">
                                                                        <input class="form-check-input" type="checkbox" name="is_active"
                                                                            value="1" id="active_{{ $shift->id }}" {{ $shift->is_active ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="active_{{ $shift->id }}">Đang hoạt động</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0">
                                                            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Hủy</button>
                                                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                                                                <i class="fas fa-save me-2"></i>Lưu thay đổi
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tab: Bảng chấm công --}}
        <div class="tab-pane fade" id="attendance" role="tabpanel" tabindex="0">
            
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <form action="{{ request()->url() }}" method="GET" class="row g-3 align-items-center">
                        <input type="hidden" name="tab" value="attendance">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-1">Chọn Tháng</label>
                            <select name="month" class="form-select rounded-3">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-1">Chọn Năm</label>
                            <select name="year" class="form-select rounded-3">
                                @for ($y = date('Y') - 3; $y <= date('Y') + 1; $y++)
                                    <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end" style="height: 58px;">
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold w-100">
                                <i class="fas fa-filter me-2"></i> Lọc bảng công
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-calendar-check me-2 text-primary"></i>
                        Bảng chấm công tháng {{ $selectedMonth }}/{{ $selectedYear }} ({{ count($timesheetData) }} lao động)
                        @if(request()->filled('worker_id'))
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2">Đang lọc theo lao động</span>
                            <a href="{{ route('admin.work-shifts-labor.index', array_merge(request()->except('worker_id'), ['tab' => 'attendance'])) }}" class="btn btn-sm btn-link text-danger p-0 ms-1 fw-bold" style="text-decoration: none; font-size: 0.8rem;">
                                <i class="fas fa-times-circle"></i> Hủy lọc
                            </a>
                        @endif
                    </h6>
                    <div class="d-flex gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-2 small">Đủ 8h</span>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-2 small">Đi muộn</span>
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-2 small">&lt; 8h</span>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-2 small">Vắng</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(empty($timesheetData))
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Không có dữ liệu lao động nào.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 attendance-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sticky-col px-4 text-center">Họ tên lao động</th>
                                        <th class="sticky-col-second text-center">Kết luận</th>
                                        <th class="text-center">Tổng công</th>
                                        @foreach($monthDays as $day)
                                            <th class="text-center" style="min-width: 45px;">
                                                <div class="fw-bold">{{ $day->format('d') }}</div>
                                                <div class="small text-muted">{{ $day->locale('vi')->minDayName }}</div>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($timesheetData as $row)
                                        <tr>
                                            <td class="sticky-col px-4 fw-semibold text-dark">
                                                {{ $row['worker']->name }}
                                                <div class="small text-muted" style="font-size: 10px;">ID: {{ $row['worker']->id }}</div>
                                            </td>
                                            <td class="sticky-col-second px-2">
                                                @foreach (explode(', ', $row['conclusion']) as $part)
                                                    @php
                                                        $badgeClass = 'bg-secondary text-white';
                                                        if ($part === 'Đạt chuẩn') {
                                                            $badgeClass = 'badge-success-custom';
                                                        } elseif ($part === 'Có đi muộn') {
                                                            $badgeClass = 'badge-warning-custom';
                                                        } elseif ($part === 'Không đủ 8 tiếng' || $part === 'Không liên tục') {
                                                            $badgeClass = 'badge-danger-custom';
                                                        }
                                                    @endphp
                                                    <span class="conclusion-badge {{ $badgeClass }} d-inline-block">{{ $part }}</span>
                                                @endforeach
                                            </td>
                                            <td class="text-center fw-bold text-primary">
                                                {{ number_format($row['total_cong'], 2) }}
                                            </td>
                                            @foreach($monthDays as $day)
                                                @php
                                                    $dayData = $row['days'][$day->format('Y-m-d')];
                                                    $cellClass = 'cell-absent';
                                                    $cellText = '-';
                                                    $tooltip = 'Không chấm công';

                                                    if (!$dayData['is_absent']) {
                                                        $hours = $dayData['hours'];
                                                        $cellText = number_format($hours, 1) . 'h';
                                                        
                                                        if ($dayData['is_late']) {
                                                            $cellClass = 'cell-late';
                                                            $tooltip = 'Đi muộn';
                                                        } elseif ($hours < 8) {
                                                            $cellClass = 'cell-under8';
                                                            $tooltip = 'Làm không đủ 8h';
                                                        } else {
                                                            $cellClass = 'cell-full8';
                                                            $tooltip = 'Làm đủ 8h';
                                                        }

                                                        $record = $dayData['record'];
                                                        if ($record && $record->check_in) {
                                                            $inStr = $record->check_in->format('H:i');
                                                            $outStr = $record->check_out ? $record->check_out->format('H:i') : '--:--';
                                                            $tooltip .= " (Vào: $inStr - Ra: $outStr)";
                                                        }
                                                    }
                                                @endphp
                                                <td class="attendance-cell {{ $cellClass }}" data-bs-toggle="tooltip" title="{{ $tooltip }}">
                                                    {{ $cellText }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
    <script>
        const firstTabId = '{{ $firstTabId }}';

        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            const tabFromUrl = urlParams.get('tab');

            let tabToActivate = null;
            if (tabFromUrl) {
                tabToActivate = document.querySelector('#workShiftLaborTabs button[data-bs-target="#' + tabFromUrl + '"]');
            }
            if (!tabToActivate) {
                tabToActivate = document.querySelector('#workShiftLaborTabs button[data-bs-target="#' + firstTabId + '"]');
            }
            if (tabToActivate) {
                new bootstrap.Tab(tabToActivate).show();
            }

            document.querySelectorAll('#workShiftLaborTabs button').forEach(function (btn) {
                btn.addEventListener('show.bs.tab', function () {
                    const tabName = btn.getAttribute('data-bs-target').replace('#', '');
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', tabName);
                    window.history.pushState({}, '', url);
                });
            });
        });
    </script>
@endsection

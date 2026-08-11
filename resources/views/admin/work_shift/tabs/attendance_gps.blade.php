<!-- Attendance GPS Dashboard Content -->
<style>
    /* GPS Dashboard Specific Styles */
    .gps-dashboard {
        background-color: #f8fbff;
        border-radius: 1rem;
        padding: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .panel-left {
        background-color: transparent;
    }

    .panel-right {
        background-color: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    /* Panel Left - Map Section */
    .map-header {
        background: #3957c5;
        border-radius: 0.75rem 0.75rem;
        padding: 1rem 1.25rem;
        color: white;
    }

    .map-info {
        background-color: #e6f0fa;
        color: #1a4971;
        padding: 0.75rem 1.25rem;
        font-weight: 600;
        font-size: 0.9rem;
        border-left: 4px solid #3957c5;
        border-radius: 0 0 0.5rem 0.5rem;
        margin-bottom: 1rem;
    }

    .map-container {
        height: 250px;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid #e1e8ed;
        margin-bottom: 1.5rem;
    }

    /* Shift Cards */
    .shift-card {
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .shift-card-success {
        background-color: #d1f2dd;
        border-left: 4px solid #28a745;
    }

    .shift-card-warning {
        background-color: #e5ecd6;
        border-left: 4px solid #ffbc14;
    }

    .shift-title {
        font-weight: bold;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .shift-time-badge {
        background: #3957c5;
        color: white;
        padding: 0.2rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: bold;
        position: absolute;
        top: 1rem;
        right: 1rem;
    }

    .shift-status-success {
        color: #1e7e34;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .shift-status-warning {
        color: #212529;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .shift-details {
        color: #6c757d;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }

    .btn-checkout {
        background-color: #ffbc14;
        color: #000;
        font-weight: bold;
        border: none;
        border-radius: 0.5rem;
        width: 100%;
        padding: 0.6rem;
        margin-top: 1rem;
    }

    /* Panel Right - Calendar Section */
    .calendar-header {
        background-color: #1cc88a;
        padding: 0.75rem 1rem;
        border-radius: 1rem 1rem 0 0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
    }

    .calendar-month {
        color: white;
        font-weight: bold;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .calendar-nav-btn {
        background: white;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1cc88a;
        font-weight: bold;
        cursor: pointer;
    }

    .legend-badge {
        background: white;
        padding: 0.2rem 0.5rem;
        border-radius: 1rem;
        font-size: 0.72rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
    }

    .dot-success {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1cc88a;
    }

    .dot-warning {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #f79c42;
    }

    .dot-danger {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #dc3545;
    }

    /* Calendar Grid */
    .calendar-body {
        padding: 1.5rem;
        overflow-x: auto;
        /* Cho phép scroll ngang */
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.75rem;
        min-width: 800px;
        /* Đảm bảo grid không bị bóp, tạo ra scroll ngang */
    }

    .calendar-day-header {
        text-align: center;
        font-weight: bold;
        color: #6c757d;
        font-size: 0.85rem;
        padding-bottom: 0.5rem;
    }

    .calendar-cell {
        background: white;
        border: 1px solid #edf2f9;
        border-radius: 0.5rem;
        min-height: 100px;
        padding: 0.5rem;
        position: relative;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .calendar-cell.has-data {
        padding: 0.5rem;
    }

    .calendar-date {
        font-weight: bold;
        color: #333;
        font-size: 0.9rem;
    }

    /* Filled Calendar Cell Variants */
    .cell-filled {
        border-radius: 0.5rem;
        padding: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .cell-date-filled {
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .cell-time {
        font-size: 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.15rem;
        font-weight: 600;
    }

    .text-orange {
        color: #f79c42 !important;
    }

    .text-green {
        color: #1cc88a !important;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    /* Tom Select override cho ô chọn nhân viên GPS */
    #gpsUserSelect~.ts-wrapper,
    .ts-wrapper:has(#gpsUserSelect) {
        min-width: 180px;
    }

    #gpsUserSelect~.ts-wrapper .ts-control,
    .ts-wrapper:has(#gpsUserSelect) .ts-control {
        border: 0 !important;
        border-radius: 50rem !important;
        padding: 0.5rem 1rem !important;
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
        font-weight: 700;
        background: white;
    }

    #gpsUserSelect~.ts-wrapper.focus .ts-control,
    .ts-wrapper:has(#gpsUserSelect).focus .ts-control {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, .15) !important;
    }

    /* Beautiful styles for approved leave badges in calendar cell */
    .leave-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.4rem;
        border-radius: 0.35rem;
        font-size: 0.65rem;
        font-weight: 700;
        margin-top: 0.35rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid transparent;
        animation: fadeIn 0.3s ease;
        line-height: 1;
    }
    .badge-paid {
        background-color: #e6fcf5;
        color: #0ca678;
        border-color: #c3fae8;
    }
    .badge-unpaid {
        background-color: #f1f3f5;
        color: #495057;
        border-color: #e9ecef;
    }
    .badge-late {
        background-color: #fff9db;
        color: #f08c00;
        border-color: #fff3bf;
    }
    .badge-overtime {
        background-color: #f3f0ff;
        color: #7048e8;
        border-color: #e5dbff;
    }
    .badge-attendance_clarification {
        background-color: #e3fafc;
        color: #0b7285;
        border-color: #99e9f2;
    }
    .badge-business_trip {
        background-color: #e8f4fd;
        color: #2980b9;
        border-color: #d4e6f4;
    }
    
    /* Table view styling */
    .last-border-none:last-child {
        border-bottom: 0 !important;
        padding-bottom: 0 !important;
    }
    #tableViewContainer {
        max-height: 700px;
        overflow: auto;
    }
    #tableViewContainer .table th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa;
        z-index: 10;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
    }
    
    /* Sticky first 3 columns for Excel grid view */
    .sticky-col-stt {
        position: sticky;
        left: 0;
        z-index: 2;
        background-color: #fff;
        width: 40px;
        min-width: 40px;
        text-align: center;
    }
    .sticky-col-code {
        position: sticky;
        left: 40px;
        z-index: 2;
        background-color: #fff;
        width: 80px;
        min-width: 80px;
    }
    .sticky-col-name {
        position: sticky;
        left: 120px;
        z-index: 2;
        background-color: #fff;
        width: 150px;
        min-width: 150px;
        border-right: 2px solid #e1e8ed !important;
    }
    
    th.sticky-col-stt, th.sticky-col-code, th.sticky-col-name {
        background-color: #f8f9fa !important;
        z-index: 12 !important;
    }
    
    #tableViewContainer tbody tr:hover td.sticky-col-stt,
    #tableViewContainer tbody tr:hover td.sticky-col-code,
    #tableViewContainer tbody tr:hover td.sticky-col-name {
        background-color: #f1f3f5 !important;
    }
</style>


<div class="row gx-4">
    <!-- Cột Trái: Thông tin hôm nay -->
    <div class="col-lg-4 col-xl-3 mb-4 mb-lg-0 gps-dashboard">
        <div class="panel-left">
            <!-- Leaflet Map Container -->
            <div id="gpsMap" class="map-container"></div>

            <!-- Header -->
            <div class="map-header d-flex align-items-center mb-2">
                <form method="GET" action="{{ url('admin/work-shifts') }}"
                    class="d-flex gap-3 align-items-center flex-wrap" id="gpsFilterForm">
                    <input type="hidden" name="tab" value="gps">
                    @if ($canUpdateGps ?? false)
                        {{-- Admin/manager: chọn xem nhân viên bất kỳ, có tìm kiếm --}}
                        <select name="gps_user_id" id="gpsUserSelect"
                            class="form-select form-select-sm border-0 shadow-sm fw-bold px-3 py-2 rounded-pill">
                            @php
                                $currentUserId = auth()->id();
                                $currentUserObj = collect($gpsUsers)->firstWhere('id', $currentUserId);
                                $otherGpsUsers = collect($gpsUsers)->filter(fn($u) => $u->id != $currentUserId);
                                $sortedGpsUsers = collect();
                                if ($currentUserObj) {
                                    $sortedGpsUsers->push($currentUserObj);
                                }
                                $sortedGpsUsers = $sortedGpsUsers->merge($otherGpsUsers);
                            @endphp
                            @foreach ($sortedGpsUsers as $u)
                                <option value="{{ $u->id }}" {{ $selectedUserId == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }}{{ $u->id == $currentUserId ? ' (Bạn)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        {{-- Nhân viên thường: chỉ thấy bản thân --}}
                        <div class="form-select form-select-sm border-0 shadow-sm fw-bold px-3 py-2 rounded-pill">
                            <span class="fw-bold">{{ $selectedGpsUser?->name }}</span>
                        </div>
                    @endif
                    <input type="date" name="gps_date" value="{{ $gpsDate }}"
                        class="form-control border-0 bg-info text-white rounded-pill px-4 py-2 fw-bold shadow-sm"
                        onchange="document.getElementById('gpsFilterForm').submit()">
                </form>
            </div>

            <!-- Attendance Data -->
            @php
                $dayAttendances = $gpsAttendances->get($gpsDate) ?? collect();
                // Sort desc by check_in so latest is first
                $dayAttendances = $dayAttendances->sortByDesc('check_in')->values();

                $activeAttendance = $dayAttendances->firstWhere('check_out', null);

                $allowedDeptsRaw = \App\Models\AttendanceSetting::get('allowed_direct_image_attendance_departments', '[]');
                $allowedDeptIds = json_decode($allowedDeptsRaw, true) ?: [];
                $currentUserDeptId = auth()->user()->department_id;
                $isAllowedDirectImage = empty($allowedDeptIds) || in_array($currentUserDeptId, $allowedDeptIds) || auth()->user()->isAdmin();
            @endphp
            <div class="shift-card bg-white">
                <div class="shift-title mb-3 border-bottom pb-2 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <i class="fas fa-calendar-day me-2 text-primary"></i>
                        Hôm nay: {{ \Carbon\Carbon::parse($gpsDate)->format('d/m/Y') }}
                    </div>
                    <div class="text-muted fw-bold" style="font-size: 0.85rem;">
                        <i class="fas fa-clock text-secondary me-1"></i>
                        <span id="liveClock"></span>
                    </div>
                </div>

                @if ($activeAttendance)
                    <div class="alert alert-warning shadow-sm border-0">
                        <div class="shift-status-warning"><i class="fas fa-user-clock me-1"></i> Phiên làm việc đang mở
                        </div>
                        <div class="shift-details mb-2 fw-bold text-dark mt-1">Check-in lúc:
                            {{ \Carbon\Carbon::parse($activeAttendance->check_in)->format('H:i') }} ({{ \Carbon\Carbon::parse($activeAttendance->check_in)->timezone->getName() }})</div>
                        @can('create_gps_attendance')
                            <form action="{{ route('admin.work-shifts.gps-check-out') }}" method="POST" class="gps-checkout-form">
                                @csrf
                                <input type="hidden" name="attendance_id" value="{{ $activeAttendance->id }}">
                                <input type="hidden" name="latitude" value="" class="loc-lat">
                                <input type="hidden" name="longitude" value="" class="loc-lng">
                                <input type="hidden" name="image" value="" class="loc-image">
                                <button type="submit"
                                    class="btn btn-warning w-100 shadow-sm fw-bold border-0 rounded-3 py-2 mt-2">
                                    <i class="fas fa-sign-out-alt me-1"></i> CLICK ĐỂ CHECK OUT
                                </button>
                            </form>
                            @if ($isAllowedDirectImage)
                                <button type="button"
                                    class="btn btn-outline-warning w-100 shadow-sm fw-bold border-0 rounded-3 py-2 mt-2 bg-white"
                                    onclick="openCameraModal({{ $activeAttendance->id }}, 'checkout')">
                                    <i class="fas fa-camera me-1"></i> CHECK OUT KÈM ẢNH
                                </button>
                            @endif
                        @endcan
                    </div>
                @else
                    <div class="alert alert-primary shadow-sm border-0">
                        <div class="text-primary fw-bold mb-2"><i class="fas fa-info-circle me-1"></i> Bạn chưa có phiên
                            làm việc nào đang mở.</div>
                        @can('create_gps_attendance')
                            <form action="{{ route('admin.work-shifts.gps-check-in') }}" method="POST"
                                class="mt-2 gps-checkin-form">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $selectedGpsUser->id }}">
                                <input type="hidden" name="date" value="{{ $gpsDate }}">
                                <input type="hidden" name="latitude" value="" class="loc-lat">
                                <input type="hidden" name="longitude" value="" class="loc-lng">
                                <input type="hidden" name="image" value="" class="loc-image">
                                <input type="hidden" name="attendance_location_id" value="" class="loc-id">
                                <button type="submit" onclick="window.isTeachingCheckin = false;"
                                    class="btn btn-primary btn-check-in w-100 shadow-sm fw-bold border-0 rounded-3 py-2"
                                    disabled>
                                    <i class="fas fa-spinner fa-spin me-1"></i> ĐANG TÌM VỊ TRÍ...
                                </button>
                                @if ($selectedGpsUser->role && $selectedGpsUser->role->is_teaching)
                                    <button type="submit" name="is_teaching" value="1" onclick="window.isTeachingCheckin = true;"
                                        class="btn btn-check-in btn-teaching w-100 shadow-sm fw-bold border-0 rounded-3 py-2 mt-2 text-white"
                                        style="background-color: #6f42c1;" disabled>
                                        <i class="fas fa-spinner fa-spin me-1"></i> ĐANG TÌM VỊ TRÍ...
                                    </button>
                                @endif
                            </form>
                            @if ($isAllowedDirectImage)
                                <button type="button"
                                    class="btn btn-outline-primary w-100 shadow-sm fw-bold border-0 bg-white rounded-3 py-2 mt-2"
                                    onclick="openCameraModal(null, 'checkin')">
                                    <i class="fas fa-camera me-1"></i> CHECK IN KÈM ẢNH
                                </button>
                            @endif
                            @if ($selectedGpsUser->role && $selectedGpsUser->role->is_teaching)
                                <button type="button"
                                    class="btn w-100 shadow-sm fw-bold border-0 bg-white rounded-3 py-2 mt-2"
                                    style="color: #6f42c1; border: 1px solid #6f42c1 !important;"
                                    onclick="openCameraModal(null, 'teaching_checkin')">
                                    <i class="fas fa-camera me-1"></i> CHỤP ẢNH GIẢNG DẠY
                                </button>
                            @endif
                        @endcan
                    </div>
                @endif

                <div class="mt-3">
                    <button type="button"
                        class="btn btn-outline-primary w-100 shadow-sm fw-bold border rounded-3 py-2 bg-white"
                        style="font-size: 0.85rem;"
                        onclick="reRequestLocation()">
                        <i class="fas fa-location-arrow me-1"></i> CẤP QUYỀN / TẢI LẠI VỊ TRÍ
                    </button>
                </div>

                @if ($dayAttendances->isNotEmpty())
                    <div class="mt-4 pt-2 border-top">
                        <h6 class="fw-bold mb-3"><i class="fas fa-list-ul me-2"></i>Lịch sử In/Out hôm nay</h6>
                        @foreach ($dayAttendances as $index => $att)
                            <div
                                class="p-2 mb-2 rounded bg-light border-start border-4 border-{{ $att->check_out ? 'success' : 'warning' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold" style="font-size: 0.85rem">Lượt
                                        {{ $dayAttendances->count() - $index }}</span>
                                    @if ($att->check_out)
                                        <span class="badge bg-success">Hoàn thành</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Đang chạy</span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center mt-2 small text-muted">
                                    <div class="me-3">
                                        <i class="fas fa-sign-in-alt {{ $att->is_teaching ? 'text-purple' : 'text-primary' }} me-1"
                                            style="{{ $att->is_teaching ? 'color: #6f42c1;' : '' }}"></i>
                                        {{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('H:i') . ' (' . \Carbon\Carbon::parse($att->check_in)->timezone->getName() . ')' : '--:--' }}
                                        @if ($att->is_teaching)
                                            <span class="badge bg-purple rounded-pill ms-1"
                                                style="background-color: #6f42c1; font-size: 0.6rem;">Giảng dạy</span>
                                        @endif
                                    </div>
                                    <div>
                                        <i class="fas fa-sign-out-alt text-danger me-1"></i>
                                        {{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('H:i') . ' (' . \Carbon\Carbon::parse($att->check_out)->timezone->getName() . ')' : '--:--' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cột Phải: Lịch chấm công tháng -->
    <div class="col-lg-8 col-xl-9">
        <div class="panel-right h-100 d-flex flex-column">

            <!-- Header -->
            <div class="calendar-header">
                <div class="calendar-month d-flex align-items-center">
                    <a href="{{ request()->fullUrlWithQuery(['gps_date' => $startOfMonth->copy()->subMonth()->format('Y-m-d')]) }}"
                        class="calendar-nav-btn text-decoration-none">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <span class="mx-2">Tháng {{ $gpsDateObj->format('m/Y') }}</span>
                    <a href="{{ request()->fullUrlWithQuery(['gps_date' => $startOfMonth->copy()->addMonth()->format('Y-m-d')]) }}"
                        class="calendar-nav-btn text-decoration-none">
                        <i class="fas fa-chevron-right"></i>
                    </a>

                    @if ($canManageTeaching)
                    <!-- View Switcher -->
                    <div class="d-flex gap-1 p-1 rounded-pill ms-3" style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.3);">
                        <button type="button" class="btn btn-sm rounded-pill fw-bold text-white px-3 py-1 border-0" id="btnViewCalendar" onclick="switchView('calendar')" style="font-size: 0.8rem; background: rgba(0, 0, 0, 0.15); transition: all 0.2s ease;">
                            <i class="fas fa-calendar-alt me-1"></i> Lịch
                        </button>
                        <button type="button" class="btn btn-sm rounded-pill fw-bold text-white px-3 py-1 border-0" id="btnViewTable" onclick="switchView('table')" style="font-size: 0.8rem; background: transparent; transition: all 0.2s ease;">
                            <i class="fas fa-table me-1"></i> Bảng
                        </button>
                    </div>
                    @endif
                </div>

                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <div class="legend-badge text-dark"><span class="dot-success"></span> Đúng giờ / Check-in</div>
                    <div class="legend-badge text-dark"><span class="dot-warning"></span> Muộn/Sớm</div>
                    <div class="legend-badge text-dark"><span class="dot-danger"></span> Vắng</div>
                    <div class="ms-auto d-flex gap-2 flex-wrap">
                        <a href="{{ route('admin.work-shifts.export-attendances', ['month' => $gpsDateObj->month, 'year' => $gpsDateObj->year, 'user_id' => $selectedGpsUser->id]) }}" class="btn btn-sm btn-light fw-bold shadow-sm" style="color: #1cc88a;">
                            <i class="fas fa-file-excel me-1"></i> Excel (Cá nhân)
                        </a>
                        @if ($canUpdateGps)
                            <a href="{{ route('admin.work-shifts.export-attendances', ['month' => $gpsDateObj->month, 'year' => $gpsDateObj->year, 'user_id' => 'all']) }}" class="btn btn-sm btn-warning fw-bold shadow-sm text-dark">
                                <i class="fas fa-file-excel me-1"></i> Excel (Tất cả)
                            </a>
                            <a href="{{ route('admin.work-shifts.export-late-attendances', ['month' => $gpsDateObj->month, 'year' => $gpsDateObj->year, 'user_id' => 'all']) }}" class="btn btn-sm btn-danger fw-bold shadow-sm text-white" title="Xuất Excel danh sách nhân sự đi muộn cả tháng theo từng ngày">
                                <i class="fas fa-file-excel me-1"></i> Excel Đi muộn (Tháng)
                            </a>
                        @else
                            <a href="{{ route('admin.work-shifts.export-late-attendances', ['month' => $gpsDateObj->month, 'year' => $gpsDateObj->year, 'user_id' => $selectedGpsUser->id]) }}" class="btn btn-sm btn-danger fw-bold shadow-sm text-white" title="Xuất Excel danh sách đi muộn cả tháng theo từng ngày">
                                <i class="fas fa-file-excel me-1"></i> Excel Đi muộn (Tháng)
                            </a>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Grid Lịch-->
            <div class="calendar-body flex-grow-1" id="calendarViewContainer">
                <div class="calendar-grid">
                    <div class="calendar-day-header">CN</div>
                    <div class="calendar-day-header">T2</div>
                    <div class="calendar-day-header">T3</div>
                    <div class="calendar-day-header">T4</div>
                    <div class="calendar-day-header">T5</div>
                    <div class="calendar-day-header">T6</div>
                    <div class="calendar-day-header">T7</div>

                    @php
                        $startDayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
                        $daysInMonth = $startOfMonth->daysInMonth;
                        $cellCount = ceil(($startDayOfWeek + $daysInMonth) / 7) * 7;
                    @endphp

                    @for ($i = 0; $i < $cellCount; $i++)
                        @if ($i < $startDayOfWeek || $i >= $startDayOfWeek + $daysInMonth)
                            <div class="calendar-cell border-0 bg-transparent shadow-none"></div>
                        @else
                            @php
                                $currentDay = $i - $startDayOfWeek + 1;
                                $currentDateStr = $startOfMonth
                                    ->copy()
                                    ->addDays($currentDay - 1)
                                    ->format('Y-m-d');
                                $dayAttendances = $gpsAttendances->get($currentDateStr);

                                $hasAttendance = $dayAttendances && $dayAttendances->count() > 0;
                            @endphp

                            <div class="calendar-cell {{ $hasAttendance ? 'has-data' : '' }}">
                                @if ($hasAttendance)
                                    <div class="cell-filled">
                                        <div class="cell-date-filled">{{ $currentDay }}</div>
                                        @foreach ($dayAttendances as $att)
                                            @php
                                                $isLate = in_array($att->status, ['late', 'early_leave']);
                                                $isAbsent = $att->status == 'absent';
                                                $textColor = $isAbsent
                                                    ? 'text-danger'
                                                    : ($isLate
                                                        ? 'text-orange'
                                                        : 'text-green');
                                            @endphp

                                            <div class="cell-time d-flex align-items-center justify-content-center gap-1 {{ $textColor }}"
                                                @if ($canUpdateGps) style="cursor: pointer;"
                                                    data-id="{{ $att->id }}"
                                                    data-check-in="{{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('H:i') : '' }}"
                                                    data-check-out="{{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('H:i') : '' }}"
                                                    data-note="{{ $att->note }}"
                                                    data-delete-url="{{ route('admin.work-shifts.attendances.destroy', $att->id) }}"
                                                    onclick="openAttendanceActionModal(this)"
                                                    title="Bấm để sửa hoặc xóa" @endif>
                                                @if ($isAbsent)
                                                    <span class="fw-bold">Vắng</span>
                                                @else
                                                    @if ($att->check_in)
                                                        @php
                                                            $checkInCarbon = \Carbon\Carbon::parse($att->check_in);
                                                        @endphp
                                                        <div class="d-flex align-items-center" title="Check-in: {{ $checkInCarbon->format('H:i:s') }} ({{ $checkInCarbon->timezone->getName() }})">
                                                            <i class="fas fa-sign-in-alt me-1 opacity-75"></i>
                                                            {{ $checkInCarbon->format('H:i') }}<span class="opacity-75 ms-1" style="font-size: 0.6rem;">{{ $checkInCarbon->format('T') }}</span>
                                                            @if ($att->image_check_in)
                                                                <a href="javascript:void(0)"
                                                                    onclick="event.stopPropagation(); viewAttendanceImage('{{ asset('storage/' . $att->image_check_in) }}', {{ $att->latitude ?? 'null' }}, {{ $att->longitude ?? 'null' }})"
                                                                    class="ms-1 {{ $textColor }} opacity-75">
                                                                    <i class="fas fa-camera"
                                                                        style="font-size: 0.6rem;"></i>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    @if ($att->check_in && $att->check_out)
                                                        <span class="opacity-50 mx-1">-</span>
                                                    @endif

                                                    @if ($att->check_out)
                                                        @php
                                                            $checkOutCarbon = \Carbon\Carbon::parse($att->check_out);
                                                        @endphp
                                                        <div class="d-flex align-items-center" title="Check-out: {{ $checkOutCarbon->format('H:i:s') }} ({{ $checkOutCarbon->timezone->getName() }})">
                                                            {{ $checkOutCarbon->format('H:i') }}<span class="opacity-75 me-1" style="font-size: 0.6rem;">{{ $checkOutCarbon->format('T') }}</span>
                                                            <i class="fas fa-sign-out-alt ms-1 opacity-75"></i>
                                                            @if ($att->image_check_out)
                                                                <a href="javascript:void(0)"
                                                                    onclick="event.stopPropagation(); viewAttendanceImage('{{ asset('storage/' . $att->image_check_out) }}', {{ $att->latitude ?? 'null' }}, {{ $att->longitude ?? 'null' }})"
                                                                    class="ms-1 {{ $textColor }} opacity-75">
                                                                    <i class="fas fa-camera"
                                                                        style="font-size: 0.6rem;"></i>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        @endforeach

                                        {{-- Hiển thị loại đơn đề xuất đã duyệt ngoài lịch --}}
                                        @if (isset($approvedLeavesMap[$currentDateStr]))
                                            @php
                                                $leave = $approvedLeavesMap[$currentDateStr];
                                            @endphp
                                            <div class="text-center mt-auto">
                                                <span class="leave-badge badge-{{ $leave['type'] }}" title="{{ $leave['label'] }}">
                                                    @if ($leave['type'] == 'paid')
                                                        <i class="fas fa-check-circle me-1"></i>
                                                    @elseif ($leave['type'] == 'unpaid')
                                                        <i class="fas fa-times-circle me-1"></i>
                                                    @elseif ($leave['type'] == 'late')
                                                        <i class="fas fa-clock me-1"></i>
                                                    @elseif ($leave['type'] == 'overtime')
                                                        <i class="fas fa-history me-1"></i>
                                                    @elseif ($leave['type'] == 'attendance_clarification')
                                                        <i class="fas fa-edit me-1"></i>
                                                    @elseif ($leave['type'] == 'business_trip')
                                                        <i class="fas fa-briefcase me-1"></i>
                                                    @endif
                                                    {{ $leave['type'] == 'attendance_clarification' ? 'Giải trình' : ($leave['type'] == 'business_trip' ? 'Công tác' : $leave['label']) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div
                                        class="calendar-date {{ $currentDateStr == $gpsDate ? 'text-primary fs-5' : '' }}">
                                        {{ $currentDay }}</div>

                                    {{-- Hiển thị loại đơn đề xuất đã duyệt khi không có lịch chấm công (Nghỉ phép/Nghỉ không lương...) --}}
                                    @if (isset($approvedLeavesMap[$currentDateStr]))
                                        @php
                                            $leave = $approvedLeavesMap[$currentDateStr];
                                        @endphp
                                        <div class="text-center mt-1">
                                            <span class="leave-badge badge-{{ $leave['type'] }}" title="{{ $leave['label'] }}">
                                                @if ($leave['type'] == 'paid')
                                                    <i class="fas fa-check-circle me-1"></i>
                                                @elseif ($leave['type'] == 'unpaid')
                                                    <i class="fas fa-times-circle me-1"></i>
                                                @elseif ($leave['type'] == 'late')
                                                    <i class="fas fa-clock me-1"></i>
                                                @elseif ($leave['type'] == 'overtime')
                                                    <i class="fas fa-history me-1"></i>
                                                @elseif ($leave['type'] == 'attendance_clarification')
                                                    <i class="fas fa-edit me-1"></i>
                                                @elseif ($leave['type'] == 'business_trip')
                                                    <i class="fas fa-briefcase me-1"></i>
                                                @endif
                                                {{ $leave['type'] == 'attendance_clarification' ? 'Giải trình' : ($leave['type'] == 'business_trip' ? 'Công tác' : $leave['label']) }}
                                            </span>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @endif
                    @endfor
                </div>
            </div>

            @if ($canManageTeaching)
            <!-- Table View Container (Excel of all staff) -->
            <div id="tableViewContainer" class="d-none flex-grow-1 p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 0.75rem;">
                        <thead class="table-light">
                            <tr class="text-uppercase fw-bold text-secondary text-center">
                                <th class="sticky-col-stt" style="min-width: 40px; background-color: #f8f9fa;">STT</th>
                                <th class="sticky-col-code" style="min-width: 80px; background-color: #f8f9fa;">Mã NV</th>
                                <th class="sticky-col-name" style="min-width: 150px; background-color: #f8f9fa;">Họ Tên</th>
                                @for ($d = 1; $d <= $daysInMonth; $d++)
                                    <th style="min-width: 40px;">{{ $d }}</th>
                                @endfor
                                <th style="min-width: 80px;" class="bg-light">Công chuẩn</th>
                                <th style="min-width: 80px;" class="bg-light">Công thực tế</th>
                                <th style="min-width: 80px;" class="bg-light">Phép (P)</th>
                                <th style="min-width: 80px;" class="bg-light">TC thường</th>
                                <th style="min-width: 80px;" class="bg-light">TC Lễ/Đêm</th>
                                <th style="min-width: 80px;" class="bg-light">Tổng công</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $daysInMonth = $startOfMonth->daysInMonth;

                                // Optimization: Pre-group leave requests by user_id and date/worked_date to reduce DB/Collection query time to O(1)
                                $preGroupedOvertime = [];
                                $preGroupedCompensatory = [];
                                if (isset($leaveRequests)) {
                                    foreach ($leaveRequests as $lr) {
                                        if ($lr->status === 'approved') {
                                            if ($lr->type === 'overtime' && $lr->start_date) {
                                                $date = \Carbon\Carbon::parse($lr->start_date)->format('Y-m-d');
                                                $preGroupedOvertime[$lr->user_id][$date][] = $lr;
                                            } elseif ($lr->type === 'compensatory' && $lr->worked_date) {
                                                $date = \Carbon\Carbon::parse($lr->worked_date)->format('Y-m-d');
                                                $preGroupedCompensatory[$lr->user_id][$date][] = $lr;
                                            }
                                        }
                                    }
                                }

                                // Optimization: Query attendance settings once outside all loops
                                $morningStartStr   = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
                                $morningEndStr     = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
                                $afternoonStartStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
                                $afternoonEndStr   = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');
                            @endphp
                            @foreach ($allUsers as $index => $u)
                                @php
                                    $summary = $allSummaryMap[$u->id] ?? [
                                        'standard_days' => $stdDays,
                                        'actual_working_days' => 0,
                                        'overtime_normal_hours' => 0,
                                        'overtime_holiday_hours' => 0,
                                    ];
                                    
                                    $attendances = $allGpsAttendances->get($u->id) ?? collect();
                                    $userLeaves = $allApprovedLeavesMap[$u->id] ?? [];
                                    
                                    $actualPaidLeave = 0;
                                    foreach ($userLeaves as $dateStr => $l) {
                                        if ($l['type'] === 'paid' || $l['type'] === 'compensatory') {
                                            $actualPaidLeave += $l['total_days'];
                                        }
                                    }
                                @endphp
                                <tr class="text-center">
                                    <td class="sticky-col-stt fw-bold">{{ $index + 1 }}</td>
                                    <td class="sticky-col-code">{{ $u->code ?? '-' }}</td>
                                    <td class="sticky-col-name fw-bold text-start">{{ $u->name }}</td>
                                    
                                    @for ($d = 1; $d <= $daysInMonth; $d++)
                                        @php
                                            $currentDate = $startOfMonth->copy()->addDays($d - 1);
                                            $dateStr = $currentDate->format('Y-m-d');
                                            
                                            $dayAtts = $attendances->get($dateStr);
                                            $hoursToday = 0;
                                            if ($dayAtts) {
                                                $normalHoursUsed = ['morning' => 0, 'afternoon' => 0];
                                                foreach ($dayAtts as $att) {
                                                    if ($att->check_in && $att->check_out) {
                                                        $checkIn = \Carbon\Carbon::parse($att->check_in);
                                                        $checkOut = \Carbon\Carbon::parse($att->check_out);

                                                        $shift = $att->workShift;
                                                        $sessionsToCheck = [];

                                                        if ($shift && $shift->start_time && $shift->end_time) {
                                                            $sessionsToCheck[] = [
                                                                'key' => 'custom_' . $shift->id,
                                                                'start_time' => $shift->start_time,
                                                                'end_time' => $shift->end_time,
                                                            ];
                                                        } else {
                                                            $sessionsToCheck[] = [
                                                                'key' => 'morning',
                                                                'start_time' => $morningStartStr,
                                                                'end_time' => $morningEndStr,
                                                            ];
                                                            $sessionsToCheck[] = [
                                                                'key' => 'afternoon',
                                                                'start_time' => $afternoonStartStr,
                                                                'end_time' => $afternoonEndStr,
                                                            ];
                                                        }

                                                        $normalHoursTotal = 0;
                                                        foreach ($sessionsToCheck as $sess) {
                                                            $sessStart = \Carbon\Carbon::parse($dateStr . ' ' . $sess['start_time']);
                                                            $sessEnd = \Carbon\Carbon::parse($dateStr . ' ' . $sess['end_time']);

                                                            if ($sessStart->gt($sessEnd)) {
                                                                $sessEnd->addDay();
                                                            }

                                                            $normalCheckIn = $checkIn->gt($sessStart) ? $checkIn : $sessStart;
                                                            $normalCheckOut = $checkOut->lt($sessEnd) ? $checkOut : $sessEnd;

                                                            if ($normalCheckIn->lt($normalCheckOut)) {
                                                                $normalMinutesWithinShift = $normalCheckIn->diffInMinutes($normalCheckOut);
                                                            } else {
                                                                $normalMinutesWithinShift = 0;
                                                            }

                                                            if ($normalMinutesWithinShift > 0) {
                                                                // Overtime within this session bounds
                                                                $overtimeWithinShiftMinutes = 0;
                                                                $dayOvertimeRequests = $preGroupedOvertime[$u->id][$dateStr] ?? [];

                                                                foreach ($dayOvertimeRequests as $ot) {
                                                                    if (!$ot->start_date || !$ot->end_date) {
                                                                        continue;
                                                                    }
                                                                    $otStart = \Carbon\Carbon::parse($ot->start_date);
                                                                    $otEnd = \Carbon\Carbon::parse($ot->end_date);

                                                                    $overlapStart = $normalCheckIn->gt($otStart) ? $normalCheckIn : $otStart;
                                                                    $overlapEnd = $normalCheckOut->lt($otEnd) ? $normalCheckOut : $otEnd;

                                                                    if ($overlapStart->lt($overlapEnd)) {
                                                                        $overtimeWithinShiftMinutes += $overlapStart->diffInMinutes($overlapEnd);
                                                                    }
                                                                }

                                                                $normalMinutes = max(0, $normalMinutesWithinShift - $overtimeWithinShiftMinutes);

                                                                $sessionDuration = \Carbon\Carbon::parse($sess['start_time'])->diffInMinutes(\Carbon\Carbon::parse($sess['end_time'])) / 60;
                                                                $usedInSession = $normalHoursUsed[$sess['key']] ?? 0;
                                                                $remainingInSession = max(0, $sessionDuration - $usedInSession);
                                                                $normalHours = min($normalMinutes / 60, $remainingInSession);
                                                                
                                                                $normalHoursUsed[$sess['key']] = $usedInSession + $normalHours;
                                                                $normalHoursTotal += $normalHours;
                                                            }
                                                        }

                                                        // Overtime requests
                                                        $overtimeMinutes = 0;
                                                        $dayOvertimeRequests = $preGroupedOvertime[$u->id][$dateStr] ?? [];

                                                        foreach ($dayOvertimeRequests as $ot) {
                                                            if (!$ot->start_date || !$ot->end_date) {
                                                                continue;
                                                            }
                                                            $otStart = \Carbon\Carbon::parse($ot->start_date);
                                                            $otEnd = \Carbon\Carbon::parse($ot->end_date);

                                                            $overlapStart = $checkIn->gt($otStart) ? $checkIn : $otStart;
                                                            $overlapEnd = $checkOut->lt($otEnd) ? $checkOut : $otEnd;

                                                            if ($overlapStart->lt($overlapEnd)) {
                                                                $overtimeMinutes += $overlapStart->diffInMinutes($overlapEnd);
                                                            }
                                                        }

                                                        $overtimeHours = $overtimeMinutes / 60;

                                                        // Compensatory worked requests
                                                        $compWorkedMinutes = 0;
                                                        $dayCompensatoryRequests = $preGroupedCompensatory[$u->id][$dateStr] ?? [];

                                                        foreach ($dayCompensatoryRequests as $comp) {
                                                            if (!$comp->worked_from || !$comp->worked_to) {
                                                                continue;
                                                            }
                                                            $compStart = \Carbon\Carbon::parse($dateStr . ' ' . \Carbon\Carbon::parse($comp->worked_from)->format('H:i:s'));
                                                            $compEnd = \Carbon\Carbon::parse($dateStr . ' ' . \Carbon\Carbon::parse($comp->worked_to)->format('H:i:s'));

                                                            $overlapStart = $checkIn->gt($compStart) ? $checkIn : $compStart;
                                                            $overlapEnd = $checkOut->lt($compEnd) ? $checkOut : $compEnd;

                                                            if ($overlapStart->lt($overlapEnd)) {
                                                                    $overlapMinutesCount = $overlapStart->diffInMinutes($overlapEnd);

                                                                    foreach ($sessionsToCheck as $sess) {
                                                                        $sessStart = \Carbon\Carbon::parse($dateStr . ' ' . $sess['start_time']);
                                                                        $sessEnd = \Carbon\Carbon::parse($dateStr . ' ' . $sess['end_time']);

                                                                        if ($sessStart->gt($sessEnd)) {
                                                                            $sessEnd->addDay();
                                                                        }

                                                                        $subStart = $overlapStart->gt($sessStart) ? $overlapStart : $sessStart;
                                                                        $subEnd = $overlapEnd->lt($sessEnd) ? $overlapEnd : $sessEnd;

                                                                        if ($subStart->lt($subEnd)) {
                                                                            $overlapMinutesCount -= $subStart->diffInMinutes($subEnd);
                                                                        }
                                                                    }

                                                                    $compWorkedMinutes += max(0, $overlapMinutesCount);
                                                            }
                                                        }

                                                        $compWorkedHours = $compWorkedMinutes / 60;
                                                        $hours = $normalHoursTotal + $overtimeHours + $compWorkedHours;

                                                        $isNightTeaching = ($att->is_teaching && $checkIn->hour >= 18);
                                                        if ($isNightTeaching) {
                                                            $hours *= 2;
                                                        }
                                                        $hoursToday += $hours;
                                                    }
                                                }
                                            }
                                            
                                            $leave = $userLeaves[$dateStr] ?? null;
                                            
                                            $isHolidayOrSunday = $currentDate->isSunday() || in_array($dateStr, $holidayDates);
                                            $bgClass = $isHolidayOrSunday ? 'bg-light text-muted' : '';
                                        @endphp
                                        <td class="{{ $bgClass }}" style="{{ $isHolidayOrSunday ? 'background-color: #f1f3f5 !important;' : '' }}">
                                            @if ($hoursToday > 0)
                                                <span class="fw-bold text-success">{{ round($hoursToday / 8, 2) }}</span>
                                            @elseif ($leave)
                                                @if ($leave['type'] == 'paid')
                                                    <span class="fw-bold text-primary" title="Nghỉ phép hưởng lương">P</span>
                                                @elseif ($leave['type'] == 'unpaid')
                                                    <span class="fw-bold text-danger" title="Nghỉ không lương">KP</span>
                                                @else
                                                    <span class="fw-bold text-warning text-dark" title="{{ $leave['type'] }}">{{ $leave['label'] }}</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endfor
                                    
                                    <td class="bg-light fw-bold">{{ $summary['standard_days'] }}</td>
                                    <td class="bg-light fw-bold text-success">{{ $summary['actual_working_days'] }}</td>
                                    <td class="bg-light fw-bold text-primary">{{ $actualPaidLeave }}</td>
                                    <td class="bg-light fw-bold text-orange">{{ $summary['overtime_normal_hours'] }}</td>
                                    <td class="bg-light fw-bold text-purple">{{ $summary['overtime_holiday_hours'] }}</td>
                                    <td class="bg-light fw-bold text-dark">{{ $summary['actual_working_days'] + $actualPaidLeave }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Attendance Action Modal -->
<div class="modal fade" id="attendanceActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning text-dark border-0 py-3">
                <h6 class="modal-title fw-bold m-0"><i class="fas fa-tasks me-2"></i>Chi tiết chấm công</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="editAttendanceForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold text-dark">Giờ Check-in <small class="text-muted">({{ config('app.timezone') }})</small></label>
                            <input type="time" name="check_in" id="editCheckIn"
                                class="form-control rounded-3 border-secondary" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold text-dark">Giờ Check-out <small class="text-muted">({{ config('app.timezone') }})</small></label>
                            <input type="time" name="check_out" id="editCheckOut"
                                class="form-control rounded-3 border-secondary">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-dark">Ghi chú</label>
                            <textarea name="note" id="editNote" class="form-control rounded-3 border-secondary" rows="2"
                                placeholder="Thêm ghi chú nếu cần..."></textarea>
                        </div>
                    </div>
                </form>

                <form id="deleteAttendanceForm" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            <div class="modal-footer border-top-0 justify-content-between py-3">
                @can('delete_gps_attendance')
                    <button type="button" class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm"
                        onclick="confirmDeleteAttendance(document.getElementById('deleteAttendanceForm'))">
                        <i class="fas fa-trash-alt me-1"></i> Xóa
                    </button>
                @endcan
                <div>
                    <button type="button" class="btn btn-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Hủy</button>
                    @can('update_gps_attendance')
                        <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm"
                            onclick="document.getElementById('editAttendanceForm').submit()">
                            <i class="fas fa-save me-1"></i> Lưu thay đổi
                        </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Camera Attendance Modal -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-bottom-0">
                <h5 class="modal-title fw-bold" id="cameraModalTitle"><i class="fas fa-camera me-2"></i>Chụp ảnh chấm
                    công</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    onclick="stopCamera()"></button>
            </div>
            <div class="modal-body p-0 bg-dark position-relative"
                style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                <video id="webcam" autoplay playsinline class="w-100 h-100" style="object-fit: cover;"></video>
                <canvas id="photoCanvas" class="d-none"></canvas>
                <img id="photoPreview" class="d-none w-100 h-100" style="object-fit: cover;">

                <div id="cameraLoading"
                    class="position-absolute top-50 start-50 translate-middle text-white text-center">
                    <i class="fas fa-spinner fa-spin fa-3x mb-2"></i>
                    <p>Đang khởi động camera...</p>
                </div>
            </div>
            <div class="modal-footer border-top-0 justify-content-center py-3">
                <button type="button" id="btnCapture" class="btn btn-primary btn-lg rounded-pill px-4 shadow"
                    onclick="capturePhoto()">
                    <i class="fas fa-camera me-2"></i> Chụp ảnh
                </button>
                <div id="captureControls" class="d-none gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-lg rounded-pill px-4"
                        onclick="retakePhoto()">
                        <i class="fas fa-redo me-1"></i> Chụp lại
                    </button>
                    <button type="button" id="btnSubmitAttendance"
                        class="btn btn-success btn-lg rounded-pill px-4 shadow" onclick="submitAttendance()">
                        <i class="fas fa-check-circle me-1"></i> Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Viewer Modal -->
<div class="modal fade" id="viewImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold m-0"><i class="fas fa-id-badge me-2 text-primary"></i>Ảnh chấm công
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light text-center" style="min-height: 300px;">
                <img id="attendanceImageFull" src="" class="img-fluid w-100 shadow-sm"
                    style="max-height: 70vh; object-fit: contain;">
                <div id="imageLoadingSpinner" class="py-5">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                </div>
                <div id="imageCoordinatesInfo" class="d-none p-3 border-top bg-white text-start">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            <div>
                                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Tọa độ</small>
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;" id="imageCoordText"></div>
                            </div>
                        </div>
                        <a id="imageCoordMapLink" href="#" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill ms-auto">
                            <i class="fas fa-external-link-alt me-1"></i>Mở Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    const allowedLocations = @json($locations ?? []);
    let currentLat = null;
    let currentLng = null;
    let leafletMap = null;
    let userMarker = null;

    function isCheckInTimeValid() {
        const now = new Date();
        // Sau 17h (5h chiều) luôn cho phép
        if (now.getHours() >= 17) return true;

        const morningStart = "{{ $attendanceSettings['morning_start_time'] ?? '08:00' }}";
        const afternoonStart = "{{ $attendanceSettings['afternoon_start_time'] ?? '13:30' }}";
        const morningEnd = "{{ $attendanceSettings['morning_end_time'] ?? '12:00' }}";

        const [mH, mM] = morningStart.split(':').map(Number);
        const [aH, aM] = afternoonStart.split(':').map(Number);
        const [eH, eM] = morningEnd.split(':').map(Number);

        const nowMin = now.getHours() * 60 + now.getMinutes();
        const morningStartMin = mH * 60 + mM;
        const afternoonStartMin = aH * 60 + aM;
        const morningEndMin = eH * 60 + eM;

        if (nowMin <= morningEndMin) {
            // Ca sáng: phải sau [Giờ bắt đầu - 60p]
            return nowMin >= (morningStartMin - 60);
        } else {
            // Ca chiều: phải sau [Giờ bắt đầu - 60p]
            return nowMin >= (afternoonStartMin - 60);
        }
    }

    function renderGpsMap() {
        if (!document.getElementById('gpsMap')) return;

        // Khởi tạo map ở Việt Nam mặc định
        leafletMap = L.map('gpsMap').setView([14.0583, 108.2772], 5);

        // Add OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(leafletMap);

        // Vẽ tất cả nơi chấm công
        let bounds = [];
        allowedLocations.forEach(loc => {
            if (loc.latitude && loc.longitude) {
                let latLng = [loc.latitude, loc.longitude];

                // Add marker
                L.marker(latLng).addTo(leafletMap)
                    .bindTooltip(`<b>${loc.name}</b><br>Bán kính: ${loc.radius}m`);

                // Add geofencing circle
                L.circle(latLng, {
                    color: '#0d6efd', // Màu xanh lam
                    fillColor: '#0d6efd',
                    fillOpacity: 0.2,
                    radius: loc.radius
                }).addTo(leafletMap);

                bounds.push(latLng);
            }
        });

        if (bounds.length > 0) {
            leafletMap.fitBounds(bounds);
        }

        // Lấy vị trí người dùng ban đầu (không hiển thị loading hoặc thông báo thành công)
        reRequestLocation(true);
    }

    function reRequestLocation(silent = false) {
        if (!navigator.geolocation) {
            if (!silent) {
                Swal.fire({
                    icon: 'error',
                    title: 'Không hỗ trợ định vị',
                    text: 'Trình duyệt của bạn không hỗ trợ định vị GPS.',
                    confirmButtonText: 'Đã hiểu'
                });
            }
            return;
        }

        // Show a loading indicator if not silent
        if (!silent) {
            Swal.fire({
                title: 'Đang tìm vị trí...',
                text: 'Hệ thống đang truy vấn tín hiệu GPS...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        const redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        navigator.geolocation.getCurrentPosition(position => {
            const myLat = position.coords.latitude;
            const myLng = position.coords.longitude;
            currentLat = myLat;
            currentLng = myLng;
            const userLatLng = L.latLng(myLat, myLng);

            // Add/Update marker cho người dùng
            if (leafletMap) {
                if (userMarker) {
                    leafletMap.removeLayer(userMarker);
                }
                userMarker = L.marker([myLat, myLng], {
                        icon: redIcon
                    }).addTo(leafletMap)
                    .bindPopup('<b>Vị trí hiện tại của bạn</b>').openPopup();

                // Zoom tới người dùng
                leafletMap.setView([myLat, myLng], 16);
            }

            // Kiểm tra xem có nằm trong bán kính của vị trí nào không
            let validLocationId = null;
            let isValid = false;

            for (let loc of allowedLocations) {
                if (loc.latitude && loc.longitude) {
                    let locLatLng = L.latLng(loc.latitude, loc.longitude);
                    let distance = userLatLng.distanceTo(locLatLng);

                    if (distance <= loc.radius) {
                        isValid = true;
                        validLocationId = loc.id;
                        break;
                    }
                }
            }

            // Cập nhật form button
            document.querySelectorAll('.btn-check-in').forEach(btn => {
                let form = btn.closest('form');
                if (isValid) {
                    // Kiểm tra thời gian trước khi cho phép bấm
                    if (!isCheckInTimeValid()) {
                        btn.setAttribute('disabled', 'disabled');
                        btn.innerHTML = '<i class="fas fa-clock me-1"></i> CHƯA ĐẾN GIỜ CHẤM CÔNG';
                        btn.classList.replace('btn-primary', 'btn-secondary');
                        return;
                    }

                    btn.removeAttribute('disabled');
                    if (btn.classList.contains('btn-teaching')) {
                        btn.innerHTML =
                            '<i class="fas fa-chalkboard-teacher me-1"></i> CHẤM CÔNG GIẢNG DẠY';
                    } else {
                        btn.innerHTML = '<i class="fas fa-sign-in-alt me-1"></i> CHECK IN';
                    }

                    if (form.querySelector('.loc-lat')) form.querySelector('.loc-lat').value = myLat;
                    if (form.querySelector('.loc-lng')) form.querySelector('.loc-lng').value = myLng;
                    if (form.querySelector('.loc-id')) form.querySelector('.loc-id').value = validLocationId;

                    btn.classList.replace('btn-secondary', 'btn-primary');
                    btn.classList.replace('btn-danger', 'btn-primary');
                } else {
                    btn.setAttribute('disabled', 'disabled');
                    btn.innerHTML = '<i class="fas fa-ban me-1"></i> NGOÀI PHẠM VI CHẤM CÔNG';
                    if (!btn.classList.contains('btn-teaching')) {
                        btn.classList.replace('btn-primary', 'btn-secondary');
                    } else {
                        btn.style.opacity = '0.6';
                    }
                }
            });

            if (!silent) {
                Swal.close();
                Swal.fire({
                    icon: 'success',
                    title: 'Đã cập nhật vị trí!',
                    text: 'Hệ thống đã nhận diện được vị trí của bạn.',
                    timer: 1500,
                    showConfirmButton: false
                });
            }

        }, error => {
            console.error("GPS Error: ", error);
            document.querySelectorAll('.btn-check-in').forEach(btn => {
                btn.setAttribute('disabled', 'disabled');
                btn.innerHTML = '<i class="fas fa-map-marker-alt me-1"></i> LỖI LẤY VỊ TRÍ';
                btn.classList.replace('btn-primary', 'btn-danger');
            });

            if (!silent) {
                Swal.close();
            }

            if (error.code === error.PERMISSION_DENIED) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Quyền truy cập vị trí bị chặn',
                    html: `
                        <div class="text-start" style="font-size: 0.9rem; line-height: 1.5; max-height: 60vh; overflow-y: auto;">
                            <p class="text-danger fw-bold">Trình duyệt đã bị chặn quyền truy cập vị trí. Để chấm công, vui lòng mở lại quyền theo hướng dẫn sau:</p>
                            
                            <h6 class="fw-bold mt-3 text-primary"><i class="fab fa-apple me-1"></i> Trên iPhone/iPad (iOS):</h6>
                            <ul class="ps-3 mb-2">
                                <li class="mb-2"><strong>Nếu mở từ Zalo/Facebook/Messenger:</strong> Bấm vào nút <b>dấu 3 chấm (...)</b> hoặc biểu tượng chia sẻ ở góc trên bên phải màn hình → Chọn <b>Mở bằng trình duyệt mặc định (Open in Safari)</b>.</li>
                                <li class="mb-2"><strong>Cách 1 (Safari):</strong> Bấm vào biểu tượng <b>aA</b> ở bên trái thanh địa chỉ trình duyệt → Chọn <b>Cài đặt trang web (Website Settings)</b> → Tại mục <b>Vị trí (Location)</b> chọn <b>Cho phép (Allow)</b>.</li>
                                <li class="mb-2"><strong>Cách 2 (Cài đặt hệ thống Safari):</strong> Vào ứng dụng <b>Cài đặt (Settings)</b> của iPhone → <b>Safari</b> → Cuộn xuống tìm mục <b>Vị trí (Location)</b> → Chọn <b>Hỏi (Ask)</b> hoặc <b>Cho phép (Allow)</b>.</li>
                                <li class="mb-2"><strong>Cách 3 (Xóa lịch sử & cookie web):</strong> Vào ứng dụng <b>Cài đặt (Settings)</b> → <b>Safari</b> → Cuộn xuống chọn <b>Xóa lịch sử và dữ liệu trang web (Clear History and Website Data)</b>.</li>
                                <li class="mb-2"><strong>Cách 4 (Reset quyền định vị toàn máy):</strong> Vào <b>Cài đặt (Settings)</b> → <b>Cài đặt chung (General)</b> → <b>Chuyển hoặc đặt lại iPhone</b> → <b>Đặt lại (Reset)</b> → Chọn <b>Đặt lại vị trí & quyền riêng tư (Reset Location & Privacy)</b>.</li>
                            </ul>

                            <h6 class="fw-bold mt-3 text-success"><i class="fab fa-android me-1"></i> Trên Android / Google Chrome:</h6>
                            <ul class="ps-3">
                                <li class="mb-2">Bấm vào biểu tượng <b>Cài đặt / Ổ khóa</b> bên trái thanh địa chỉ URL → Chọn <b>Quyền (Permissions)</b> → Bật tùy chọn <b>Vị trí (Location)</b> → Tải lại trang.</li>
                            </ul>
                        </div>
                    `,
                    confirmButtonText: 'Đã hiểu & cấp lại',
                    customClass: {
                        htmlContainer: 'text-start'
                    }
                });
            } else {
                if (!silent) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Lỗi vị trí',
                        text: 'Không thể lấy vị trí của bạn. Vui lòng bật vị trí (GPS) và thử lại.',
                        confirmButtonText: 'Đã hiểu'
                    });
                }
            }
        }, {
            enableHighAccuracy: true,
            timeout: 10000
        });
    }

    // Gọi script render map sau khi trang tải hoặc tab mở
    setTimeout(() => {
        if (typeof L !== 'undefined') {
            renderGpsMap();
        }
    }, 500);

    // Tom Select cho ô chọn nhân viên
    document.addEventListener('DOMContentLoaded', function() {
        const userSelect = document.getElementById('gpsUserSelect');
        if (userSelect && typeof TomSelect !== 'undefined') {
            new TomSelect(userSelect, {
                maxItems: 1,
                allowEmptyOption: false,
                placeholder: 'Tìm nhân viên...',
                onChange: function() {
                    document.getElementById('gpsFilterForm').submit();
                }
            });
        }
    });

    function confirmDeleteAttendance(form) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Bạn có chắc muốn xóa lượt chấm công này? Hệ thống sẽ tự tính lại công và lương.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Đồng ý xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    function openAttendanceActionModal(element) {
        const id = element.getAttribute('data-id');
        const checkIn = element.getAttribute('data-check-in');
        const checkOut = element.getAttribute('data-check-out');
        const note = element.getAttribute('data-note');
        const deleteUrl = element.getAttribute('data-delete-url');

        document.getElementById('editCheckIn').value = checkIn;
        document.getElementById('editCheckOut').value = checkOut;
        document.getElementById('editNote').value = note || '';

        const editForm = document.getElementById('editAttendanceForm');
        editForm.action = '{{ url('admin/work-shifts/attendances') }}/' + id;

        const deleteForm = document.getElementById('deleteAttendanceForm');
        deleteForm.action = deleteUrl;

        const modal = new bootstrap.Modal(document.getElementById('attendanceActionModal'));
        modal.show();
    }

    // Camera Attendance Logic
    let stream = null;
    let currentMode = ''; // 'checkin' or 'checkout'
    let currentAttendanceId = null;
    let currentShiftId = null;
    let capturedImageData = null;

    async function openCameraModal(attendanceId, mode) {
        currentMode = mode;
        currentAttendanceId = attendanceId;

        document.getElementById('cameraModalTitle').innerHTML = (mode === 'checkin' || mode ===
                'teaching_checkin' || mode === 'gps_checkin') ?
            '<i class="fas fa-camera me-2"></i>Chụp ảnh Check-in' :
            '<i class="fas fa-camera me-2"></i>Chụp ảnh Check-out';

        // Reset UI
        document.getElementById('webcam').classList.remove('d-none');
        document.getElementById('photoPreview').classList.add('d-none');
        document.getElementById('btnCapture').classList.remove('d-none');
        document.getElementById('captureControls').classList.add('d-none');
        document.getElementById('cameraLoading').classList.remove('d-none');

        const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
        modal.show();

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "user"
                },
                audio: false
            });
            const video = document.getElementById('webcam');
            video.srcObject = stream;
            document.getElementById('cameraLoading').classList.add('d-none');
        } catch (err) {
            console.error("Error accessing camera: ", err);
            document.getElementById('cameraLoading').innerHTML =
                '<div class="text-danger p-4"><i class="fas fa-video-slash fa-2x mb-2"></i><br>Không thể bật camera.<br>Vui lòng cấp quyền truy cập camera để chấm công.</div>';
            document.getElementById('btnCapture').classList.add('d-none');
        }
    }

    async function getAddressFromCoords(lat, lng) {
        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 2500); // 2.5s timeout
            
            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1&accept-language=vi`,
                {
                    signal: controller.signal
                }
            );
            clearTimeout(timeoutId);
            const data = await response.json();
            if (data && data.address) {
                const addr = data.address;
                const parts = [];
                // Road/Street/Hamlet
                const street = addr.road || addr.suburb || addr.quarter || addr.neighbourhood;
                if (street) parts.push(street);
                
                // Ward/Commune
                const ward = addr.village || addr.town || addr.suburb;
                if (ward && ward !== street) parts.push(ward);
                
                // District
                const district = addr.city_district || addr.district || addr.county;
                if (district) parts.push(district);
                
                // City/Province
                const province = addr.city || addr.state || addr.province;
                if (province) parts.push(province);
                
                if (parts.length > 0) {
                    return parts.join(', ');
                }
            }
            return data.display_name ? data.display_name.split(',').slice(0, 3).join(',').trim() : null;
        } catch (err) {
            console.error("Reverse geocoding error: ", err);
            return null;
        }
    }

    async function applyWatermarkAndPreview(base64Image, previewElement) {
        // Watermark all checkin/checkout/teaching_checkin and gps modes
        const needsWatermark = ['checkin', 'checkout', 'teaching_checkin', 'gps_checkin', 'gps_checkout'].includes(currentMode);

        if (!needsWatermark) {
            capturedImageData = base64Image;
            previewElement.src = base64Image;
            return;
        }

        let addressText = 'Đang xác định địa chỉ...';
        if (currentLat && currentLng) {
            addressText = await getAddressFromCoords(currentLat, currentLng);
            if (!addressText) {
                // Fallback to allowed location names or coordinates
                let matchedLocation = null;
                for (let loc of allowedLocations) {
                    if (loc.latitude && loc.longitude) {
                        let distance = 0;
                        if (typeof L !== 'undefined' && L.latLng) {
                            distance = L.latLng(currentLat, currentLng).distanceTo(L.latLng(loc.latitude, loc.longitude));
                        } else {
                            const R = 6371e3;
                            const phi1 = currentLat * Math.PI/180;
                            const phi2 = loc.latitude * Math.PI/180;
                            const deltaPhi = (loc.latitude - currentLat) * Math.PI/180;
                            const deltaLambda = (loc.longitude - currentLng) * Math.PI/180;
                            const a = Math.sin(deltaPhi/2) * Math.sin(deltaPhi/2) +
                                      Math.cos(phi1) * Math.cos(phi2) *
                                      Math.sin(deltaLambda/2) * Math.sin(deltaLambda/2);
                            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                            distance = R * c;
                        }

                        if (distance <= loc.radius) {
                            matchedLocation = loc;
                            break;
                        }
                    }
                }
                
                if (matchedLocation) {
                    addressText = matchedLocation.name;
                } else {
                    addressText = `${currentLat.toFixed(6)}, ${currentLng.toFixed(6)}`;
                }
            }
        } else {
            addressText = 'Chưa xác định vị trí';
        }

        const img = new Image();
        img.src = base64Image;
        img.onload = function() {
            const canvas = document.createElement('canvas');
            canvas.width = img.width;
            canvas.height = img.height;
            const ctx = canvas.getContext('2d');

            // Draw original image
            ctx.drawImage(img, 0, 0);

            // Watermark styling (bottom overlay)
            const bannerHeight = Math.max(90, img.height * 0.20);
            ctx.fillStyle = 'rgba(0, 0, 0, 0.6)';
            ctx.fillRect(0, img.height - bannerHeight, img.width, bannerHeight);

            ctx.fillStyle = '#ffffff';
            const fontSize = Math.max(12, Math.round(img.height * 0.024));
            ctx.font = `bold ${fontSize}px Arial`;
            ctx.textBaseline = 'middle';

            const now = new Date();
            const dateString = now.toLocaleDateString('vi-VN') + ' ' + now.toLocaleTimeString('vi-VN');

            const paddingLeft = 20;
            ctx.fillText(`Thời gian: ${dateString}`, paddingLeft, img.height - bannerHeight + (bannerHeight * 1 / 4));
            
            let drawLocationText = `Vị trí: ${addressText}`;
            const maxWidth = img.width - 40;
            if (ctx.measureText(drawLocationText).width > maxWidth) {
                while (ctx.measureText(drawLocationText + '...').width > maxWidth && drawLocationText.length > 0) {
                    drawLocationText = drawLocationText.slice(0, -1);
                }
                drawLocationText += '...';
            }
            ctx.fillText(drawLocationText, paddingLeft, img.height - bannerHeight + (bannerHeight * 2 / 4));

            let drawCoordsText = `Tọa độ: ${currentLat ? currentLat.toFixed(6) : '0.0'}, ${currentLng ? currentLng.toFixed(6) : '0.0'}`;
            ctx.fillText(drawCoordsText, paddingLeft, img.height - bannerHeight + (bannerHeight * 3 / 4));

            // Set final capturedImageData
            capturedImageData = canvas.toDataURL('image/jpeg', 0.85);
            previewElement.src = capturedImageData;
        };
    }


    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
    }

    function capturePhoto() {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('photoCanvas');
        const preview = document.getElementById('photoPreview');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');
        // Mirror if using front camera (optional, but feels more natural)
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        const tempImageData = canvas.toDataURL('image/jpeg', 0.8);
        applyWatermarkAndPreview(tempImageData, preview);

        video.classList.add('d-none');
        preview.classList.remove('d-none');
        document.getElementById('btnCapture').classList.add('d-none');
        document.getElementById('captureControls').classList.remove('d-none');

        stopCamera();
    }

    function retakePhoto() {
        openCameraModal(currentAttendanceId, currentMode, currentShiftId);
    }

    async function submitAttendance() {
        const btn = document.getElementById('btnSubmitAttendance');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang gửi...';

        if (currentMode === 'gps_checkin') {
            const form = document.querySelector('.gps-checkin-form');
            if (form) {
                let imgInput = form.querySelector('input[name="image"]');
                if (!imgInput) {
                    imgInput = document.createElement('input');
                    imgInput.type = 'hidden';
                    imgInput.name = 'image';
                    form.appendChild(imgInput);
                }
                imgInput.value = capturedImageData;

                let teachingInput = form.querySelector('input[name="is_teaching"]');
                if (window.isTeachingCheckin) {
                    if (!teachingInput) {
                        teachingInput = document.createElement('input');
                        teachingInput.type = 'hidden';
                        teachingInput.name = 'is_teaching';
                        teachingInput.value = '1';
                        form.appendChild(teachingInput);
                    }
                } else {
                    if (teachingInput) {
                        teachingInput.remove();
                    }
                }

                form.submit();
                return;
            }
        }

        if (currentMode === 'gps_checkout') {
            const form = document.querySelector('.gps-checkout-form');
            if (form) {
                let imgInput = form.querySelector('input[name="image"]');
                if (!imgInput) {
                    imgInput = document.createElement('input');
                    imgInput.type = 'hidden';
                    imgInput.name = 'image';
                    form.appendChild(imgInput);
                }
                imgInput.value = capturedImageData;
                
                if (currentLat && currentLng) {
                    let latInput = form.querySelector('input[name="latitude"]');
                    if (latInput) latInput.value = currentLat;
                    let lngInput = form.querySelector('input[name="longitude"]');
                    if (lngInput) lngInput.value = currentLng;
                }
                form.submit();
                return;
            }
        }

        const data = {
            _token: '{{ csrf_token() }}',
            image: capturedImageData
        };

        if (currentMode === 'checkin' || currentMode === 'teaching_checkin') {
            data.user_id = '{{ $selectedGpsUser->id ?? '' }}';
            data.date = '{{ $gpsDate ?? '' }}';
            if (currentMode === 'teaching_checkin') {
                data.is_teaching = 1;
            }
            if (currentLat && currentLng) {
                data.latitude = currentLat;
                data.longitude = currentLng;
            }
        } else {
            data.attendance_id = currentAttendanceId;
            if (currentLat && currentLng) {
                data.latitude = currentLat;
                data.longitude = currentLng;
            }
        }

        const url = (currentMode === 'checkin' || currentMode === 'teaching_checkin') ?
            '{{ route('admin.work-shifts.image-check-in') }}' :
            '{{ route('admin.work-shifts.image-check-out') }}';

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: result.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                throw new Error(result.message || 'Có lỗi xảy ra');
            }
        } catch (err) {
            console.error(err);
            Swal.fire('Lỗi', err.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Xác nhận';
        }
    }

    // Intercept GPS form submits to require photo capture
    document.addEventListener('DOMContentLoaded', function() {
        const checkinForm = document.querySelector('.gps-checkin-form');
        if (checkinForm) {
            checkinForm.addEventListener('submit', function(e) {
                const imgInput = checkinForm.querySelector('input[name="image"]');
                if (imgInput && imgInput.value) {
                    return; // Let the form submit if image is already captured
                }
                e.preventDefault();
                openCameraModal(null, 'gps_checkin');
            });
        }

        const checkoutForm = document.querySelector('.gps-checkout-form');
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                const imgInput = checkoutForm.querySelector('input[name="image"]');
                if (imgInput && imgInput.value) {
                    return; // Let the form submit if image is already captured
                }
                e.preventDefault();
                const attIdInput = checkoutForm.querySelector('input[name="attendance_id"]');
                const attId = attIdInput ? attIdInput.value : null;
                openCameraModal(attId, 'gps_checkout');
            });
        }
    });

    function viewAttendanceImage(imageUrl, lat, lng) {
        const modal = new bootstrap.Modal(document.getElementById('viewImageModal'));
        const img = document.getElementById('attendanceImageFull');
        const spinner = document.getElementById('imageLoadingSpinner');
        const coordInfo = document.getElementById('imageCoordinatesInfo');
        const coordText = document.getElementById('imageCoordText');
        const coordMapLink = document.getElementById('imageCoordMapLink');

        img.classList.add('d-none');
        spinner.classList.remove('d-none');
        img.src = imageUrl;

        // Hiển thị tọa độ
        if (lat && lng) {
            coordText.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
            coordMapLink.href = 'https://www.google.com/maps?q=' + lat + ',' + lng;
            coordInfo.classList.remove('d-none');
        } else {
            coordInfo.classList.add('d-none');
        }

        img.onload = function() {
            spinner.classList.add('d-none');
            img.classList.remove('d-none');
        };

        img.onerror = function() {
            spinner.innerHTML =
                '<div class="text-danger p-4"><i class="fas fa-exclamation-triangle me-2"></i> Không tìm thấy ảnh</div>';
        };

        modal.show();
    }

    function switchView(view) {
        @if ($canManageTeaching)
        const calendarContainer = document.getElementById('calendarViewContainer');
        const tableContainer = document.getElementById('tableViewContainer');
        const btnCalendar = document.getElementById('btnViewCalendar');
        const btnTable = document.getElementById('btnViewTable');

        if (!calendarContainer || !tableContainer) return;

        if (view === 'calendar') {
            calendarContainer.classList.remove('d-none');
            tableContainer.classList.add('d-none');
            if (btnCalendar) btnCalendar.style.background = 'rgba(0, 0, 0, 0.15)';
            if (btnTable) btnTable.style.background = 'transparent';
        } else {
            calendarContainer.classList.add('d-none');
            tableContainer.classList.remove('d-none');
            if (btnCalendar) btnCalendar.style.background = 'transparent';
            if (btnTable) btnTable.style.background = 'rgba(0, 0, 0, 0.15)';
        }
        localStorage.setItem('attendance_view_mode', view);
        @endif
    }

    // Khôi phục kiểu xem đã lưu
    document.addEventListener('DOMContentLoaded', function() {
        @if ($canManageTeaching)
        const savedView = localStorage.getItem('attendance_view_mode') || 'calendar';
        switchView(savedView);
        @else
        switchView('calendar');
        @endif
    });

    // Live clock for Check-in / Check-out panel
    function updateLiveClock() {
        const clockEl = document.getElementById('liveClock');
        if (!clockEl) return;
        const now = new Date();
        const timeZoneName = Intl.DateTimeFormat().resolvedOptions().timeZone;
        clockEl.textContent = now.toLocaleTimeString('vi-VN') + ' (' + timeZoneName + ')';
    }
    document.addEventListener('DOMContentLoaded', function() {
        updateLiveClock();
        setInterval(updateLiveClock, 1000);
    });
</script>

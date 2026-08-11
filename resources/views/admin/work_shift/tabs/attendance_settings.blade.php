<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h6 class="fw-bold mb-0"><i class="fas fa-sliders-h me-2 text-primary"></i>Cài đặt Giờ vào làm (Áp dụng cho toàn bộ nhân viên)</h6>
        <p class="text-muted small mb-0 mt-1">Hệ thống sẽ tự động xác định <strong>buổi sáng / chiều</strong> dựa trên giờ check-in và so sánh với giờ bắt đầu ca để đánh dấu <span class="badge bg-danger">Đi muộn</span>.</p>
    </div>
    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.work-shifts.attendance-settings.save') }}" method="POST">
            @csrf
            <div class="row g-4">
                {{-- Buổi Sáng --}}
                <div class="col-12">
                    <div class="p-3 bg-light rounded-3 border">
                        <h6 class="fw-bold text-warning mb-3"><i class="fas fa-sun me-2"></i>Buổi Sáng</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Giờ bắt đầu ca sáng</label>
                                <input type="time" name="morning_start_time" class="form-control"
                                    value="{{ $attendanceSettings['morning_start_time'] ?? '08:00' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Phút nới rộng (Đi muộn)</label>
                                <div class="input-group">
                                    <input type="number" name="morning_late_tolerance" class="form-control" min="0" max="120"
                                        value="{{ $attendanceSettings['morning_late_tolerance'] ?? '15' }}" required>
                                    <span class="input-group-text">phút</span>
                                </div>
                                <div class="form-text">Check-in sau <strong>Giờ bắt đầu + Phút nới rộng</strong> sẽ bị tính muộn.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Kết thúc buổi sáng (để phân biệt sáng/chiều)</label>
                                <input type="time" name="morning_end_time" class="form-control"
                                    value="{{ $attendanceSettings['morning_end_time'] ?? '12:00' }}" required>
                                <div class="form-text">Check-in trước giờ này → tính là buổi sáng.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Buổi Chiều --}}
                <div class="col-12">
                    <div class="p-3 bg-light rounded-3 border">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-cloud-sun me-2"></i>Buổi Chiều</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Giờ bắt đầu ca chiều</label>
                                <input type="time" name="afternoon_start_time" class="form-control"
                                    value="{{ $attendanceSettings['afternoon_start_time'] ?? '13:30' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Phút nới rộng (Đi muộn)</label>
                                <div class="input-group">
                                    <input type="number" name="afternoon_late_tolerance" class="form-control" min="0" max="120"
                                        value="{{ $attendanceSettings['afternoon_late_tolerance'] ?? '15' }}" required>
                                    <span class="input-group-text">phút</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Giờ kết thúc ca chiều</label>
                                <input type="time" name="afternoon_end_time" class="form-control"
                                    value="{{ $attendanceSettings['afternoon_end_time'] ?? '17:30' }}" required>
                                <div class="form-text">Giờ tan làm buổi chiều.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cài đặt Thông báo đi muộn --}}
                <div class="col-12">
                    <div class="p-3 bg-light rounded-3 border border-danger border-opacity-25">
                        <h6 class="fw-bold text-danger mb-3"><i class="fas fa-bell me-2"></i>Thông báo khi nhân viên đi muộn</h6>
                        <p class="text-muted small mb-3">Chọn người sẽ nhận thông báo qua hệ thống khi có nhân viên check-in bị tính <span class="badge bg-danger">Đi muộn</span>. Nếu không chọn, sẽ không gửi thông báo.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Người nhận thông báo đi muộn</label>
                                @php
                                    $lateNotifyUserId = $attendanceSettings['late_notify_user_id'] ?? '';
                                @endphp
                                <select name="late_notify_user_id" class="tom-select-user form-control">
                                    <option value="">-- Không gửi thông báo --</option>
                                    @foreach($approvingUsers as $u)
                                        <option value="{{ $u->id }}" {{ $lateNotifyUserId == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }} {{ $u->code ? '(' . $u->code . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cấu hình Phòng ban dùng Chức năng Check-in/out kèm ảnh trực tiếp (nút phụ) --}}
                <div class="col-12">
                    <div class="p-3 bg-light rounded-3 border border-primary border-opacity-25">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-camera me-2"></i>Quyền sử dụng Check-in/out kèm ảnh trực tiếp</h6>
                        <p class="text-muted small mb-3">Chọn các phòng ban được phép sử dụng nút phụ <strong>"CHECK IN KÈM ẢNH"</strong> hoặc <strong>"CHECK OUT KÈM ẢNH"</strong> trực tiếp (không bắt buộc kiểm tra GPS trong phạm vi).</p>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Các phòng ban được sử dụng</label>
                                @php
                                    $allowedDeptsRaw = $attendanceSettings['allowed_direct_image_attendance_departments'] ?? '[]';
                                    $allowedDeptIds = json_decode($allowedDeptsRaw, true) ?: [];
                                @endphp
                                <select name="allowed_direct_image_attendance_departments[]" placeholder="Chọn phòng ban..." multiple class="tom-select-user form-control">
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ in_array($dept->id, $allowedDeptIds) ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Nếu không chọn phòng ban nào, mặc định <strong>tất cả nhân viên</strong> đều có thể bấm sử dụng nút này.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cấu hình người duyệt cho từng loại đơn --}}
                <div class="col-12">
                    <div class="p-4 bg-white rounded-3 border shadow-sm">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="fas fa-users-cog me-2"></i>Cài đặt người duyệt cho từng loại đơn (Cấp duyệt thứ 2 & 3)
                        </h6>
                        <p class="text-muted small mb-4">
                            Bước 1 luôn cố định là <strong>Cấp trên trực tiếp</strong> của nhân viên gửi đơn. 
                            Để thiết lập các cấp duyệt sau đó, vui lòng chọn người duyệt cho Bước 2 và Bước 3 dưới đây. 
                            Nếu không chọn, bước đó sẽ được tự động bỏ qua.
                        </p>

                        <div class="row g-4">
                            @php
                                $leaveTypes = [
                                    'paid_under_equal_1' => ['name' => 'Nghỉ có lương (<= 1 ngày)', 'icon' => 'fa-calendar-check', 'color' => '#198754'],
                                    'paid_over_1' => ['name' => 'Nghỉ có lương (> 1 ngày)', 'icon' => 'fa-calendar-check', 'color' => '#198754'],
                                    'unpaid_under_equal_1' => ['name' => 'Nghỉ không lương (<= 1 ngày)', 'icon' => 'fa-calendar-times', 'color' => '#6c757d'],
                                    'unpaid_over_1' => ['name' => 'Nghỉ không lương (> 1 ngày)', 'icon' => 'fa-calendar-times', 'color' => '#6c757d'],
                                    'late' => ['name' => 'Xin đi muộn / Về sớm', 'icon' => 'fa-clock', 'color' => '#0dcaf0'],
                                    'overtime' => ['name' => 'Tăng ca', 'icon' => 'fa-history', 'color' => '#0d6efd'],
                                    'attendance_clarification' => ['name' => 'Giải trình chấm công', 'icon' => 'fa-edit', 'color' => '#ffc107'],
                                    'business_trip' => ['name' => 'Đi công tác', 'icon' => 'fa-briefcase', 'color' => '#6f42c1'],
                                    'compensatory' => ['name' => 'Nghỉ bù', 'icon' => 'fa-calendar-plus', 'color' => '#8e44ad'],
                                    'dept_overtime' => ['name' => 'Đề xuất tăng ca phòng ban', 'icon' => 'fa-users', 'color' => '#fd7e14'],
                                ];
                            @endphp

                            @foreach($leaveTypes as $type => $info)
                                @php
                                    $step1ApproverIds = [];
                                    $step1Raw = $attendanceSettings[$type . '_step_1_approvers'] ?? '';
                                    if (!$step1Raw) {
                                         if ($type === 'paid_under_equal_1' || $type === 'paid_over_1') {
                                             $step1Raw = $attendanceSettings['paid_step_1_approvers'] ?? '';
                                         } elseif ($type === 'unpaid_under_equal_1' || $type === 'unpaid_over_1') {
                                             $step1Raw = $attendanceSettings['unpaid_step_1_approvers'] ?? '';
                                         }
                                    }
                                    if ($step1Raw) {
                                        $decoded = json_decode($step1Raw, true);
                                        $step1ApproverIds = is_array($decoded) ? $decoded : [];
                                    }

                                    $step2ApproverIds = [];
                                    $step2Raw = $attendanceSettings[$type . '_step_2_approvers'] ?? '';
                                    if (!$step2Raw) {
                                         if ($type === 'paid_under_equal_1' || $type === 'paid_over_1') {
                                             $step2Raw = $attendanceSettings['paid_step_2_approvers'] ?? '';
                                         } elseif ($type === 'unpaid_under_equal_1' || $type === 'unpaid_over_1') {
                                             $step2Raw = $attendanceSettings['unpaid_step_2_approvers'] ?? '';
                                         }
                                    }
                                    if ($step2Raw) {
                                        $decoded = json_decode($step2Raw, true);
                                        $step2ApproverIds = is_array($decoded) ? $decoded : [];
                                    }

                                    $step3ApproverIds = [];
                                    $step3Raw = $attendanceSettings[$type . '_step_3_approvers'] ?? '';
                                    if (!$step3Raw) {
                                         if ($type === 'paid_under_equal_1' || $type === 'paid_over_1') {
                                             $step3Raw = $attendanceSettings['paid_step_3_approvers'] ?? '';
                                         } elseif ($type === 'unpaid_under_equal_1' || $type === 'unpaid_over_1') {
                                             $step3Raw = $attendanceSettings['unpaid_step_3_approvers'] ?? '';
                                         }
                                    }
                                    if ($step3Raw) {
                                        $decoded = json_decode($step3Raw, true);
                                        $step3ApproverIds = is_array($decoded) ? $decoded : [];
                                    }
                                @endphp
                                <div class="col-xl-6">
                                    <div class="card h-100 border border-light-subtle rounded-3 shadow-sm" style="border-left: 4px solid {{ $info['color'] }} !important;">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center mb-3">
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white me-2" 
                                                      style="width: 32px; height: 32px; background-color: {{ $info['color'] }}">
                                                    <i class="fas {{ $info['icon'] }}"></i>
                                                </span>
                                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;">{{ $info['name'] }}</h6>
                                            </div>
                                            
                                            @if($type !== 'dept_overtime')
                                                <div class="mb-3 p-2 bg-light rounded border border-dashed text-muted" style="font-size: 0.825rem;">
                                                    <i class="fas fa-arrow-right me-1 text-primary"></i> 
                                                    <strong>Bước 1:</strong> Cấp trên trực tiếp duyệt (Tự động)
                                                </div>
                                            @endif

                                            <div class="row g-2">
                                                @if($type === 'dept_overtime')
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="font-size: 0.75rem;">Người duyệt Bước 1</label>
                                                        <select name="{{ $type }}_step_1_approvers[]" multiple class="tom-select-user form-control">
                                                            @foreach($approvingUsers as $u)
                                                                <option value="{{ $u->id }}" {{ in_array($u->id, $step1ApproverIds) ? 'selected' : '' }}>
                                                                    {{ $u->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @endif
                                                <div class="{{ $type === 'dept_overtime' ? 'col-md-4' : 'col-md-6' }}">
                                                    <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="font-size: 0.75rem;">Người duyệt Bước 2</label>
                                                    <select name="{{ $type }}_step_2_approvers[]" multiple class="tom-select-user form-control">
                                                        @foreach($approvingUsers as $u)
                                                            <option value="{{ $u->id }}" {{ in_array($u->id, $step2ApproverIds) ? 'selected' : '' }}>
                                                                {{ $u->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="{{ $type === 'dept_overtime' ? 'col-md-4' : 'col-md-6' }}">
                                                    <label class="form-label fw-semibold small text-muted text-uppercase mb-1" style="font-size: 0.75rem;">Người duyệt Bước 3</label>
                                                    <select name="{{ $type }}_step_3_approvers[]" multiple class="tom-select-user form-control">
                                                        @foreach($approvingUsers as $u)
                                                            <option value="{{ $u->id }}" {{ in_array($u->id, $step3ApproverIds) ? 'selected' : '' }}>
                                                                {{ $u->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        initTomSelectApprovers();
                    });

                    function initTomSelectApprovers() {
                        if (typeof TomSelect !== 'undefined') {
                            document.querySelectorAll('.tom-select-user').forEach(function(el) {
                                if (!el.tomselect) {
                                    new TomSelect(el, {
                                        plugins: ['remove_button'],
                                        placeholder: el.getAttribute('placeholder') || 'Chọn người duyệt...',
                                        allowEmptyOption: true,
                                        maxOptions: null
                                    });
                                }
                            });
                        } else {
                            setTimeout(initTomSelectApprovers, 100);
                        }
                    }
                </script>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">
                        <i class="fas fa-save me-2"></i>Lưu cài đặt
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

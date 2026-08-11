@php
    $modules = [
        // Nhóm: Hệ thống & Tài khoản
        'dashboard' => 'Tổng quan hệ thống',
        'chat' => 'Trò chuyện (Chat)',
        'user' => 'Quản lý Tài khoản',
        'role' => 'Quản lý Phân quyền',
        'dept_role' => 'Phân quyền Phòng ban',
        'branch' => 'Quản lý Chi nhánh',
        'department' => 'Quản lý Phòng ban',

        // Nhóm: Chấm công & Nhân sự (Quan trọng nhất)
        'gps_attendance' => 'Chấm công GPS',
        'work_shift' => 'Cấu hình Ca làm việc',
        'attendance_location' => 'Vị trí chấm công',
        'assign_shift' => 'Phân ca nhân viên',
        'leave_request' => 'Quản lý Nghỉ phép/Đề xuất',
        'holiday' => 'Lịch Nghỉ lễ/Công ty',
        'user_document' => 'Giấy tờ nhân sự',

        // Nhóm: Đào tạo & Học viên
        'education_partners' => 'Đối tác giáo dục',
        'education_admissions' => 'Đợt tuyển sinh',
        'student_processing' => 'Xử lý hồ sơ học viên',
        'classroom' => 'Quản lý Lớp học',
        'class_schedule' => 'Lịch Khai giảng',
        'teaching_template' => 'Quy trình giảng dạy',
        'inspection_process' => 'Quy trình mẫu',

        // Nhóm: Đơn hàng & Tài chính
        'services' => 'Gói dịch vụ (Sản phẩm)',
        'orders' => 'Quản lý Đơn hàng',
        'payment_receipt' => 'Phiếu thu & Thanh toán',
        'payroll_transaction' => 'Thưởng / Phạt / Ứng lương (Tất cả)',
        'department_payroll_transaction' => 'Thưởng / Phạt / Ứng lương (Phòng ban)',
        'finance' => 'Kế toán & Tài chính',
        'proposal' => 'Đề xuất & Phê duyệt',

        // Nhóm: Marketing & Tin tức
        'marketing_budget' => 'Ngân sách marketing',
        'news' => 'Tin tức & Thông báo',
        'post' => 'Bài viết Website',
        'global_header' => 'Header Chung',
        'global_footer' => 'Footer Chung',
        'category' => 'Chuyên mục nội dung',
        'media' => 'Thư viện hình ảnh/tài liệu',

        // Nhóm: CRM & Tuyển dụng
        'crm' => 'Quản lý Khách hàng',
        'job_posting' => 'Tin tuyển dụng',
        'worker' => 'Dữ liệu Lao động',
        'dept_worker' => 'Lao động (Toàn phòng ban)',
        'ctv' => 'Cộng tác viên',

        // Nhóm: Quản lý Kho, Du lịch, Lương
        'warehouse' => 'Quản lý Kho hàng',
        'travel' => 'Du lịch & Vé',
        'dormitory' => 'Quản lý KTX',
        'all_business_results' => 'Xem tất cả kết quả kinh doanh',
        'payroll' => 'Bảng lương',
    ];
    $actions = ['view', 'create', 'update', 'delete', 'bulk_update', 'approve'];
    $rolePermissionIds = isset($role) ? $role->permissions->pluck('id')->toArray() : [];
@endphp

@php
    $isDeptDelegation = $isDeptDelegation ?? false;
@endphp

<div class="row">
    {{-- Top Section: Basic Info (Full Width) --}}
    @if (!$isDeptDelegation || !isset($role))
        <div class="col-12">
            <div class="tech-card mb-4 shadow-sm border-0">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 25px;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-info-circle me-2 bg-white bg-opacity-25 rounded-circle p-2"
                            style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></i>
                        Thông tin chức vụ
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tên hiển thị <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="display_name" class="form-control border-0 bg-light"
                                value="{{ old('display_name', $role->display_name ?? '') }}" required
                                placeholder="Ví dụ: Quản trị viên, Nhân viên kinh doanh...">
                        </div>

                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-bold small text-uppercase text-muted">Mã chức vụ (Name) <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control border-0 bg-light"
                                value="{{ old('name', $role->name ?? '') }}" required
                                placeholder="Ví dụ: admin, sales_agent..."
                                {{ isset($role) && in_array($role->name, ['admin', 'employee', 'customer']) ? 'readonly' : '' }}>

                            @if (isset($role) && in_array($role->name, ['admin', 'employee', 'customer']))
                                <div class="form-text small text-warning"><i class="fas fa-lock me-1"></i> Không thể đổi
                                    mã
                                    của chức vụ hệ thống</div>
                            @else
                                <div class="form-text small">Mã chức vụ viết liền không dấu, không khoảng trắng</div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Phòng ban</label>
                            @if ($isDeptDelegation)
                                <input type="text" class="form-control border-0 bg-light" value="{{ auth()->user()->department->name ?? 'N/A' }}" disabled>
                                <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
                            @else
                                <select name="department_id" id="department_id" class="form-select border-0 bg-light tom-select">
                                    <option value="">-- Chọn phòng ban --</option>
                                    @foreach ($departments ?? [] as $id => $name)
                                        <option value="{{ $id }}"
                                            {{ old('department_id', $role->department_id ?? '') == $id ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            <div class="form-text small">Gắn chức vụ này vào một phòng ban cụ thể</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endif

{{-- Bottom Section: Permissions (Full Width) --}}
<div class="col-12">
    <div class="tech-card mb-4 shadow-sm border-0">
        <div class="tech-header"
            style="background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%); padding: 16px 25px;">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-key me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></i>
                Phân quyền theo Module
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 300px;" class="ps-4 py-3">MODULE / TÍNH NĂNG</th>
                            <th class="text-center py-3" style="width: 100px;">XEM</th>
                            <th class="text-center py-3" style="width: 100px;">THÊM</th>
                            <th class="text-center py-3" style="width: 100px;">SỬA</th>
                            <th class="text-center py-3" style="width: 100px;">XÓA</th>
                            <th class="text-center py-3" style="width: 120px;">XỬ LÝ HÀNG LOẠT</th>
                            <th class="text-center py-3" style="width: 100px;">DUYỆT</th>
                            <th class="text-center pe-4 py-3" style="width: 150px;">CHỌN NHANH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($modules as $moduleKey => $moduleName)
                            @php
                                $hasAnyGrantable = false;
                                if (!$isDeptDelegation) {
                                    $hasAnyGrantable = true;
                                } else {
                                    foreach ($actions as $act) {
                                        $pName = "{$act}_{$moduleKey}";
                                        $p = \App\Models\Permission::where('name', $pName)->first();
                                        if ($p && in_array($p->id, $grantableIds ?? [])) {
                                            $hasAnyGrantable = true;
                                            break;
                                        }
                                    }
                                }
                            @endphp

                            @if ($hasAnyGrantable)
                                <tr class="module-row border-bottom" data-module="{{ $moduleKey }}">
                                <td class="fw-bold ps-4 text-dark py-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-folder-open text-muted me-2 small"></i>
                                        {{ $moduleName }}
                                    </div>
                                </td>
                                @foreach ($actions as $action)
                                    @php
                                        $permissionName = "{$action}_{$moduleKey}";
                                        $permission = \App\Models\Permission::where('name', $permissionName)->first();

                                        $isGrantable = true;
                                        if ($isDeptDelegation && $permission) {
                                            $isGrantable = in_array($permission->id, $grantableIds ?? []);
                                        }
                                    @endphp
                                    <td class="text-center {{ ($permission && $isGrantable) ? 'cursor-pointer' : '' }} py-3"
                                        onclick="{{ ($permission && $isGrantable) ? 'toggleCheckbox(event, \'perm_' . $permission->id . '\')' : '' }}"
                                        style="{{ ($permission && $isGrantable) ? 'cursor: pointer;' : '' }}">
                                        @if ($permission && $isGrantable)
                                            <div class="form-check d-inline-block">
                                                <input class="form-check-input module-permission border-2"
                                                    type="checkbox" name="permissions[]"
                                                    value="{{ $permission->id }}" id="perm_{{ $permission->id }}"
                                                    data-module="{{ $moduleKey }}"
                                                    {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}>
                                            </div>
                                        @else
                                            <span class="text-muted opacity-25">--</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center pe-4 py-3">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 select-all-module fw-bold"
                                        data-module="{{ $moduleKey }}" style="font-size: 0.75rem;">
                                        <i class="fas fa-check-double me-1"></i> Tất cả
                                    </button>
                                </td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Final Actions --}}
    <div class="d-flex gap-2 justify-content-end mb-4">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-light rounded-pill px-5 fw-bold shadow-sm">
            <i class="fas fa-times me-1"></i> Hủy bỏ
        </a>
        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
            <i class="fas fa-save me-1"></i> {{ isset($role) ? 'Cập nhật' : 'Lưu' }} chức vụ ngay
        </button>
    </div>
</div>
</div>

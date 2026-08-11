<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions for User Management
        $permissions = [
            'view_dashboard' => 'Xem bảng điều khiển',
            'view_user' => 'Xem danh sách tài khoản',
            'create_user' => 'Thêm mới tài khoản',
            'update_user' => 'Chỉnh sửa tài khoản',
            'delete_user' => 'Xóa tài khoản',
            'assign_role' => 'Phân quyền tài khoản',

            // Permissions for Role Management
            'view_role' => 'Xem danh sách chức vụ',
            'create_role' => 'Thêm mới chức vụ',
            'update_role' => 'Chỉnh sửa chức vụ',
            'delete_role' => 'Xóa chức vụ',
            'view_dept_role' => 'Phân quyền phòng ban (giới hạn theo quyền cá nhân)',

            // Permissions for Media Manager
            'view_media' => 'Xem tài liệu an toàn',
            'create_media' => 'Tải lên tài liệu',
            'update_media' => 'Chỉnh sửa tài liệu',
            'delete_media' => 'Xóa tài liệu',

            // Permissions for Inspection Process
            'view_inspection_process' => 'Xem quy trình mẫu',
            'create_inspection_process' => 'Tạo quy trình mẫu',
            'update_inspection_process' => 'Chỉnh sửa quy trình mẫu',
            'delete_inspection_process' => 'Xóa quy trình mẫu',

            // Permissions for Proposal Management
            'view_proposal' => 'Xem danh sách đề xuất',
            'create_proposal' => 'Tạo đề xuất mới',
            'approve_proposal' => 'Ký duyệt đề xuất',
            'delete_proposal' => 'Xóa đề xuất',

            // Permissions for Inspections
            'view_inspections' => 'Xem đợt đăng kiểm',
            'create_inspections' => 'Thêm đợt đăng kiểm',
            'update_inspections' => 'Cập nhật đợt đăng kiểm',
            'delete_inspections' => 'Xóa đợt đăng kiểm',
            'approve_inspections' => 'Duyệt đợt đăng kiểm',

            // Permissions for CRM
            'view_crm' => 'Xem khách hàng',
            'create_crm' => 'Thêm khách hàng',
            'update_crm' => 'Cập nhật khách hàng',
            'delete_crm' => 'Xóa khách hàng',

            // Permissions for Finance
            'view_finance' => 'Xem tài chính & phí',
            'create_finance' => 'Thêm giao dịch',
            'update_finance' => 'Cập nhật giao dịch',
            'delete_finance' => 'Xóa giao dịch',

            // Permissions for Marketing Budget
            'view_marketing_budget' => 'Xem ngân sách marketing',
            'create_marketing_budget' => 'Thêm ngân sách marketing',
            'update_marketing_budget' => 'Cập nhật ngân sách marketing',
            'delete_marketing_budget' => 'Xóa ngân sách marketing',

            // Permissions for News
            'view_news' => 'Xem danh sách tin tức',
            'create_news' => 'Tạo tin tức',
            'update_news' => 'Cập nhật tin tức',
            'delete_news' => 'Xóa tin tức',

            // Permissions for Branch (Chi nhánh)
            'view_branch' => 'Xem chi nhánh',
            'create_branch' => 'Thêm chi nhánh',
            'update_branch' => 'Cập nhật chi nhánh',
            'delete_branch' => 'Xóa chi nhánh',

            // Permissions for Department (Phòng ban)
            'view_department' => 'Xem phòng ban',
            'create_department' => 'Thêm phòng ban',
            'update_department' => 'Cập nhật phòng ban',
            'delete_department' => 'Xóa phòng ban',

            // Permissions for Education Partners
            'view_education_partners' => 'Xem đối tác giáo dục',
            'create_education_partners' => 'Thêm đối tác giáo dục',
            'update_education_partners' => 'Cập nhật đối tác giáo dục',
            'delete_education_partners' => 'Xóa đối tác giáo dục',

            // Permissions for Education Admissions
            'view_education_admissions' => 'Xem đợt tuyển sinh',
            'create_education_admissions' => 'Thêm đợt tuyển sinh',
            'update_education_admissions' => 'Cập nhật đợt tuyển sinh',
            'delete_education_admissions' => 'Xóa đợt tuyển sinh',

            // Permissions for Student Processing
            'view_student_processing' => 'Xem xử lý hồ sơ học viên',
            'create_student_processing' => 'Thêm hồ sơ học viên',
            'update_student_processing' => 'Cập nhật xử lý hồ sơ học viên',
            'delete_student_processing' => 'Xóa hồ sơ học viên',

            // Permissions for Work Shift Management
            'view_gps_attendance' => 'Xem chấm công GPS',
            'create_gps_attendance' => 'Thêm chấm công GPS (Check-in/out)',
            'update_gps_attendance' => 'Sửa chấm công GPS',
            'delete_gps_attendance' => 'Xóa chấm công GPS',

            'view_work_shift' => 'Xem ca làm việc',
            'create_work_shift' => 'Thêm ca làm việc',
            'update_work_shift' => 'Sửa ca làm việc',
            'delete_work_shift' => 'Xóa ca làm việc',

            'view_attendance_location' => 'Xem nơi chấm công',
            'create_attendance_location' => 'Thêm nơi chấm công',
            'update_attendance_location' => 'Sửa nơi chấm công',
            'delete_attendance_location' => 'Xóa nơi chấm công',

            'view_assign_shift' => 'Xem phân ca nhân viên',
            'create_assign_shift' => 'Phân ca nhân viên',
            'update_assign_shift' => 'Cập nhật phân ca nhân viên',
            'delete_assign_shift' => 'Xóa phân ca nhân viên',

            // Permissions for Leave Request
            'view_leave_request' => 'Xem đề xuất nghỉ phép',
            'create_leave_request' => 'Tạo đề xuất nghỉ phép',
            'approve_leave_request' => 'Duyệt đề xuất nghỉ phép',
            'delete_leave_request' => 'Xóa đề xuất nghỉ phép',

            // Permissions for Holiday
            'view_holiday' => 'Xem ngày lễ/nghỉ',
            'create_holiday' => 'Thêm ngày lễ/nghỉ',
            'update_holiday' => 'Sửa ngày lễ/nghỉ',
            'delete_holiday' => 'Xóa ngày lễ/nghỉ',

            // Permissions for User Documents (Giấy tờ cá nhân)
            'view_user_document' => 'Xem giấy tờ cá nhân nhân viên',
            'create_user_document' => 'Tải lên giấy tờ cá nhân',
            'delete_user_document' => 'Xóa giấy tờ cá nhân',

            // Permissions for Orders Management
            'view_orders' => 'Xem đơn hàng',
            'create_orders' => 'Tạo đơn hàng',

            // Permissions for payment receipt
            'view_payment_receipt' => 'Xem phiếu thu',
            'create_payment_receipt' => 'Thu phí',
            'update_payment_receipt' => 'Cập nhật phiếu thu',

            // Permissions for Services Management
            'view_services' => 'Xem dịch vụ',
            'update_services' => 'Cập nhật dịch vụ',
            'delete_services' => 'Xóa dịch vụ',

            // Permissions for Payroll Transactions
            'view_payroll_transaction' => 'Xem giao dịch thưởng/phạt',
            'create_payroll_transaction' => 'Thêm giao dịch thưởng/phạt',
            'update_payroll_transaction' => 'Sửa giao dịch thưởng/phạt',
            'delete_payroll_transaction' => 'Xóa giao dịch thưởng/phạt',
            'approve_payroll_transaction' => 'Duyệt giao dịch thưởng/phạt',
            'view_department_payroll_transaction' => 'Xem giao dịch thưởng/phạt toàn phòng ban',

            // Permissions for Job Posting (Tuyển dụng)
            'view_job_posting' => 'Xem tin tuyển dụng',
            'create_job_posting' => 'Thêm tin tuyển dụng',
            'update_job_posting' => 'Cập nhật tin tuyển dụng',
            'delete_job_posting' => 'Xóa tin tuyển dụng',

            // Permissions for Worker (Lao động)
            'view_worker' => 'Xem lao động',
            'create_worker' => 'Thêm lao động',
            'update_worker' => 'Cập nhật lao động',
            'delete_worker' => 'Xóa lao động',
            'bulk_update_worker' => 'Xử lý hàng loạt ứng viên',

            // Permissions for Department-wide Worker Management
            'view_dept_worker' => 'Xem lao động toàn phòng ban',
            'create_dept_worker' => 'Thêm lao động toàn phòng ban',
            'update_dept_worker' => 'Cập nhật lao động toàn phòng ban',
            'delete_dept_worker' => 'Xóa lao động toàn phòng ban',

            // Permissions for Chat
            'view_chat' => 'Xem chat',
            'create_chat' => 'Tạo chat',
            'update_chat' => 'Cập nhật chat',
            'delete_chat' => 'Xóa chat',
            'chat' => 'được chat',

            // Permissions for Post
            'view_post' => 'Xem bài viết',
            'create_post' => 'Tạo bài viết',
            'update_post' => 'Cập nhật bài viết',
            'delete_post' => 'Xóa bài viết',

            // Permissions for Global Header/Footer (shared across all posts)
            'view_global_header' => 'Xem cấu hình Header chung',
            'create_global_header' => 'Tạo cấu hình Header chung',
            'update_global_header' => 'Cập nhật Header chung',
            'delete_global_header' => 'Xóa/khôi phục Header chung',

            'view_global_footer' => 'Xem cấu hình Footer chung',
            'create_global_footer' => 'Tạo cấu hình Footer chung',
            'update_global_footer' => 'Cập nhật Footer chung',
            'delete_global_footer' => 'Xóa/khôi phục Footer chung',

            // Permissions for Category
            'view_category' => 'Xem chuyên mục',
            'create_category' => 'Thêm chuyên mục',
            'update_category' => 'Cập nhật chuyên mục',
            'delete_category' => 'Xóa chuyên mục',

            // Permissions for Classroom
            'view_classroom' => 'Xem lớp học',
            'create_classroom' => 'Tạo lớp học',
            'update_classroom' => 'Cập nhật lớp học',
            'delete_classroom' => 'Xóa lớp học',

            // Permissions for Class Schedule
            'view_class_schedule' => 'Xem lịch khai giảng',
            'create_class_schedule' => 'Tạo lịch khai giảng',
            'update_class_schedule' => 'Cập nhật lịch khai giảng',
            'delete_class_schedule' => 'Xóa lịch khai giảng',

            // Permissions for Teaching Template
            'view_teaching_template' => 'Xem mẫu quy trình giảng dạy',
            'create_teaching_template' => 'Thêm mẫu quy trình giảng dạy',
            'update_teaching_template' => 'Cập nhật mẫu quy trình giảng dạy',
            'delete_teaching_template' => 'Xóa mẫu quy trình giảng dạy',

            // Permissions for Payroll (Bảng lương)
            'view_payroll' => 'Xem bảng lương',
            'create_payroll' => 'Tạo bảng lương',
            'update_payroll' => 'Cập nhật bảng lương',
            'delete_payroll' => 'Xóa bảng lương',
            'approve_payroll' => 'Duyệt bảng lương',

            // Permissions for CRM / Contacts (Liên hệ)
            'view_crm' => 'Xem liên hệ khách hàng',
            'create_crm' => 'Thêm liên hệ khách hàng',
            'update_crm' => 'Cập nhật liên hệ khách hàng',
            'delete_crm' => 'Xóa liên hệ khách hàng',

            // Permissions for Warehouse (Kho)
            'view_warehouse' => 'Xem kho hàng',
            'create_warehouse' => 'Thêm phiếu kho',
            'update_warehouse' => 'Cập nhật phiếu kho',
            'delete_warehouse' => 'Xóa phiếu kho',

            // Permissions for Travel & Ticketing (Du lịch & Vé)
            'view_travel' => 'Xem du lịch & vé máy bay',
            'view_all_business_results' => 'Xem tất cả kết quả kinh doanh',
            'create_travel' => 'Thêm vé / tour',
            'update_travel' => 'Cập nhật vé / tour',
            'delete_travel' => 'Xóa vé / tour',

            // Permissions for CTV (Cộng tác viên)
            'view_ctv' => 'Xem cộng tác viên',
            'create_ctv' => 'Thêm cộng tác viên',
            'update_ctv' => 'Cập nhật cộng tác viên',
            'delete_ctv' => 'Xóa cộng tác viên',

            // Permissions for Dormitories (Quản lý KTX)
            'view_dormitory' => 'Xem danh sách KTX',
            'create_dormitory' => 'Thêm phòng KTX',
            'update_dormitory' => 'Chỉnh sửa phòng KTX',
            'delete_dormitory' => 'Xóa phòng KTX',
        ];

        foreach ($permissions as $name => $displayName) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['display_name' => $displayName]
            );
        }

        // Assign to Admin Role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo(array_keys($permissions));
        }

        $this->command->info('User permissions seeded successfully.');
    }
}

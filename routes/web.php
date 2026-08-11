<?php

use App\Http\Controllers\Admin\DashboardController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LaborController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/home');
});

// Post Frontend Routes (Moved to bottom to avoid conflicts)

// Universal Fallback Route for Missing Storage Symlink on Shared Hosting (handles all files in storage/app/public)
Route::get('storage/{path}', [\App\Http\Controllers\Admin\UserController::class, 'servePublicStorageFile'])->where('path', '.*')->name('storage.fallback');

// Auth Routes
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('login-student', [AuthController::class, 'showStudentLogin'])->name('login-student');
Route::post('login-student', [AuthController::class, 'studentLogin'])->name('login-student.post');
Route::post('logout-student', [AuthController::class, 'studentLogout'])->name('logout-student');
Route::get('login-labor', [AuthController::class, 'showLaborLogin'])->name('login-labor');
Route::post('login-labor', [AuthController::class, 'laborLogin'])->name('login-labor.post');
Route::post('logout-labor', [AuthController::class, 'laborLogout'])->name('logout-labor');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Labor Routes (authenticated)
Route::middleware(['labor.auth'])->prefix('labor')->name('labor.')->group(function () {
    Route::get('/profile', [LaborController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [LaborController::class, 'profileEdit'])->name('profile.edit');
    Route::put('/profile', [LaborController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/reward', [LaborController::class, 'reward'])->name('reward');
    Route::get('/attendance', [LaborController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/check-in', [LaborController::class, 'attendanceCheckIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [LaborController::class, 'attendanceCheckOut'])->name('attendance.check-out');
    Route::get('/program', [LaborController::class, 'publicProgram'])->name('program');
});

// Student Routes (authenticated)
Route::middleware(['student.auth'])->prefix('student')->name('student.')->group(function () {
    Route::get('/program', [StudentController::class, 'publicProgram'])->name('program');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [StudentController::class, 'profileEdit'])->name('profile.edit');
    Route::put('/profile', [StudentController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/schedule', [StudentController::class, 'schedule'])->name('schedule');
    Route::get('/grades', [StudentController::class, 'grades'])->name('grades');
});

// Contact Form Submission
Route::post('/contacts', [\App\Http\Controllers\ContactController::class, 'store'])->name('contacts.store');
Route::post('/ticket-bookings', [\App\Http\Controllers\TicketBookingController::class, 'store'])->name('ticket-bookings.store');
Route::post('/tour-group-bookings', [\App\Http\Controllers\PublicTourBookingController::class, 'store'])->name('tour-group-bookings.store');

// Job Application Submission
Route::post('/jobs/{job_posting}/apply', [\App\Http\Controllers\Admin\JobPostingController::class, 'publicApply'])->name('jobs.apply');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.profile.show');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notification Routes
    Route::post('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back();
    })->name('notifications.read');

    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read-all');

    // User Management
    Route::get('users/export', [\App\Http\Controllers\Admin\UserController::class, 'export'])->name('users.export');
    Route::get('users/download-template', [\App\Http\Controllers\Admin\UserController::class, 'downloadTemplate'])->name('users.download-template');
    Route::post('users/import-json', [\App\Http\Controllers\Admin\UserController::class, 'importJson'])->name('users.import-json');
    Route::post('users/bulk-delete', [\App\Http\Controllers\Admin\UserController::class, 'bulkDestroy'])->name('users.bulk-delete');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    Route::patch('users/{user}/role', [\App\Http\Controllers\Admin\UserController::class, 'updateRole'])->name('users.update_role');
    Route::patch('users/{user}/branch', [\App\Http\Controllers\Admin\UserController::class, 'updateBranch'])->name('users.update_branch');
    Route::patch('users/{user}/department', [\App\Http\Controllers\Admin\UserController::class, 'updateDepartment'])->name('users.update_department');
    Route::patch('users/{user}/manager', [\App\Http\Controllers\Admin\UserController::class, 'updateManager'])->name('users.update_manager');

    // User Documents (Giấy tờ cá nhân) - Đã chuyển sang module Media chung

    // Role Management
    Route::get('roles/{role}/assign-dept', [\App\Http\Controllers\Admin\RoleController::class, 'editDept'])->name('roles.editDept');
    Route::put('roles/{role}/assign-dept', [\App\Http\Controllers\Admin\RoleController::class, 'updateDept'])->name('roles.updateDept');
    Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);

    // Inspection Process Management
    Route::resource('inspection-processes', \App\Http\Controllers\Admin\InspectionProcessController::class);

    // Inspection Execution
    // Route::resource('inspections', \App\Http\Controllers\Admin\InspectionController::class);
    Route::post('inspections/{inspection}/update-status', [\App\Http\Controllers\Admin\InspectionController::class, 'updateStatus'])->name('inspections.update-status');
    Route::post('inspections/{inspection}/request-approval', [\App\Http\Controllers\Admin\InspectionController::class, 'requestApproval'])->name('inspections.request-approval');

    // Work Shifts & Attendance
    // Work shifts and assignments
    Route::resource('work-shifts', \App\Http\Controllers\Admin\WorkShiftController::class)->except(['create', 'show', 'edit']);
    Route::get('work-shifts/assign-create', [\App\Http\Controllers\Admin\WorkShiftController::class, 'assignCreateForm'])->name('work-shifts.assign.create.form');
    Route::post('work-shifts/assign-create', [\App\Http\Controllers\Admin\WorkShiftController::class, 'assignCreateSave'])->name('work-shifts.assign.create.save');
    Route::get('work-shifts/assign/{user}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'assignForm'])->name('work-shifts.assign.form');
    Route::post('work-shifts/assign/{user}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'assignSave'])->name('work-shifts.assign.save');

    // Attendance actions
    Route::get('work-shifts/export-attendances', [\App\Http\Controllers\Admin\WorkShiftController::class, 'exportAttendances'])->name('work-shifts.export-attendances');
    Route::get('work-shifts/export-late-attendances', [\App\Http\Controllers\Admin\WorkShiftController::class, 'exportLateAttendances'])->name('work-shifts.export-late-attendances');
    Route::post('work-shifts/gps-check-in', [\App\Http\Controllers\Admin\WorkShiftController::class, 'gpsCheckIn'])->name('work-shifts.gps-check-in');
    Route::post('work-shifts/gps-check-out', [\App\Http\Controllers\Admin\WorkShiftController::class, 'gpsCheckOut'])->name('work-shifts.gps-check-out');
    Route::post('work-shifts/image-check-in', [\App\Http\Controllers\Admin\WorkShiftController::class, 'imageCheckIn'])->name('work-shifts.image-check-in');
    Route::post('work-shifts/image-check-out', [\App\Http\Controllers\Admin\WorkShiftController::class, 'imageCheckOut'])->name('work-shifts.image-check-out');
    Route::put('work-shifts/attendances/{attendance}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'updateAttendance'])->name('work-shifts.attendances.update');
    Route::delete('work-shifts/attendances/{attendance}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'destroyAttendance'])->name('work-shifts.attendances.destroy');

    // Company Holidays
    Route::post('work-shifts/holidays', [\App\Http\Controllers\Admin\WorkShiftController::class, 'storeHoliday'])->name('work-shifts.holidays.store');
    Route::put('work-shifts/holidays/{holiday}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'updateHoliday'])->name('work-shifts.holidays.update');
    Route::delete('work-shifts/holidays/{holiday}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'destroyHoliday'])->name('work-shifts.holidays.destroy');

    // Teaching Cases
    Route::patch('work-shifts/roles/{role}/teaching', [\App\Http\Controllers\Admin\WorkShiftController::class, 'toggleTeachingRole'])->name('work-shifts.roles.teaching');

    // Leave Requests
    Route::post('work-shifts/leave-requests', [\App\Http\Controllers\Admin\WorkShiftController::class, 'storeLeaveRequest'])->name('work-shifts.leave-requests.store');
    Route::post('work-shifts/dept-proposal', [\App\Http\Controllers\Admin\WorkShiftController::class, 'storeDeptShiftProposal'])->name('work-shifts.dept-proposal.store');
    Route::delete('work-shifts/leave-requests/{id}', [\App\Http\Controllers\Admin\WorkShiftController::class, 'destroyLeaveRequest'])->name('work-shifts.leave-requests.destroy');
    Route::patch('work-shifts/leave-requests/{id}/status', [\App\Http\Controllers\Admin\WorkShiftController::class, 'updateLeaveRequestStatus'])->name('work-shifts.leave-requests.status');

    // Attendance Settings (Cài đặt giờ vào làm)
    Route::post('work-shifts/attendance-settings', [\App\Http\Controllers\Admin\WorkShiftController::class, 'saveAttendanceSettings'])->name('work-shifts.attendance-settings.save');

    // Attendance Locations
    Route::resource('attendance-locations', \App\Http\Controllers\Admin\AttendanceLocationController::class)->except(['create', 'show', 'edit']);

    // Profile Management
    Route::get('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    // CRM Management
    Route::get('crm', [\App\Http\Controllers\Admin\CrmController::class, 'index'])->name('crm.index');

    // Secure Media Manager
    Route::get('media', [\App\Http\Controllers\Admin\MediaController::class, 'index'])->name('media.index');
    Route::post('media', [\App\Http\Controllers\Admin\MediaController::class, 'store'])->name('media.store');
    Route::post('media/folder', [\App\Http\Controllers\Admin\MediaController::class, 'createFolder'])->name('media.create-folder');
    Route::post('media/map', [\App\Http\Controllers\Admin\MediaController::class, 'mapFile'])->name('media.map');
    Route::post('media/bulk-delete', [\App\Http\Controllers\Admin\MediaController::class, 'bulkDestroy'])->name('media.bulk-delete');
    Route::post('media/move', [\App\Http\Controllers\Admin\MediaController::class, 'moveItems'])->name('media.move');
    Route::post('media/copy', [\App\Http\Controllers\Admin\MediaController::class, 'copyItems'])->name('media.copy');
    Route::delete('media/{filename}', [\App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('media.destroy')->where('filename', '.*');
    Route::get('media/{filename}/generate', [\App\Http\Controllers\Admin\MediaController::class, 'showGenerateForm'])->name('media.generate.form')->where('filename', '.*');
    Route::post('media/{filename}/generate', [\App\Http\Controllers\Admin\MediaController::class, 'generateDocument'])->name('media.generate')->where('filename', '.*');
    Route::post('media/{filename}/save-config', [\App\Http\Controllers\Admin\MediaController::class, 'saveConfig'])->name('media.save-config')->where('filename', '.*');

    // Finance Management
    Route::get('finance/{finance}/print', [\App\Http\Controllers\Admin\FinanceController::class, 'print'])->name('finance.print');
    Route::get('finance/export', [\App\Http\Controllers\Admin\FinanceController::class, 'exportExcel'])->name('finance.export');
    Route::resource('finance', \App\Http\Controllers\Admin\FinanceController::class)->except(['show']);
    Route::resource('funds', \App\Http\Controllers\Admin\FundController::class)->except(['show', 'create', 'edit']);
    Route::resource('banks', \App\Http\Controllers\Admin\BankController::class);

    // Payroll & Salary Management
    Route::get('fine-policies/get-amount', [\App\Http\Controllers\Admin\FinePolicyController::class, 'getAmount'])->name('fine-policies.get-amount');
    Route::post('fine-policies/bulk-delete', [\App\Http\Controllers\Admin\FinePolicyController::class, 'bulkDestroy'])->name('fine-policies.bulk-delete');
    Route::resource('fine-policies', \App\Http\Controllers\Admin\FinePolicyController::class);
    Route::get('payroll-transactions/export', [\App\Http\Controllers\Admin\PayrollTransactionController::class, 'export'])->name('payroll-transactions.export');
    Route::resource('payroll-transactions', \App\Http\Controllers\Admin\PayrollTransactionController::class)->only(['index', 'store', 'destroy']);
    Route::patch('payroll-transactions/{payroll_transaction}/approve', [\App\Http\Controllers\Admin\PayrollTransactionController::class, 'approve'])->name('payroll-transactions.approve');
    Route::patch('payroll-transactions/{payroll_transaction}/reject', [\App\Http\Controllers\Admin\PayrollTransactionController::class, 'reject'])->name('payroll-transactions.reject');
    Route::get('payrolls/export-excel', [\App\Http\Controllers\Admin\PayrollController::class, 'exportExcel'])->name('payrolls.export-excel');
    Route::get('payrolls/{payroll}/payslip', [\App\Http\Controllers\Admin\PayrollController::class, 'payslip'])->name('payrolls.payslip');
    Route::resource('payrolls', \App\Http\Controllers\Admin\PayrollController::class)->only(['index']);
    Route::post('payrolls/standard-days', [\App\Http\Controllers\Admin\PayrollController::class, 'storeStandardDays'])->name('payrolls.storeStandardDays');
    Route::post('payrolls/generate', [\App\Http\Controllers\Admin\PayrollController::class, 'generate'])->name('payrolls.generate');
    Route::post('payrolls/config/{user}', [\App\Http\Controllers\Admin\PayrollController::class, 'updateConfig'])->name('payrolls.updateConfig');
    Route::put('payrolls/{payroll}/status', [\App\Http\Controllers\Admin\PayrollController::class, 'updateStatus'])->name('payrolls.updateStatus');

    // News/Announcements Management
    Route::post('news/bulk-delete', [\App\Http\Controllers\Admin\NewsController::class, 'bulkDestroy'])->name('news.bulk-delete');
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);

    // Worldfone Call History
    Route::get('worldfone/call-history', [\App\Http\Controllers\Admin\WorldfoneController::class, 'callHistory'])->name('worldfone.call-history');
    Route::get('worldfone/playback', [\App\Http\Controllers\Admin\WorldfoneController::class, 'playback'])->name('worldfone.playback');
    Route::get('worldfone/calls-for-phone', [\App\Http\Controllers\Admin\WorldfoneController::class, 'callsForPhone'])->name('worldfone.calls-for-phone');
    Route::post('worldfone/make-call', [\App\Http\Controllers\Admin\WorldfoneController::class, 'makeCall'])->name('worldfone.make-call');

    // Education Partners + nested Admissions (Đợt Tuyển Sinh)
    Route::post('education-partners/bulk-delete', [\App\Http\Controllers\Admin\EducationPartnerController::class, 'bulkDestroy'])->name('education-partners.bulk-delete');
    Route::resource('education-partners', \App\Http\Controllers\Admin\EducationPartnerController::class);
    Route::get('factories/export-index', [\App\Http\Controllers\Admin\FactoryController::class, 'exportIndex'])->name('factories.export_index');
    Route::post('factories/bulk-delete', [\App\Http\Controllers\Admin\FactoryController::class, 'bulkDestroy'])->name('factories.bulk-delete');
    Route::resource('factories', \App\Http\Controllers\Admin\FactoryController::class);
    Route::get('education-partners/{educationPartner}/dashboard', [\App\Http\Controllers\Admin\EducationPartnerController::class, 'dashboard'])
        ->name('education-partners.dashboard');

    Route::get('admissions/{admission}/dossiers', [\App\Http\Controllers\Admin\EducationAdmissionController::class, 'dossiers'])
        ->name('admissions.dossiers');
    Route::get('education-students/export', [\App\Http\Controllers\Admin\EducationStudentController::class, 'exportExcel'])
        ->name('education-students.export');
    Route::get('education-students/import-template', [\App\Http\Controllers\Admin\EducationStudentController::class, 'downloadTemplate'])
        ->name('education-students.import-template');
    Route::post('education-students/import', [\App\Http\Controllers\Admin\EducationStudentController::class, 'importExcel'])
        ->name('education-students.import');
    Route::post('education-students/import-json', [\App\Http\Controllers\Admin\EducationStudentController::class, 'importJson'])
        ->name('education-students.import-json');
    Route::get('education-students', [\App\Http\Controllers\Admin\EducationStudentController::class, 'index'])
        ->name('education-students.index');
    Route::get('education-students/{student}/classrooms', [\App\Http\Controllers\Admin\EducationStudentController::class, 'getClassrooms'])
        ->name('education-students.classrooms');
    Route::post('education-students/{student}/update-classrooms', [\App\Http\Controllers\Admin\EducationStudentController::class, 'updateClassrooms'])
        ->name('education-students.update-classrooms');
    Route::delete('education-students/{student}', [\App\Http\Controllers\Admin\EducationStudentController::class, 'destroy'])
        ->name('education-students.destroy');
    Route::post('admissions/bulk-delete', [\App\Http\Controllers\Admin\EducationAdmissionController::class, 'bulkDestroy'])->name('admissions.bulk-delete');
    Route::resource('admissions', \App\Http\Controllers\Admin\EducationAdmissionController::class)
        ->except(['show']);

    Route::get('processing', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'index'])
        ->name('processing.index');
    Route::get('processing-reports', [\App\Http\Controllers\Admin\StudentProcessingReportController::class, 'index'])
        ->name('processing.reports');
    Route::get('processing/create', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'create'])
        ->name('processing.create');

    Route::post('processing', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'store'])
        ->name('processing.store');
    Route::get('processing/id-card-config', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'idCardConfig'])
        ->name('processing.id-card-config');
    Route::post('processing/id-card-config', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'saveIdCardConfig'])
        ->name('processing.id-card-config.save');
    Route::get('processing/notification-config', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'notificationConfig'])
        ->name('processing.notification-config');
    Route::post('processing/notification-config', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'saveNotificationConfig'])
        ->name('processing.notification-config.save');
    Route::get('processing/{student}/id-card', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'idCard'])
        ->name('processing.id-card');

    Route::get('processing/{student}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'show'])
        ->name('processing.show');
    Route::put('processing/{student}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'update'])
        ->name('processing.update');
    Route::delete('processing/{student}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'destroy'])
        ->name('processing.destroy');
    Route::patch('processing/{student}/stage', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateStage'])
        ->name('processing.update-stage');
    Route::patch('processing/{student}/incident', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateIncidentStatus'])
        ->name('processing.update-incident');
    Route::patch('processing/{student}/save-dossier', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'saveDossier'])
        ->name('processing.save-dossier');
    Route::put('processing/{student}/deadlines/section', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateDeadlinesSection'])
        ->name('processing.deadlines.section.update');
    Route::put('processing/{student}/checklist/section', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateChecklistSection'])
        ->name('processing.checklist.section.update');
    Route::put('processing/{student}/final-files/section', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateFinalDossierSection'])
        ->name('processing.final-files.section.update');
    Route::put('processing/{student}/finance/section', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateFinanceSection'])
        ->name('processing.finance.section.update');
    Route::put('processing/{student}/supplies', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateSupplies'])
        ->name('processing.supplies.update');
    Route::put('processing/{student}/dormitory', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'assignDormitory'])
        ->name('processing.dormitory.assign');
    Route::put('processing/{student}/dormitory-history/{history}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateDormitoryHistory'])
        ->name('processing.dormitory-history.update');
    Route::post('processing/{student}/supplies/issue', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'issueSupplies'])
        ->name('processing.supplies.issue');
    Route::get('processing/{student}/supplies/batch/{batchId}/print', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'printSupplyBatch'])
        ->name('processing.supplies.batch.print');
    Route::get('processing/{student}/supplies/{record}/print', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'printSupplyVoucher'])
        ->name('processing.supplies.print');
    Route::post('processing/{student}/finance/{fee}/pay', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'payFee'])
        ->name('processing.finance.pay');
    Route::get('api/students/by-code/{code}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'getStudentByCode'])
        ->name('api.students.by-code');
    Route::get('api/students/search', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'searchStudents'])
        ->name('api.students.search');
    Route::get('api/employees/search', [\App\Http\Controllers\Admin\UserController::class, 'searchEmployees'])
        ->name('api.employees.search');
    Route::get('api/workers/search', [\App\Http\Controllers\Admin\WorkerController::class, 'searchWorkers'])
        ->name('api.workers.search');

    Route::post('processing/{student}/deadlines', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'storeDeadline'])
        ->name('processing.deadlines.store');
    Route::post('processing/{student}/checklist-items', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'storeChecklistItem'])
        ->name('processing.checklist.store');
    Route::put('processing/{student}/checklist-items/{item}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'updateChecklistItem'])
        ->name('processing.checklist.update');
    Route::delete('processing/{student}/checklist-items/{item}', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'deleteChecklistItem'])
        ->name('processing.checklist.delete');
    Route::post('processing/{student}/checklist-items/{item}/files', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'uploadChecklistFile'])
        ->name('processing.checklist.files.upload');
    Route::delete('processing/{student}/checklist-items/{item}/files', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'deleteChecklistFile'])
        ->name('processing.checklist.files.delete');
    Route::post('processing/{student}/final-files', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'uploadFinalDossierFiles'])
        ->name('processing.final-files.upload');
    Route::delete('processing/{student}/final-files', [\App\Http\Controllers\Admin\StudentProcessingController::class, 'deleteFinalDossierFile'])
        ->name('processing.final-files.delete');
    Route::get('news/{news}/download', [\App\Http\Controllers\Admin\NewsController::class, 'downloadAttachment'])->name('news.download');

    // Branches & Departments
    Route::post('branches/bulk-delete', [\App\Http\Controllers\Admin\BranchController::class, 'bulkDestroy'])->name('branches.bulk-delete');
    Route::resource('branches', \App\Http\Controllers\Admin\BranchController::class);
    Route::post('departments/bulk-delete', [\App\Http\Controllers\Admin\DepartmentController::class, 'bulkDestroy'])->name('departments.bulk-delete');
    Route::resource('departments', \App\Http\Controllers\Admin\DepartmentController::class);

    // Proposals & Approvals
    Route::resource('proposals', \App\Http\Controllers\Admin\ProposalController::class)->only(['index', 'store', 'destroy']);
    Route::put('proposals/{proposal}/status', [\App\Http\Controllers\Admin\ProposalController::class, 'updateStatus'])->name('proposals.update-status');
    Route::post('proposals/steps/{step}/upload-file', [\App\Http\Controllers\Admin\ProposalController::class, 'uploadFile'])->name('proposals.upload-file');
    Route::delete('proposals/steps/{step}/delete-file', [\App\Http\Controllers\Admin\ProposalController::class, 'deleteFile'])->name('proposals.delete-file');
    // Viettel MySign Gateway Routes
    Route::post('proposals/{proposal}/mysign-sign', [\App\Http\Controllers\Admin\ProposalController::class, 'mySignDocument'])->name('proposals.mysign.sign');
    Route::get('proposals/{proposal}/mysign-poll', [\App\Http\Controllers\Admin\ProposalController::class, 'mySignPoll'])->name('proposals.mysign.poll');
    Route::post('proposals/{proposal}/embed-qr', [\App\Http\Controllers\Admin\ProposalController::class, 'embedQr'])->name('proposals.embed-qr');
    // Chat System
    Route::get('chat', [\App\Http\Controllers\Admin\ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/users', [\App\Http\Controllers\Admin\ChatController::class, 'fetchUsers'])->name('chat.users');
    Route::get('chat/unread-count', [\App\Http\Controllers\Admin\ChatController::class, 'unreadCount'])->name('chat.unread_count');
    Route::get('chat/conversations', [\App\Http\Controllers\Admin\ChatController::class, 'fetchConversations'])->name('chat.conversations');
    Route::get('chat/conversations/{conversation}/messages', [\App\Http\Controllers\Admin\ChatController::class, 'fetchMessages'])->name('chat.messages');
    Route::post('chat/conversations/{conversation}/messages', [\App\Http\Controllers\Admin\ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('chat/conversations/start', [\App\Http\Controllers\Admin\ChatController::class, 'startConversation'])->name('chat.start');
    Route::post('chat/conversations/group', [\App\Http\Controllers\Admin\ChatController::class, 'startGroupChat'])->name('chat.start_group');
    Route::post('chat/conversations/{conversation}/add-member', [\App\Http\Controllers\Admin\ChatController::class, 'addMember'])->name('chat.add_member');
    Route::post('chat/conversations/{conversation}/remove-member', [\App\Http\Controllers\Admin\ChatController::class, 'removeMember'])->name('chat.remove_member');
    Route::patch('chat/conversations/{conversation}/name', [\App\Http\Controllers\Admin\ChatController::class, 'updateGroupChatName'])->name('chat.update_group_name');
    Route::delete('chat/conversations/{conversation}/group', [\App\Http\Controllers\Admin\ChatController::class, 'destroyGroupChat'])->name('chat.destroy_group');

    // Global Header/Footer (shared across all posts)
    Route::get('site-layout/header', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'editHeader'])->name('site-layout.header.edit');
    Route::post('site-layout/header', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'updateHeader'])->name('site-layout.header.update');
    Route::delete('site-layout/header', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'destroyHeader'])->name('site-layout.header.destroy');

    Route::get('site-layout/footer', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'editFooter'])->name('site-layout.footer.edit');
    Route::post('site-layout/footer', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'updateFooter'])->name('site-layout.footer.update');
    Route::delete('site-layout/footer', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'destroyFooter'])->name('site-layout.footer.destroy');

    // Labor and student posts category settings
    Route::get('site-layout/labor-posts', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'editLaborPosts'])->name('site-layout.labor-posts.edit');
    Route::post('site-layout/labor-posts', [\App\Http\Controllers\Admin\SiteLayoutController::class, 'updateLaborPosts'])->name('site-layout.labor-posts.update');

    Route::resource('post-categories', \App\Http\Controllers\Admin\PostCategoryController::class);
    Route::post('posts/{post}/blocks', [\App\Http\Controllers\Admin\PostController::class, 'saveBlocks'])->name('posts.save-blocks');
    Route::post('posts/{post}/duplicate', [\App\Http\Controllers\Admin\PostController::class, 'duplicate'])->name('posts.duplicate');
    Route::get('posts-blocks-source', [\App\Http\Controllers\Admin\PostController::class, 'blocksSource'])->name('posts.blocks-source');
    Route::post('posts/{post}/copy-blocks', [\App\Http\Controllers\Admin\PostController::class, 'copyBlocksFrom'])->name('posts.copy-blocks');
    Route::post('posts/{post}/publish-block', [\App\Http\Controllers\Admin\PostController::class, 'publishBlock'])->name('posts.publish-block');
    Route::post('posts/bulk-delete', [\App\Http\Controllers\Admin\PostController::class, 'bulkDestroy'])->name('posts.bulk-delete');
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);

    // Orders Management
    Route::post('orders/bulk-delete', [\App\Http\Controllers\Admin\OrdersManagementController::class, 'bulkDestroy'])->name('orders.bulk-delete');
    Route::resource('orders', \App\Http\Controllers\Admin\OrdersManagementController::class);

    // Contact Management
    Route::post('contacts/bulk-delete', [\App\Http\Controllers\Admin\ContactController::class, 'bulkDestroy'])->name('contacts.bulk-delete');
    Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class)->only(['index', 'destroy']);

    // Job Posting (Tuyển dụng)
    Route::post('job-postings/bulk-delete', [\App\Http\Controllers\Admin\JobPostingController::class, 'bulkDestroy'])->name('job-postings.bulk-delete');
    Route::get('job-postings/{job_posting}/applicants', [\App\Http\Controllers\Admin\JobPostingController::class, 'getApplicants'])->name('job-postings.applicants');
    Route::get('job-postings/{job_posting}/applicants/export', [\App\Http\Controllers\Admin\JobPostingController::class, 'exportApplicants'])->name('job-postings.applicants.export');
    Route::post('job-postings/{job_posting}/applicants', [\App\Http\Controllers\Admin\JobPostingController::class, 'storeApplicant'])->name('job-postings.store-applicant');
    Route::post('job-postings/{job_posting}/applicants/import', [\App\Http\Controllers\Admin\JobPostingController::class, 'importApplicants'])->name('job-postings.import-applicants');
    Route::put('job-applicants/{applicant}', [\App\Http\Controllers\Admin\JobPostingController::class, 'updateApplicant'])->name('job-applicants.update');
    Route::delete('job-applicants/{applicant}', [\App\Http\Controllers\Admin\JobPostingController::class, 'destroyApplicant'])->name('job-applicants.destroy');
    Route::get('job-postings/{job_posting}/salaries', [\App\Http\Controllers\Admin\JobPostingController::class, 'getSalaries'])->name('job-postings.salaries');
    Route::resource('job-postings', \App\Http\Controllers\Admin\JobPostingController::class);

    // Work Shifts Labor (Ca làm - Lao động)
    Route::resource('work-shifts-labor', \App\Http\Controllers\Admin\WorkShiftLaborController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('work-shifts-labor/attendance-settings', [\App\Http\Controllers\Admin\WorkShiftLaborController::class, 'saveAttendanceSettings'])->name('work-shifts-labor.attendance-settings.save');


    // Marketing & Budgets
    Route::post('budgets/{budget}/allocate-campaign', [\App\Http\Controllers\Admin\BudgetController::class, 'allocateCampaign'])->name('budgets.allocate-campaign');
    Route::put('budgets/{budget}/campaigns/{jobPosting}', [\App\Http\Controllers\Admin\BudgetController::class, 'updateCampaignBudget'])->name('budgets.update-campaign');
    Route::get('budgets/overview-stats', [\App\Http\Controllers\Admin\BudgetController::class, 'overviewStats'])->name('budgets.overview-stats');
    Route::get('budgets/{budget}/export', [\App\Http\Controllers\Admin\BudgetController::class, 'exportExcel'])->name('budgets.export');
    Route::resource('budgets', \App\Http\Controllers\Admin\BudgetController::class);
    Route::get('marketing/applicants', [\App\Http\Controllers\Admin\WorkerController::class, 'marketingApplicants'])->name('marketing-applicants.index');
    Route::post('marketing/applicants/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyMarketingApplicants'])->name('marketing-applicants.bulk-delete');
    Route::get('marketing/applicants/export', [\App\Http\Controllers\Admin\WorkerController::class, 'marketingExport'])->name('marketing-applicants.export');

    // Ticket Funds
    Route::post('ticket-funds/{ticketFund}/transaction', [\App\Http\Controllers\Admin\TicketFundController::class, 'addTransaction'])->name('ticket-funds.add-transaction');
    Route::resource('ticket-funds', \App\Http\Controllers\Admin\TicketFundController::class);


    // OCR API
    Route::post('api/ocr/cccd', [\App\Http\Controllers\Admin\OcrController::class, 'scanIDCard'])->name('api.ocr.cccd');

    // Applicants (from workers table)
    Route::get('applicants', [\App\Http\Controllers\Admin\WorkerController::class, 'applicants'])->name('applicants.index');
    Route::post('applicants/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyApplicants'])->name('applicants.bulk-delete');
    Route::get('applicants/create', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantCreate'])->name('applicants.create');
    Route::post('applicants', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantStore'])->name('applicants.store');
    Route::get('applicants/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantEdit'])->name('applicants.edit');
    Route::put('applicants/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantUpdate'])->name('applicants.update');
    Route::get('applicants/export', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantExport'])->name('applicants.export');
    Route::post('applicants/import', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantImport'])->name('applicants.import');
    Route::post('applicants/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantImportJson'])->name('applicants.import-json');
    Route::patch('applicants/{worker}/update-field', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantUpdateField'])->name('applicants.update-field');
    Route::post('applicants/bulk-assign', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantBulkAssign'])->name('applicants.bulk-assign');
    Route::post('applicants/bulk-assign-dept', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantBulkAssignDept'])->name('applicants.bulk-assign-dept');
    Route::post('applicants/bulk-demand', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantBulkUpdateDemand'])->name('applicants.bulk-demand');
    Route::post('applicants/bulk-campaign', [\App\Http\Controllers\Admin\WorkerController::class, 'applicantBulkAssignCampaign'])->name('applicants.bulk-campaign');

    // Du học
    Route::prefix('du-hoc')->name('du-hoc.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocIndex'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocCreate'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocStore'])->name('store');
        Route::get('/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocEdit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocUpdate'])->name('update');
        Route::get('/export', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocExport'])->name('export');
        Route::post('/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'duHocImportJson'])->name('import-json');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyDuHoc'])->name('bulk-delete');
    });

    // Xuất khẩu
    Route::prefix('xuat-khau')->name('xuat-khau.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauIndex'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauCreate'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauStore'])->name('store');
        Route::get('/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauEdit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauUpdate'])->name('update');
        Route::get('/export', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauExport'])->name('export');
        Route::post('/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'xuatKhauImportJson'])->name('import-json');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyXuatKhau'])->name('bulk-delete');
    });

    // Khóa học
    Route::prefix('khoa-hoc')->name('khoa-hoc.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocIndex'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocCreate'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocStore'])->name('store');
        Route::get('/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocEdit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocUpdate'])->name('update');
        Route::get('/export', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocExport'])->name('export');
        Route::post('/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'khoaHocImportJson'])->name('import-json');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyKhoaHoc'])->name('bulk-delete');
    });

    // Ứng viên CTV
    Route::prefix('ung-vien-ctv')->name('ung-vien-ctv.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvIndex'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvCreate'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvStore'])->name('store');
        Route::get('/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvEdit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvUpdate'])->name('update');
        Route::get('/export', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvExport'])->name('export');
        Route::post('/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvImportJson'])->name('import-json');
        Route::post('/{worker}/convert-to-user', [\App\Http\Controllers\Admin\WorkerController::class, 'ungVienCtvConvertToUser'])->name('convert-to-user');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyUngVienCtv'])->name('bulk-delete');
    });

    // Tất cả ứng viên (Trường học không trống, nhu cầu: Du học, Xuất khẩu, Khóa học)
    Route::prefix('all-applicants')->name('all-applicants.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsIndex'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsCreate'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsStore'])->name('store');
        Route::get('/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsEdit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsUpdate'])->name('update');
        Route::get('/export', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsExport'])->name('export');
        Route::post('/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'allApplicantsImportJson'])->name('import-json');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyAllApplicants'])->name('bulk-delete');
    });

    // Trường THPT (Trường học không trống)
    Route::prefix('high-school')->name('high-school.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolIndex'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolCreate'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolStore'])->name('store');
        Route::get('/{worker}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolEdit'])->name('edit');
        Route::put('/{worker}', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolUpdate'])->name('update');
        Route::get('/export', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolExport'])->name('export');
        Route::post('/import-json', [\App\Http\Controllers\Admin\WorkerController::class, 'highSchoolImportJson'])->name('import-json');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroyHighSchool'])->name('bulk-delete');
    });

    // CTV (Users)
    Route::get('ctv', [\App\Http\Controllers\Admin\UserController::class, 'ctvIndex'])->name('ctv.index');
    Route::post('ctv/bulk-delete', [\App\Http\Controllers\Admin\UserController::class, 'bulkDestroy'])->name('ctv.bulk-delete');

    Route::get('workers/export', [\App\Http\Controllers\Admin\WorkerController::class, 'export'])->name('workers.export');
    Route::post('workers/bulk-delete', [\App\Http\Controllers\Admin\WorkerController::class, 'bulkDestroy'])->name('workers.bulk-delete');
    Route::resource('workers', \App\Http\Controllers\Admin\WorkerController::class);

    // Telesale Workspace
    Route::get('telesale', [\App\Http\Controllers\Admin\TelesaleController::class, 'index'])->name('telesale.index');
    Route::post('telesale/interaction/{worker}', [\App\Http\Controllers\Admin\TelesaleController::class, 'saveInteraction'])->name('telesale.interaction');
    Route::post('telesale/assign/{worker}', [\App\Http\Controllers\Admin\TelesaleController::class, 'assignRecruiter'])->name('telesale.assign');
    Route::post('telesale/bulk-delete', [\App\Http\Controllers\Admin\TelesaleController::class, 'bulkDestroy'])->name('telesale.bulk-delete');

    Route::post('payment-receipts', [\App\Http\Controllers\Admin\PaymentReceiptController::class, 'store']);
    Route::put('payment-receipts/{paymentReceipt}', [\App\Http\Controllers\Admin\PaymentReceiptController::class, 'update']);
    Route::patch('payment-receipts/{id}/status', [\App\Http\Controllers\Admin\PaymentReceiptController::class, 'updateStatus']);

    // booking
    Route::post('travel-ticket/import-json', [\App\Http\Controllers\Admin\BookingController::class, 'importJson'])->name('travel-ticket.import-json');
    Route::get('travel-ticket/export', [\App\Http\Controllers\Admin\BookingController::class, 'export'])->name('travel-ticket.export');
    Route::patch('travel-ticket/{booking}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('travel-ticket.update_status');
    Route::resource('travel-ticket', \App\Http\Controllers\Admin\BookingController::class);
    Route::get('tour-sales', [\App\Http\Controllers\Admin\BookingController::class, 'tourSale'])->name('tour-sales.index');
    Route::get('ticket-commissions', [\App\Http\Controllers\Admin\TicketCommissionController::class, 'index'])->name('ticket-commissions.index');
    Route::get('ticket-commissions/export', [\App\Http\Controllers\Admin\TicketCommissionController::class, 'exportExcel'])->name('ticket-commissions.export');
    Route::post('ticket-commissions/settings', [\App\Http\Controllers\Admin\TicketCommissionController::class, 'updateSettings'])->name('ticket-commissions.update-settings');
    Route::get('tour-commissions', [\App\Http\Controllers\Admin\TourCommissionController::class, 'index'])->name('tour-commissions.index');
    Route::get('tour-commissions/export', [\App\Http\Controllers\Admin\TourCommissionController::class, 'exportExcel'])->name('tour-commissions.export');

    // Business Results
    Route::get('business-results/abroad/export', [\App\Http\Controllers\Admin\BusinessResultController::class, 'exportAbroad'])->name('business-results.abroad.export');
    Route::get('business-results/domestic/export', [\App\Http\Controllers\Admin\BusinessResultController::class, 'exportDomestic'])->name('business-results.domestic.export');
    Route::get('business-results/abroad', [\App\Http\Controllers\Admin\BusinessResultController::class, 'abroad'])->name('business-results.abroad');
    Route::get('business-results/domestic', [\App\Http\Controllers\Admin\BusinessResultController::class, 'domestic'])->name('business-results.domestic');

    Route::resource('tours', \App\Http\Controllers\Admin\TourController::class)->only(['store', 'update', 'destroy']);
    Route::patch('tours/{tour}/status', [\App\Http\Controllers\Admin\TourController::class, 'updateStatus'])->name('tours.update-status');
    Route::get('/tours/{id}', [\App\Http\Controllers\Admin\TourController::class, 'show'])->name('tours.show');
    Route::get('tours/{tour}/costs-data', [\App\Http\Controllers\Admin\TourController::class, 'getCostsData'])->name('tours.costs-data');
    Route::post('tours/{tour}/costs', [\App\Http\Controllers\Admin\TourController::class, 'saveCosts'])->name('tours.save-costs');
    Route::post('tours/costs/{costId}/{type}/create-transaction', [\App\Http\Controllers\Admin\TourController::class, 'createCostTransaction'])->name('tours.costs.create-transaction');
    Route::post('tours/{tour}/materials', [\App\Http\Controllers\Admin\TourController::class, 'issueMaterials'])->name('tours.issue-materials');
    Route::get('tours/{tour}/materials/batch/{batchId}/print', [\App\Http\Controllers\Admin\TourController::class, 'printSupplyBatch'])->name('tours.materials.batch.print');
    Route::get('tours/{tour}/export-settlement', [\App\Http\Controllers\Admin\TourController::class, 'exportSettlement'])->name('tours.export-settlement');


    Route::patch('ticket-customers/{ticket_customer}/status', [\App\Http\Controllers\Admin\TicketCustomerController::class, 'updateStatus'])->name('ticket-customers.update-status');
    Route::resource('ticket-customers', \App\Http\Controllers\Admin\TicketCustomerController::class);
    Route::resource('tour-customers', \App\Http\Controllers\Admin\TourCustomerController::class);

    // Classroom Management
    Route::resource('classrooms', \App\Http\Controllers\Admin\ClassroomController::class);
    Route::post('classrooms/{classroom}/remove-student', [\App\Http\Controllers\Admin\ClassroomController::class, 'removeStudent'])->name('classrooms.remove-student');
    Route::post('classrooms/{classroom}/attendance', [\App\Http\Controllers\Admin\ClassroomController::class, 'storeAttendance'])->name('classrooms.attendance.store');
    Route::post('classrooms/{classroom}/grades', [\App\Http\Controllers\Admin\ClassroomController::class, 'storeGrades'])->name('classrooms.grades.store');
    Route::post('classrooms/{classroom}/final-grades', [\App\Http\Controllers\Admin\ClassroomController::class, 'storeFinalGrades'])->name('classrooms.final-grades.store');
    Route::post('classrooms/{classroom}/update-attitude', [\App\Http\Controllers\Admin\ClassroomController::class, 'updateAttitude'])->name('classrooms.update-attitude');

    // Class Schedules
    Route::patch('class-schedules/{class_schedule}/toggle-publish', [\App\Http\Controllers\Admin\ClassScheduleController::class, 'togglePublish'])->name('class-schedules.toggle-publish');
    Route::resource('class-schedules', \App\Http\Controllers\Admin\ClassScheduleController::class);

    // Grades Configuration
    Route::resource('classroom-grades-configs', \App\Http\Controllers\Admin\ClassroomGradesConfigController::class)->except(['create', 'show', 'edit']);

    // Warehouse Management
    Route::resource('warehouses', \App\Http\Controllers\Admin\WarehouseController::class);
    Route::post('warehouses/{warehouse}/config', [\App\Http\Controllers\Admin\WarehouseController::class, 'updateConfig'])->name('warehouses.config.update');
    Route::post('warehouses/{warehouse}/records', [\App\Http\Controllers\Admin\WarehouseController::class, 'storeRecord'])->name('warehouses.records.store');
    Route::put('warehouses/{warehouse}/records/{record}', [\App\Http\Controllers\Admin\WarehouseController::class, 'updateRecord'])->name('warehouses.records.update');
    Route::delete('warehouses/{warehouse}/records/{record}', [\App\Http\Controllers\Admin\WarehouseController::class, 'destroyRecord'])->name('warehouses.records.destroy');
    Route::get('warehouses/{warehouse}/records/{record}/print', [\App\Http\Controllers\Admin\WarehouseController::class, 'printRecordVoucher'])->name('warehouses.records.print');
    Route::get('warehouses/{warehouse}/export-template', [\App\Http\Controllers\Admin\WarehouseController::class, 'exportTemplate'])->name('warehouses.export-template');
    Route::get('warehouses/{warehouse}/export-data', [\App\Http\Controllers\Admin\WarehouseController::class, 'exportData'])->name('warehouses.export-data');
    Route::post('warehouses/{warehouse}/import', [\App\Http\Controllers\Admin\WarehouseController::class, 'import'])->name('warehouses.import');
    Route::post('warehouses/{warehouse}/import-json', [\App\Http\Controllers\Admin\WarehouseController::class, 'importJson'])->name('warehouses.import-json');
    // Teaching Sessions (Quy trình giảng dạy)
    Route::get('classrooms/{classroom}/teaching', [\App\Http\Controllers\Admin\TeachingSessionController::class, 'index'])->name('classrooms.teaching.index');
    Route::post('classrooms/{classroom}/teaching', [\App\Http\Controllers\Admin\TeachingSessionController::class, 'store'])->name('classrooms.teaching.store');
    Route::delete('classrooms/{classroom}/teaching/all', [\App\Http\Controllers\Admin\TeachingSessionController::class, 'destroyAll'])->name('classrooms.teaching.destroy-all');
    Route::put('classrooms/{classroom}/teaching/{session}', [\App\Http\Controllers\Admin\TeachingSessionController::class, 'update'])->name('classrooms.teaching.update');
    Route::delete('classrooms/{classroom}/teaching/{session}', [\App\Http\Controllers\Admin\TeachingSessionController::class, 'destroy'])->name('classrooms.teaching.destroy');
    Route::post('classrooms/{classroom}/teaching/apply-progress', [\App\Http\Controllers\Admin\TeachingSessionController::class, 'applyProgress'])->name('classrooms.teaching.apply-progress');

    // Teaching Templates (Quản lý mẫu quy trình giảng dạy)
    Route::get('teaching-templates', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'index'])->name('teaching-templates.index');
    Route::get('teaching-templates/create', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'create'])->name('teaching-templates.create');
    Route::post('teaching-templates', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'store'])->name('teaching-templates.store');
    Route::get('teaching-templates/export-excel-template', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'exportExcelTemplate'])->name('teaching-templates.export-excel-template');
    Route::post('teaching-templates/import-excel', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'importExcel'])->name('teaching-templates.import-excel');
    Route::get('teaching-templates/{teachingTemplate}/edit', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'edit'])->name('teaching-templates.edit');
    Route::get('teaching-templates/{teachingTemplate}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'show'])->name('teaching-templates.show');
    Route::put('teaching-templates/{teachingTemplate}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'update'])->name('teaching-templates.update');
    Route::delete('teaching-templates/{teachingTemplate}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'destroy'])->name('teaching-templates.destroy');
    Route::post('teaching-templates/{teachingTemplate}/duplicate', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'duplicate'])->name('teaching-templates.duplicate');

    // Template Sessions
    Route::post('teaching-templates/{teachingTemplate}/sessions', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'storeSession'])->name('teaching-templates.sessions.store');
    Route::put('teaching-templates/{teachingTemplate}/sessions/{session}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'updateSession'])->name('teaching-templates.sessions.update');
    Route::delete('teaching-templates/{teachingTemplate}/sessions/{session}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'destroySession'])->name('teaching-templates.sessions.destroy');

    // Template Items
    Route::post('teaching-templates/{teachingTemplate}/items', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'storeItem'])->name('teaching-templates.items.store');
    Route::put('teaching-templates/{teachingTemplate}/items/{item}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'updateItem'])->name('teaching-templates.items.update');
    Route::delete('teaching-templates/{teachingTemplate}/items/{item}', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'destroyItem'])->name('teaching-templates.items.destroy');
    Route::post('teaching-templates/{teachingTemplate}/items/{item}/duplicate', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'duplicateItem'])->name('teaching-templates.items.duplicate');
    Route::get('teaching-templates/{teachingTemplate}/items/{item}/file', [\App\Http\Controllers\Admin\TeachingTemplateController::class, 'serveItemFile'])->name('teaching-templates.items.file');

    // Teaching Progress (Tiến độ giảng dạy)
    Route::resource('teaching-progresses', \App\Http\Controllers\Admin\TeachingProgressController::class)->except(['show']);
    Route::post('teaching-progresses/{teachingProgress}/import-excel', [\App\Http\Controllers\Admin\TeachingProgressController::class, 'importExcel'])->name('teaching-progresses.import-excel');
    Route::post('teaching-progresses/{teachingProgress}/sessions', [\App\Http\Controllers\Admin\TeachingProgressController::class, 'storeSession'])->name('teaching-progresses.sessions.store');
    Route::put('teaching-progresses/{teachingProgress}/sessions/{session}', [\App\Http\Controllers\Admin\TeachingProgressController::class, 'updateSession'])->name('teaching-progresses.sessions.update');
    Route::delete('teaching-progresses/{teachingProgress}/sessions/{session}', [\App\Http\Controllers\Admin\TeachingProgressController::class, 'destroySession'])->name('teaching-progresses.sessions.destroy');

    // KTX Management
    Route::post('dormitories/{dormitory}/bills', [\App\Http\Controllers\Admin\DormitoryController::class, 'storeBill'])->name('dormitories.store-bill');
    Route::delete('dormitories/bills/{bill}', [\App\Http\Controllers\Admin\DormitoryController::class, 'destroyBill'])->name('dormitories.destroy-bill');
    Route::resource('dormitories', \App\Http\Controllers\Admin\DormitoryController::class);
});

// Worldfone PBX Webhook (Public – no auth required)
Route::match(['get', 'post'], 'worldfone/webhook', [\App\Http\Controllers\Admin\WorldfoneController::class, 'webhook'])
    ->name('worldfone.webhook');

// Admin Media Serve (Public access for posts)
Route::get('media/file/{filename}', [\App\Http\Controllers\Admin\MediaController::class, 'serve'])
    ->name('admin.media.serve')
    ->where('filename', '.*');

// Sitemap XML Automator
Route::get('sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Post Frontend Routes - Catch-all (Must be last)
Route::get('{slug}', [\App\Http\Controllers\PostController::class, 'show'])
    ->name('posts.show')
    ->where('slug', '.*');

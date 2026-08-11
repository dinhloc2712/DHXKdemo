<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\CompanyHoliday;
use App\Models\LeaveRequest;
use App\Models\News;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class WorkShiftController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Cho phép vào trang nếu có ít nhất 1 quyền view (GPS hoặc Nơi chấm công)
        $canViewGps = $user->can('view_gps_attendance');
        $canViewLocation = $user->can('view_attendance_location');

        if (! $canViewGps && ! $canViewLocation) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        // --- Tab Nơi chấm công ---
        $locations = ($canViewLocation || $canViewGps)
            ? AttendanceLocation::orderBy('name')->get()
            : collect();

        // Pagination/search for Attendance Location tab
        $perPageLoc = $request->get('per_page_loc', 20);
        $locationsQuery = AttendanceLocation::orderBy('name');
        if ($canViewLocation && $request->filled('search_loc')) {
            $locationsQuery->where('name', 'like', '%'.$request->search_loc.'%');
        }
        $locationsPaginated = $canViewLocation ? $locationsQuery->paginate($perPageLoc)->withQueryString() : collect();

        // --- Tab Chấm công GPS ---
        $gpsUsers = collect();
        $selectedUserId = null;
        $selectedGpsUser = null;
        $gpsDate = Carbon::today()->format('Y-m-d');
        $gpsDateObj = Carbon::today();
        $gpsAttendances = collect();
        $approvedLeavesMap = [];
        $startOfMonth = Carbon::today()->startOfMonth();
        $endOfMonth = Carbon::today()->endOfMonth();

        $canUpdateGps = false;
        if ($canViewGps) {
            $canUpdateGps = $user->can('update_gps_attendance');

            // Nếu có quyền update thì mới được xem của người khác
            if ($canUpdateGps) {
                $gpsUsers = User::where('is_active', 1)->orderBy('name')->get();
                $selectedUserId = $request->get('gps_user_id', auth()->id() ?? ($gpsUsers->first()->id ?? null));
                $selectedGpsUser = $gpsUsers->find($selectedUserId);
            } else {
                // Chỉ thấy bản thân
                $gpsUsers = collect([$user]);
                $selectedUserId = $user->id;
                $selectedGpsUser = $user;
            }

            $gpsDate = $request->get('gps_date', Carbon::today()->format('Y-m-d'));
            $gpsDateObj = Carbon::parse($gpsDate);

            $startOfMonth = $gpsDateObj->copy()->startOfMonth();
            $endOfMonth = $gpsDateObj->copy()->endOfMonth();

            if ($selectedGpsUser) {
                $gpsAttendances = Attendance::where('user_id', $selectedGpsUser->id)
                    ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                    ->get()
                    ->groupBy('date');

                // Lấy các đơn đề xuất đã duyệt của user này trong tháng
                $approvedLeaves = LeaveRequest::where('user_id', $selectedGpsUser->id)
                    ->where('status', 'approved')
                    ->where(function ($query) use ($startOfMonth, $endOfMonth) {
                        $query->whereBetween('start_date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                            ->orWhereBetween('end_date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                            ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                                $q->where('start_date', '<=', $startOfMonth->format('Y-m-d'))
                                    ->where('end_date', '>=', $endOfMonth->format('Y-m-d'));
                            });
                    })
                    ->get();

                $typeLabels = [
                    'paid' => 'Nghỉ có lương',
                    'unpaid' => 'Nghỉ không lương',
                    'late' => 'Xin đi muộn/Về sớm',
                    'overtime' => 'Tăng ca',
                    'attendance_clarification' => 'Giải trình chấm công',
                    'business_trip' => 'Đi công tác'
                ];

                $tempDate = $startOfMonth->copy();
                while ($tempDate->lte($endOfMonth)) {
                    $dateStr = $tempDate->format('Y-m-d');
                    
                    $match = $approvedLeaves->first(function ($lr) use ($dateStr) {
                        $start = \Carbon\Carbon::parse($lr->start_date)->format('Y-m-d');
                        $end = \Carbon\Carbon::parse($lr->end_date ?? $lr->start_date)->format('Y-m-d');
                        return $dateStr >= $start && $dateStr <= $end;
                    });

                    if ($match) {
                        $approvedLeavesMap[$dateStr] = [
                            'type' => $match->type,
                            'label' => $typeLabels[$match->type] ?? $match->type,
                            'leave_request' => $match
                        ];
                    }
                    $tempDate->addDay();
                }
            }
        }

        // --- Tab Ngày Lễ & Giảng Dạy ---
        $canViewHolidays = $user->can('view_holiday');
        $canCreateHoliday = $user->can('create_holiday');
        $canDeleteHoliday = $user->can('delete_holiday');
        $canManageTeaching = $user->can('create_work_shift'); // Giữ nguyên cho việc chỉnh sửa role

        $holidays = collect();
        $holidayYear = Carbon::now()->year;
        $roles = collect();

        if ($canViewHolidays || $canCreateHoliday) {
            $holidayYear = $request->get('holiday_year', Carbon::now()->year);
            $holidays = \App\Models\CompanyHoliday::whereYear('date', $holidayYear)
                ->orderBy('date', 'asc')
                ->paginate(50, ['*'], 'holiday_page')->withQueryString();
        }

        if ($canManageTeaching) {
            $roles = \App\Models\Role::orderBy('name')->get();
        }

        // --- Tab Đề xuất nghỉ phép ---
        $canViewLeaveRequests = $user->can('view_leave_request');
        $canApproveLeave = $user->can('approve_leave_request');
        $canDeleteLeave = $user->can('delete_leave_request');

        $leaveRequests = collect();
        if ($user->isAdmin()) {
            // Admin sees all
            $query = LeaveRequest::with(['user.manager', 'nextApprover', 'proposal.steps.approvals.user'])->orderBy('created_at', 'desc');
            if ($request->filled('lr_id')) {
                $query->where('id', $request->lr_id);
            }
            $leaveRequests = $query->get();
        } else {
            // Non-admin sees their own, subordinates', or those assigned to them for approval
            $subordinateIds = $user->getAllSubordinateIds();
            $query = LeaveRequest::where(function($q) use ($user, $subordinateIds) {
                $q->where('user_id', $user->id)
                  ->when(!empty($subordinateIds), function($sq) use ($subordinateIds) {
                      $sq->orWhereIn('user_id', $subordinateIds);
                  })
                  ->orWhere('next_approver_id', $user->id)
                  ->orWhereHas('proposal.steps.approvals', function($aq) use ($user) {
                      $aq->where('user_id', $user->id);
                  });
            });

            if ($request->filled('lr_id')) {
                $query->where('id', $request->lr_id);
            }

            $leaveRequests = $query->with(['user.manager', 'nextApprover', 'proposal.steps.approvals.user'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $managedDeptIds = \App\Models\Department::where('manager_id', $user->id)->where('is_active', 1)->pluck('id')->toArray();
        $managedDeptIds = array_values(array_unique($managedDeptIds));
        
        $isDeptManager = $user->isAdmin() || !empty($managedDeptIds);
        
        if ($user->isAdmin()) {
            $deptStaff = User::where('is_active', 1)->orderBy('name')->get();
        } else {
            $deptStaff = User::where('is_active', 1)
                ->where(function($q) use ($managedDeptIds, $user) {
                    $q->whereIn('department_id', $managedDeptIds)
                      ->orWhere('id', $user->id);
                })
                ->orderBy('name')
                ->get();
        }

        $allUsers = User::where('is_active', 1)->orderBy('name')->get();
        $approvingUsers = User::where('is_active', 1)
            ->get()
            ->filter(function($u) {
                return $u->isAdmin() || $u->hasPermission('approve_leave_request');
            })
            ->sortBy('name')
            ->values();
        $departments = \App\Models\Department::where('is_active', 1)->orderBy('name')->get();

        $attendanceSettings = \App\Models\AttendanceSetting::allKeyed();

        $stdDays = \App\Models\StandardWorkingDay::where('month', $gpsDateObj->month)->where('year', $gpsDateObj->year)->value('standard_days') ?? 26;
        $allGpsAttendances = collect();
        $allApprovedLeavesMap = [];
        $allSummaryMap = [];
        $holidayDates = [];

        if ($canManageTeaching) {
            $allGpsAttendances = Attendance::with('workShift')->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                ->get()
                ->groupBy(['user_id', 'date']);

            $allApprovedLeaves = LeaveRequest::where('status', 'approved')
                ->where(function ($query) use ($startOfMonth, $endOfMonth) {
                    $query->whereBetween('start_date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                        ->orWhereBetween('end_date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                        ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                            $q->where('start_date', '<=', $startOfMonth->format('Y-m-d'))
                                ->where('end_date', '>=', $endOfMonth->format('Y-m-d'));
                        });
                })
                ->get();

            $typeLabels = [
                'paid' => 'P',
                'unpaid' => 'KP',
                'late' => 'M/S',
                'overtime' => 'TC',
                'attendance_clarification' => 'GT',
                'business_trip' => 'CT',
                'compensatory' => 'NB'
            ];

            foreach ($allApprovedLeaves as $lr) {
                $tempDate = Carbon::parse($lr->start_date);
                $endDate = Carbon::parse($lr->end_date ?? $lr->start_date);
                $loopStart = $tempDate->gt($startOfMonth) ? $tempDate : $startOfMonth->copy();
                $loopEnd = $endDate->lt($endOfMonth) ? $endDate : $endOfMonth->copy();

                $temp = $loopStart->copy();
                while ($temp->lte($loopEnd)) {
                    $dateStr = $temp->format('Y-m-d');
                    $allApprovedLeavesMap[$lr->user_id][$dateStr] = [
                        'type' => $lr->type,
                        'label' => $typeLabels[$lr->type] ?? $lr->type,
                        'total_days' => $lr->total_days,
                    ];
                    $temp->addDay();
                }
            }

            // Get holiday dates
            $holidaysList = CompanyHoliday::all();
            foreach ($holidaysList as $h) {
                $period = $h->date_end ? \Carbon\CarbonPeriod::create($h->date, $h->date_end) : [Carbon::parse($h->date)];
                foreach ($period as $p) {
                    if ($h->is_recurring) {
                        $holidayDates[] = Carbon::create($gpsDateObj->year, $p->month, $p->day)->format('Y-m-d');
                    } else {
                        $holidayDates[] = $p->format('Y-m-d');
                    }
                }
            }
            $holidayDates = array_unique($holidayDates);

            // Bulk query calculations to resolve N+1 queries and dramatically speed up page load
            $month = $gpsDateObj->month;
            $year = $gpsDateObj->year;

            // 1. Bulk load standard days and hours
            $stdDays = \App\Models\StandardWorkingDay::where('month', $month)->where('year', $year)->value('standard_days') ?? 26;
            $standardWorkingHours = $stdDays * 8;

            // 2. Bulk load attendances for all users
            $bulkAttendances = Attendance::with('workShift')
                ->whereIn('user_id', $allUsers->pluck('id'))
                ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                ->orderBy('check_in')
                ->get()
                ->groupBy('user_id');

            // 3. Bulk load overtime requests
            $bulkOvertime = \App\Models\LeaveRequest::whereIn('user_id', $allUsers->pluck('id'))
                ->where('type', 'overtime')
                ->where('status', 'approved')
                ->whereYear('start_date', $year)
                ->whereMonth('start_date', $month)
                ->get()
                ->groupBy('user_id');

            // 4. Bulk load compensatory requests
            $bulkCompensatory = \App\Models\LeaveRequest::whereIn('user_id', $allUsers->pluck('id'))
                ->where('type', 'compensatory')
                ->where('status', 'approved')
                ->whereYear('worked_date', $year)
                ->whereMonth('worked_date', $month)
                ->get()
                ->groupBy('user_id');

            // Pre-calculate summary for all users in bulk
            foreach ($allUsers as $u) {
                $userAtts = $bulkAttendances->get($u->id) ?? collect();
                $userOt = $bulkOvertime->get($u->id) ?? collect();
                $userComp = $bulkCompensatory->get($u->id) ?? collect();

                $allSummaryMap[$u->id] = \App\Http\Controllers\Admin\PayrollController::calculateAttendanceSummary(
                    $u->id,
                    $month,
                    $year,
                    $userAtts,
                    $userOt,
                    $userComp,
                    $holidayDates,
                    $standardWorkingHours
                );
            }
        }

        return view('admin.work_shift.index', compact(
            'locations', 'locationsPaginated',
            'gpsUsers', 'selectedUserId', 'selectedGpsUser', 'gpsDate', 'gpsDateObj', 'gpsAttendances', 'approvedLeavesMap',
            'startOfMonth', 'endOfMonth',
            'canViewGps', 'canViewLocation',
            'canUpdateGps',
            'canViewHolidays', 'canCreateHoliday', 'canDeleteHoliday', 'canManageTeaching',
            'holidays', 'holidayYear', 'roles',
            'leaveRequests', 'canApproveLeave', 'canDeleteLeave',
            'attendanceSettings', 'allUsers', 'departments', 'approvingUsers',
            'isDeptManager', 'deptStaff',
            'stdDays', 'allGpsAttendances', 'allApprovedLeavesMap', 'allSummaryMap', 'holidayDates'
        ));
    }

    public function saveAttendanceSettings(Request $request)
    {
        $this->authorize('create_work_shift');

        $validationRules = [
            'morning_start_time' => 'required|date_format:H:i',
            'morning_late_tolerance' => 'required|integer|min:0|max:120',
            'morning_end_time' => 'required|date_format:H:i',
            'afternoon_start_time' => 'required|date_format:H:i',
            'afternoon_late_tolerance' => 'required|integer|min:0|max:120',
            'afternoon_end_time' => 'required|date_format:H:i',
            'late_notify_user_id' => 'nullable|exists:users,id',
            'allowed_direct_image_attendance_departments' => 'nullable|array',
            'allowed_direct_image_attendance_departments.*' => 'exists:departments,id',
        ];

        $types = [
            'paid_under_equal_1', 'paid_over_1', 
            'unpaid_under_equal_1', 'unpaid_over_1', 
            'late', 'overtime', 'attendance_clarification', 
            'business_trip', 'dept_overtime'
        ];
        foreach ($types as $type) {
            if ($type === 'dept_overtime') {
                $validationRules["{$type}_step_1_approvers"] = 'nullable|array';
                $validationRules["{$type}_step_1_approvers.*"] = 'exists:users,id';
            }
            $validationRules["{$type}_step_2_approvers"] = 'nullable|array';
            $validationRules["{$type}_step_2_approvers.*"] = 'exists:users,id';
            $validationRules["{$type}_step_3_approvers"] = 'nullable|array';
            $validationRules["{$type}_step_3_approvers.*"] = 'exists:users,id';
        }

        $request->validate($validationRules);

        $keys = [
            'morning_start_time', 'morning_late_tolerance', 'morning_end_time',
            'afternoon_start_time', 'afternoon_late_tolerance', 'afternoon_end_time',
            'late_notify_user_id',
            'allowed_direct_image_attendance_departments',
        ];
        foreach ($types as $type) {
            if ($type === 'dept_overtime') {
                $keys[] = "{$type}_step_1_approvers";
            }
            $keys[] = "{$type}_step_2_approvers";
            $keys[] = "{$type}_step_3_approvers";
        }

        foreach ($keys as $key) {
            $val = $request->input($key);
            if (is_array($val)) {
                $val = json_encode($val);
            }
            if ((strpos($key, '_approvers') !== false || $key === 'allowed_direct_image_attendance_departments') && ($val === null || $val === '')) {
                $val = '[]';
            }
            \App\Models\AttendanceSetting::set($key, (string)($val ?? ''));
        }

        return redirect()->back()->with('success', 'Đã lưu cấu hình chấm công & người duyệt thành công!');
    }

    public function storeLeaveRequest(Request $request)
    {
        // Ngăn chặn trùng lặp đề xuất trong thời gian ngắn (click đúp, browser retry tự động trong vòng 60s)
        $duplicate = \App\Models\LeaveRequest::where('user_id', auth()->id())
            ->where('type', $request->type)
            ->where('start_date', $request->start_date)
            ->where('end_date', $request->end_date)
            ->where('created_at', '>=', now()->subMinute())
            ->first();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Đề xuất này đã được gửi trước đó. Vui lòng đợi trong giây lát hoặc kiểm tra danh sách đề xuất!');
        }

        if ($request->type === 'overtime') {
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);
            if (!$startDate->isSameDay($endDate)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Ngày bắt đầu và ngày kết thúc tăng ca phải cùng ngày!');
            }
            if ($endDate->lt($startDate)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Thời gian kết thúc tăng ca phải lớn hơn hoặc bằng thời gian bắt đầu!');
            }
            $diffInMinutes = $startDate->diffInMinutes($endDate);
            $calculatedDays = round(($diffInMinutes / 60 / 8), 2);
            $request->merge(['total_days' => $calculatedDays]);
        }

        $request->validate([
            'type' => 'required|in:paid,unpaid,late,overtime,attendance_clarification,business_trip,compensatory',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_days' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
            'image_file' => 'nullable|image|max:2048', // 2MB max
            'worked_date' => 'required_if:type,compensatory|nullable|date',
            'worked_from' => 'required_if:type,compensatory|nullable|string',
            'worked_to' => 'required_if:type,compensatory|nullable|string',
            'work_content' => 'required_if:type,compensatory|nullable|string',
        ]);

        // Tính lại total_days server-side dựa trên giờ làm việc (8h = 1 ngày)
        if ($request->type !== 'late' && $request->type !== 'overtime') {
            $calculatedDays = $this->calculateTotalLeaveDays($request->start_date, $request->end_date);
            if ($calculatedDays <= 0) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Thời gian nghỉ nằm ngoài giờ làm việc. Vui lòng chọn lại thời gian.');
            }
            $request->merge(['total_days' => $calculatedDays]);
        }

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext = $file->getClientOriginalExtension();
            $filename = 'leave_' . time() . '_' . \Illuminate\Support\Str::slug($originalName) . '.' . $ext;
            $file->storeAs('/', $filename, 'private');
            $imagePath = $filename;
        }

        $requester = auth()->user();

        // --- Tạo Proposal liên kết ---
        $typeLabels = ['paid' => 'Nghỉ có lương', 'unpaid' => 'Nghỉ không lương', 'late' => 'Xin đi muộn/Về sớm', 'overtime' => 'Tăng ca', 'attendance_clarification' => 'Giải trình chấm công', 'business_trip' => 'Đi công tác', 'compensatory' => 'Nghỉ bù'];
        $proposalTitle = ($typeLabels[$request->type] ?? 'Nghỉ phép') . ' - ' . $requester->name;
        if ($request->type === 'overtime') {
            $proposalContent = "Loại: " . $typeLabels['overtime'] . "\n"
                . "Từ: " . $request->start_date . " - Đến: " . $request->end_date . "\n"
                . "Số ngày: " . $request->total_days . " ngày\n"
                . "Lý do: " . ($request->reason ?? 'Không có');
        } elseif ($request->type === 'compensatory') {
            $proposalContent = "Loại: " . $typeLabels['compensatory'] . "\n"
                . "Ngày đã làm việc: " . $request->worked_date . " (" . $request->worked_from . " - " . $request->worked_to . ")\n"
                . "Nội dung công việc: " . $request->work_content . "\n"
                . "Thời gian nghỉ bù: Từ " . $request->start_date . " - Đến " . $request->end_date . "\n"
                . "Số ngày nghỉ bù: " . $request->total_days . "\n"
                . "Lý do: " . ($request->reason ?? 'Không có');
        } else {
            $proposalContent = "Loại: " . ($typeLabels[$request->type] ?? $request->type) . "\n"
                . "Từ: " . $request->start_date . " - Đến: " . $request->end_date . "\n"
                . "Số ngày: " . $request->total_days . "\n"
                . "Lý do: " . ($request->reason ?? 'Không có');
        }

        $proposal = \App\Models\Proposal::create([
            'title'    => $proposalTitle,
            'category' => $request->type === 'overtime' ? 'Tăng ca' : ($request->type === 'attendance_clarification' ? 'Giải trình chấm công' : ($request->type === 'business_trip' ? 'Đi công tác' : 'Nghỉ phép')),
            'content'  => $proposalContent,
            'user_id'  => $requester->id,
            'priority' => \App\Enums\ProposalPriority::Normal->value,
            'status'   => 'pending',
        ]);

        // Thiết lập tuyến duyệt tự động
        $currentStepLevel = 1;
        $managerId = $requester->user_id; // Cấp trên trực tiếp
        $attachmentFiles = $imagePath ? [$imagePath] : null;

        // Bước 1: Cấp trên trực tiếp duyệt (Cấp trên)
        if ($managerId && \App\Models\User::where('id', $managerId)->exists()) {
            $step1 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Cấp trên trực tiếp duyệt',
                'approval_type' => 'or',
                'status'        => 'pending',
                'attachment_files' => $attachmentFiles,
            ]);
            $step1->approvals()->create([
                'user_id' => $managerId,
                'status'  => 'pending',
            ]);
            $currentStepLevel++;
        }

        $resolvedType = $request->type;
        if ($resolvedType === 'paid') {
            $resolvedType = ($request->total_days <= 1) ? 'paid_under_equal_1' : 'paid_over_1';
        } elseif ($resolvedType === 'unpaid') {
            $resolvedType = ($request->total_days <= 1) ? 'unpaid_under_equal_1' : 'unpaid_over_1';
        }

        // Bước 2: Người duyệt Bước 2 cấu hình
        $step2Approvers = $this->getConfiguredApproverIds($resolvedType, 2);
        if (!empty($step2Approvers)) {
            $step2 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Người duyệt bước 2',
                'approval_type' => 'or',
                'status'        => 'pending',
                'attachment_files' => $attachmentFiles,
            ]);
            foreach ($step2Approvers as $uid) {
                $step2->approvals()->create([
                    'user_id' => $uid,
                    'status'  => 'pending',
                ]);
            }
            $currentStepLevel++;
        }

        // Bước 3: Người duyệt Bước 3 cấu hình
        $step3Approvers = $this->getConfiguredApproverIds($resolvedType, 3);
        if (!empty($step3Approvers)) {
            $step3 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Người duyệt bước 3',
                'approval_type' => 'or',
                'status'        => 'pending',
                'attachment_files' => $attachmentFiles,
            ]);
            foreach ($step3Approvers as $uid) {
                $step3->approvals()->create([
                    'user_id' => $uid,
                    'status'  => 'pending',
                ]);
            }
            $currentStepLevel++;
        }
        // Fallback: Nếu không cấu hình được bước duyệt nào (ví dụ không có cấp trên và không cấu hình bước 2/3), chuyển cho Admin
        if ($currentStepLevel === 1) {
            $admins = \App\Models\User::where('is_active', 1)->get()->filter(fn($u) => $u->isAdmin());
            if ($admins->isNotEmpty()) {
                $step1 = $proposal->steps()->create([
                    'step_level'    => 1,
                    'name'          => 'Ban Giám Đốc duyệt',
                    'approval_type' => 'or',
                    'status'        => 'pending',
                    'attachment_files' => $attachmentFiles,
                ]);
                foreach ($admins as $admin) {
                    $step1->approvals()->create([
                        'user_id' => $admin->id,
                        'status'  => 'pending',
                    ]);
                }
            }
        }

        // Gửi thông báo cho (những) người duyệt của Bước 1
        $firstStep = $proposal->steps()->where('step_level', 1)->first();
        if ($firstStep && $firstStep->approvals->isNotEmpty()) {
            $approverIds = $firstStep->approvals->pluck('user_id')->map(fn($id) => (string)$id)->toArray();
            $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
            $typeLabel = $typeLabels[$request->type] ?? 'Nghỉ phép';
            $unit = ($request->type === 'late') ? 'phút' : 'ngày';
            
            \App\Models\News::create([
                'title' => 'Bạn có một đề xuất ' . mb_strtolower($typeLabel) . ' mới cần duyệt từ ' . $requester->name,
                'content' => 'Nhân viên **' . $requester->name . '** vừa gửi đề xuất ' . mb_strtolower($typeLabel) . ' (' . $request->total_days . ' ' . $unit . ').' . $link,
                'recipient_type' => 'user',
                'recipient_ids' => $approverIds,
                'created_by' => $requester->id,
            ]);
        }

        // Tạo LeaveRequest với proposal_id
        $lr = LeaveRequest::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $request->total_days,
            'reason' => $request->reason,
            'image' => $imagePath,
            'status' => 'pending',
            'proposal_id' => $proposal->id,
            'worked_date' => $request->worked_date,
            'worked_from' => $request->worked_from,
            'worked_to' => $request->worked_to,
            'work_content' => $request->work_content,
        ]);

        // Thông báo cho cấp trên trực tiếp (Bỏ thông báo cũ qua tab nghỉ phép để tránh trùng lặp thông báo với luồng phê duyệt mới)
        /*
        if ($requester->user_id) {
            $typeLabel = $typeLabels[$request->type] ?? 'Nghỉ phép';
            $unit = ($request->type === 'late') ? 'phút' : 'ngày';
            $this->sendLeaveNotification(
                [$requester->user_id],
                "Đề xuất " . mb_strtolower($typeLabel) . " mới từ " . $requester->name,
                "Nhân viên **{$requester->name}** vừa gửi một đề xuất " . mb_strtolower($typeLabel) . " mới ({$request->total_days} {$unit}).",
                $lr
            );
        }
        */

        return redirect()->back()->with('success', 'Đã gửi đề xuất thành công! Tuyến duyệt tự động đã được khởi tạo.');
    }

    /**
     * Lấy danh sách người duyệt đã cấu hình theo loại đơn và bước.
     */
    private function getConfiguredApproverIds(string $type, int $step): array
    {
        $key = "{$type}_step_{$step}_approvers";
        $value = \App\Models\AttendanceSetting::get($key);
        if (!$value) {
            // Fallback to legacy key
            if ($type === 'paid_under_equal_1' || $type === 'paid_over_1') {
                $value = \App\Models\AttendanceSetting::get("paid_step_{$step}_approvers");
            } elseif ($type === 'unpaid_under_equal_1' || $type === 'unpaid_over_1') {
                $value = \App\Models\AttendanceSetting::get("unpaid_step_{$step}_approvers");
            }
            
            if (!$value) {
                return [];
            }
        }
        $decoded = json_decode($value, true);
        $ids = is_array($decoded) ? array_map('intval', $decoded) : [];
        if (empty($ids)) {
            return [];
        }
        return \App\Models\User::whereIn('id', $ids)->pluck('id')->toArray();
    }

    /**
     * Tính tổng số ngày nghỉ dựa trên giờ làm việc hệ thống.
     * Lặp qua từng ngày, tính phút giao nhau với buổi sáng + buổi chiều, chia 8h = 1 ngày.
     */
    private function calculateTotalLeaveDays(string $startDate, string $endDate): float
    {
        $morningStart   = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
        $morningEnd     = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
        $afternoonStart = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
        $afternoonEnd   = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');

        $start = Carbon::parse($startDate);
        $end   = Carbon::parse($endDate);

        $totalMinutes = 0;
        $day = $start->copy()->startOfDay();
        $lastDay = $end->copy()->startOfDay();

        while ($day->lte($lastDay)) {
            $sessions = [
                [$day->copy()->setTimeFromTimeString($morningStart), $day->copy()->setTimeFromTimeString($morningEnd)],
                [$day->copy()->setTimeFromTimeString($afternoonStart), $day->copy()->setTimeFromTimeString($afternoonEnd)],
            ];

            foreach ($sessions as [$sessStart, $sessEnd]) {
                $os = max($start->getTimestamp(), $sessStart->getTimestamp());
                $oe = min($end->getTimestamp(), $sessEnd->getTimestamp());
                if ($os < $oe) {
                    $totalMinutes += ($oe - $os) / 60;
                }
            }

            $day->addDay();
        }

        return round($totalMinutes / 60 / 8, 2);
    }

    public function destroyLeaveRequest($id)
    {
        $lr = LeaveRequest::findOrFail($id);
        $isManager = auth()->user()->can('delete_leave_request');

        if (! $isManager) {
            if ($lr->user_id != auth()->id() || $lr->status != 'pending') {
                abort(403);
            }
        }

        // Xoá Proposal liên kết (nếu có) và dọn dẹp file đính kèm
        if ($lr->proposal_id) {
            $proposal = \App\Models\Proposal::find($lr->proposal_id);
            if ($proposal) {
                foreach ($proposal->steps as $step) {
                    foreach ($step->attachment_files ?? [] as $filename) {
                        if (\Illuminate\Support\Facades\Storage::disk('private')->exists($filename)) {
                            \Illuminate\Support\Facades\Storage::disk('private')->delete($filename);
                        }
                    }
                }
                $proposal->delete();
            }
        }

        $lr->delete();

        // Nếu xoá một đề xuất Đã duyệt, cần tính lại Phép/tháng
        if ($lr->status == 'approved' && $lr->type == 'paid') {
            $this->syncPaidLeaveToConfig($lr);
        } elseif ($lr->status == 'approved' && $lr->type == 'compensatory') {
            $this->syncCompensatoryLeave($lr);
        } elseif ($lr->status == 'approved' && $lr->type == 'overtime') {
            $this->syncOvertimeToPayroll($lr);
        } elseif ($lr->status == 'approved' && $lr->type == 'attendance_clarification') {
            $this->deleteAttendanceClarification($lr);
        } elseif ($lr->status == 'approved' && $lr->type == 'business_trip') {
            $this->deleteBusinessTrip($lr);
        }

        return redirect()->back()->with('success', 'Đã xoá đề xuất.');
    }

    public function updateLeaveRequestStatus(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required|in:approved,rejected',
            'comment'          => 'nullable|string|max:1000',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $lr = LeaveRequest::findOrFail($id);
        $user = auth()->user();

        // 1. Kiểm tra quyền duyệt thực tế (ngoại trừ Admin)
        if (!$user->isAdmin()) {
            if ($lr->proposal_id) {
                // Nếu đơn liên kết với Proposal: user phải là người duyệt đang pending ở active step
                $proposal = \App\Models\Proposal::with('steps.approvals')->find($lr->proposal_id);
                $activeStep = $proposal ? collect($proposal->steps)->where('status', 'pending')->sortBy('step_level')->first() : null;
                $hasApproval = $activeStep ? $activeStep->approvals()->where('user_id', $user->id)->where('status', 'pending')->exists() : false;
                if (!$hasApproval) {
                    return redirect()->back()->with('error', 'Bạn không được chỉ định duyệt đề xuất này ở bước hiện tại.');
                }
            } else {
                // Đơn thường không qua Proposal: cấp trên trực tiếp duyệt
                if ($user->id != $lr->user->user_id) {
                    return redirect()->back()->with('error', 'Chỉ cấp trên trực tiếp mới được duyệt đơn này.');
                }
            }
        }

        // 2. Trường hợp Đơn có Proposal liên kết -> Duyệt từng bước tự động
        if ($lr->proposal_id) {
            $proposal = \App\Models\Proposal::with('steps.approvals')->find($lr->proposal_id);
            if ($proposal) {
                $activeStep = collect($proposal->steps)->where('status', 'pending')->sortBy('step_level')->first();
                if ($activeStep) {
                    $approval = null;
                    if ($user->isAdmin()) {
                        $approval = $activeStep->approvals()->where('status', 'pending')->first();
                    } else {
                        $approval = $activeStep->approvals()->where('user_id', $user->id)->where('status', 'pending')->first();
                    }

                    if ($approval) {
                        if ($request->status == 'rejected') {
                            // Xử lý từ chối bước hiện tại -> Từ chối cả đơn và Proposal
                            $approval->update([
                                'status'   => 'rejected',
                                'comment'  => $request->rejection_reason ?: 'Từ chối từ giao diện Nghỉ phép',
                                'acted_at' => now(),
                            ]);

                            $activeStep->approvals()->where('id', '!=', $approval->id)->where('status', 'pending')->update(['status' => 'skipped']);
                            $activeStep->update(['status' => 'rejected']);

                            $subsequentSteps = $proposal->steps()->where('step_level', '>', $activeStep->step_level)->get();
                            foreach ($subsequentSteps as $subStep) {
                                $subStep->approvals()->delete();
                                $subStep->delete();
                            }

                            $proposal->update([
                                'status' => 'rejected',
                                'rejection_reason' => $request->rejection_reason ?: 'Từ chối từ giao diện Nghỉ phép'
                            ]);

                            $lr->status = 'rejected';
                            $lr->manager_id = $user->id;
                            $lr->save();

                            // Xoá các thông báo cần duyệt cũ
                            \App\Models\News::where('content', 'like', '%proposal_id=' . $proposal->id . '%')
                                ->where(function($q) {
                                    $q->where('title', 'like', '%cần duyệt%')->orWhere('title', 'like', '%phê duyệt%');
                                })->delete();

                            $typeLabels = [
                                'paid' => 'Nghỉ có lương', 
                                'unpaid' => 'Nghỉ không lương', 
                                'late' => 'Xin đi muộn/Về sớm', 
                                'overtime' => 'Tăng ca', 
                                'attendance_clarification' => 'Giải trình chấm công', 
                                'business_trip' => 'Đi công tác',
                                'compensatory' => 'Nghỉ bù'
                            ];
                            $typeLabel = $typeLabels[$lr->type] ?? 'Nghỉ phép';
                            $unit = ($lr->type === 'late') ? 'phút' : 'ngày';

                            $rejectMsg = "Đề xuất " . mb_strtolower($typeLabel) . " của bạn ({$lr->total_days} {$unit}) đã bị từ chối bởi **" . $user->name . "**.";
                            if ($request->rejection_reason) {
                                $rejectMsg .= "<br>Lý do: " . $request->rejection_reason;
                            }
                            $this->sendLeaveNotification(
                                [$lr->user_id],
                                "Đề xuất " . mb_strtolower($typeLabel) . " bị từ chối",
                                $rejectMsg,
                                $lr
                            );

                            return redirect()->back()->with('success', 'Đã từ chối đề xuất thành công.');

                        } else {
                            // Xử lý duyệt bước hiện tại
                            $approval->update([
                                'status'   => 'approved',
                                'comment'  => $request->comment ?: 'Duyệt từ giao diện Nghỉ phép',
                                'acted_at' => now(),
                            ]);

                            $stepCompleted = false;
                            if ($activeStep->approval_type === 'or') {
                                $stepCompleted = true;
                            } else {
                                $pendingCount = $activeStep->approvals()->where('status', 'pending')->count();
                                if ($pendingCount === 0) {
                                    $stepCompleted = true;
                                }
                            }

                            if ($stepCompleted) {
                                if ($activeStep->approval_type === 'or') {
                                    $activeStep->approvals()->where('status', 'pending')->update(['status' => 'skipped']);
                                }
                                $activeStep->update(['status' => 'approved']);

                                // Xóa các thông báo cần duyệt cũ của bước hiện tại
                                \App\Models\News::where('content', 'like', '%proposal_id=' . $proposal->id . '%')
                                    ->where(function($q) {
                                        $q->where('title', 'like', '%cần duyệt%')->orWhere('title', 'like', '%phê duyệt%');
                                    })->delete();

                                $nextStep = $proposal->steps()->where('step_level', '>', $activeStep->step_level)->orderBy('step_level')->first();
                                if (!$nextStep) {
                                    // Không còn bước duyệt tiếp theo -> Đề xuất được duyệt hoàn tất!
                                    $proposal->update(['status' => 'approved']);

                                    $lr->status = 'approved';
                                    $lr->manager_id = $user->id;
                                    $lr->approver_name = $user->name;
                                    $lr->save();

                                    $typeLabels = [
                                        'paid' => 'Nghỉ có lương', 
                                        'unpaid' => 'Nghỉ không lương', 
                                        'late' => 'Xin đi muộn/Về sớm', 
                                        'overtime' => 'Tăng ca', 
                                        'attendance_clarification' => 'Giải trình chấm công', 
                                        'business_trip' => 'Đi công tác',
                                        'compensatory' => 'Nghỉ bù'
                                    ];
                                    $typeLabel = $typeLabels[$lr->type] ?? 'Nghỉ phép';
                                    $unit = ($lr->type === 'late') ? 'phút' : 'ngày';

                                    $approveMsg = "Đề xuất " . mb_strtolower($typeLabel) . " của bạn ({$lr->total_days} {$unit}) đã được phê duyệt thành công.";
                                    if ($request->comment) {
                                        $approveMsg .= "<br>Nhận xét: " . $request->comment;
                                    }
                                    $this->sendLeaveNotification(
                                        [$lr->user_id],
                                        "Đề xuất " . mb_strtolower($typeLabel) . " đã được duyệt",
                                        $approveMsg,
                                        $lr
                                    );

                                    if ($lr->type == 'paid') {
                                        $this->syncPaidLeaveToConfig($lr);
                                    } elseif ($lr->type == 'compensatory') {
                                        $this->syncCompensatoryLeave($lr);
                                    } elseif ($lr->type == 'overtime') {
                                        $this->syncOvertimeToPayroll($lr);
                                    } elseif ($lr->type == 'attendance_clarification') {
                                        $this->syncAttendanceClarification($lr);
                                    } elseif ($lr->type == 'business_trip') {
                                        $this->syncBusinessTrip($lr);
                                    }

                                    return redirect()->back()->with('success', 'Đã duyệt toàn bộ đề xuất thành công!');
                                } else {
                                    // Chuyển sang bước tiếp theo
                                    $nextApproverIds = $nextStep->approvals->pluck('user_id')->map(fn($id) => (string)$id)->toArray();
                                    $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
                                    
                                    $typeLabels = [
                                        'paid' => 'Nghỉ có lương', 
                                        'unpaid' => 'Nghỉ không lương', 
                                        'late' => 'Xin đi muộn/Về sớm', 
                                        'overtime' => 'Tăng ca', 
                                        'attendance_clarification' => 'Giải trình chấm công', 
                                        'business_trip' => 'Đi công tác',
                                        'compensatory' => 'Nghỉ bù'
                                    ];
                                    $typeLabel = $typeLabels[$lr->type] ?? 'Nghỉ phép';
                                    \App\Models\News::create([
                                        'title' => 'Bạn có một đề xuất ' . mb_strtolower($typeLabel) . ' mới cần duyệt từ ' . $lr->user->name,
                                        'content' => 'Bạn được chỉ định duyệt đề xuất ' . mb_strtolower($typeLabel) . ' của ' . $lr->user->name . '.' . $link,
                                        'recipient_type' => 'user',
                                        'recipient_ids' => $nextApproverIds,
                                        'created_by' => $user->id
                                    ]);

                                    return redirect()->back()->with('success', 'Đã duyệt bước hiện tại. Đang chuyển sang bước tiếp theo trong luồng.');
                                }
                            }
                            return redirect()->back()->with('success', 'Đã ghi nhận ý kiến phê duyệt của bạn.');
                        }
                    }
                }
            }
            return redirect()->back()->with('error', 'Đề xuất liên kết không còn ở trạng thái chờ duyệt.');
        }

        // 3. Trường hợp Đơn thường không qua Proposal (Đơn 1 bước)
        if ($request->status == 'rejected') {
            $lr->status = 'rejected';
            $lr->manager_id = $user->id;
            $lr->save();

            $typeLabels = [
                'paid' => 'Nghỉ có lương', 
                'unpaid' => 'Nghỉ không lương', 
                'late' => 'Xin đi muộn/Về sớm', 
                'overtime' => 'Tăng ca', 
                'attendance_clarification' => 'Giải trình chấm công', 
                'business_trip' => 'Đi công tác'
            ];
            $typeLabel = $typeLabels[$lr->type] ?? 'Nghỉ phép';
            $unit = ($lr->type === 'late') ? 'phút' : 'ngày';

            $rejectMsg = "Đề xuất " . mb_strtolower($typeLabel) . " của bạn ({$lr->total_days} {$unit}) đã bị từ chối bởi **" . $user->name . "**.";
            if ($request->rejection_reason) {
                $rejectMsg .= "<br>Lý do: " . $request->rejection_reason;
            }
            $this->sendLeaveNotification(
                [$lr->user_id],
                "Đề xuất " . mb_strtolower($typeLabel) . " bị từ chối",
                $rejectMsg,
                $lr
            );

            return redirect()->back()->with('success', 'Đã từ chối đề xuất.');
        }

        $lr->status = 'approved';
        $lr->manager_id = $user->id;
        $lr->approver_name = $user->name;
        $lr->save();

        $typeLabels = [
            'paid' => 'Nghỉ có lương', 
            'unpaid' => 'Nghỉ không lương', 
            'late' => 'Xin đi muộn/Về sớm', 
            'overtime' => 'Tăng ca', 
            'attendance_clarification' => 'Giải trình chấm công', 
            'business_trip' => 'Đi công tác'
        ];
        $typeLabel = $typeLabels[$lr->type] ?? 'Nghỉ phép';
        $unit = ($lr->type === 'late') ? 'phút' : 'ngày';

        $approveMsg = "Đề xuất " . mb_strtolower($typeLabel) . " của bạn ({$lr->total_days} {$unit}) đã được phê duyệt thành công.";
        if ($request->comment) {
            $approveMsg .= "<br>Nhận xét: " . $request->comment;
        }
        $this->sendLeaveNotification(
            [$lr->user_id],
            "Đề xuất " . mb_strtolower($typeLabel) . " đã được duyệt",
            $approveMsg,
            $lr
        );

        if ($lr->type == 'paid') {
            $this->syncPaidLeaveToConfig($lr);
        } elseif ($lr->type == 'overtime') {
            $this->syncOvertimeToPayroll($lr);
        } elseif ($lr->type == 'attendance_clarification') {
            $this->syncAttendanceClarification($lr);
        } elseif ($lr->type == 'business_trip') {
            $this->syncBusinessTrip($lr);
        }

        return redirect()->back()->with('success', 'Đã duyệt đề xuất thành công!');
    }

    private function sendLeaveNotification(array $userIds, string $title, string $content, $lr)
    {
        $ids = array_map(fn($id) => (string) $id, $userIds);
        $url = route('admin.work-shifts.index', ['lr_id' => $lr->id]);

        News::create([
            'title' => $title,
            'content' => $content,
            'recipient_type' => 'user',
            'recipient_ids' => $ids,
            'attachment' => [$url],
            'created_by' => auth()->id() ?? 1,
        ]);
    }

    /**
     * Đồng bộ trạng thái cuối cùng (approved/rejected) từ LeaveRequest sang Proposal liên kết.
     */
    private function syncLeaveStatusToProposal($lr, string $status)
    {
        if (!$lr->proposal_id) return;

        $proposal = \App\Models\Proposal::with('steps.approvals')->find($lr->proposal_id);
        if (!$proposal) return;

        if ($status === 'rejected') {
            // Đánh dấu tất cả step pending → rejected, approval pending → skipped
            foreach ($proposal->steps as $step) {
                if ($step->status === 'pending') {
                    $step->approvals()->where('status', 'pending')->update(['status' => 'skipped', 'acted_at' => now()]);
                    $step->update(['status' => 'rejected']);
                }
            }
            $proposal->update(['status' => 'rejected', 'rejection_reason' => 'Từ chối từ giao diện Nghỉ phép']);
        } elseif ($status === 'approved') {
            // Đánh dấu tất cả step pending → approved, approval pending → approved
            foreach ($proposal->steps as $step) {
                if ($step->status === 'pending') {
                    $step->approvals()->where('status', 'pending')->update([
                        'status' => 'approved',
                        'comment' => 'Tự động duyệt từ giao diện Nghỉ phép',
                        'acted_at' => now(),
                    ]);
                    $step->update(['status' => 'approved']);
                }
            }
            $proposal->update(['status' => 'approved']);
        }

        // Xoá các thông báo "cần duyệt" cũ liên quan đến đề xuất/nghỉ phép này để tránh hiện chuông báo
        \App\Models\News::where('content', 'like', '%proposal_id=' . $proposal->id . '%')
            ->where(function($q) {
                $q->where('title', 'like', '%cần duyệt%')
                  ->orWhere('title', 'like', '%phê duyệt%');
            })
            ->delete();

        \App\Models\News::where('content', 'like', '%lr_id=' . $lr->id . '%')
            ->where(function($q) {
                $q->where('title', 'like', '%cần duyệt%')
                  ->orWhere('title', 'like', '%phê duyệt%');
            })
            ->delete();
    }

    /**
     * Khi bước 1 được duyệt từ Tab Nghỉ phép (chọn next_approver_id tùy chỉnh),
     * đồng bộ Step 1 = approved và tạo/cập nhật Step 2 trong Proposal.
     */
    private function syncLeaveStep1ToProposal($lr, int $nextApproverId)
    {
        if (!$lr->proposal_id) return;

        $proposal = \App\Models\Proposal::with('steps.approvals')->find($lr->proposal_id);
        if (!$proposal) return;

        // Duyệt step 1
        $step1 = $proposal->steps->where('step_level', 1)->first();
        if ($step1 && $step1->status === 'pending') {
            $step1->approvals()->where('status', 'pending')->update([
                'status' => 'approved',
                'comment' => 'Duyệt bước 1 từ giao diện Nghỉ phép',
                'acted_at' => now(),
            ]);
            $step1->update(['status' => 'approved']);
        }

        // Tạo hoặc cập nhật step 2 với người duyệt được chọn
        $step2 = $proposal->steps->where('step_level', 2)->first();
        if ($step2) {
            // Cập nhật người duyệt nếu step 2 đã tồn tại
            $step2->approvals()->delete();
            $step2->approvals()->create([
                'user_id' => $nextApproverId,
                'status' => 'pending',
            ]);
            $step2->update(['status' => 'pending']);
        } else {
            // Tạo step 2 mới
            $step2 = $proposal->steps()->create([
                'step_level'    => 2,
                'name'          => 'Cấp trên cao hơn duyệt',
                'approval_type' => 'or',
                'status'        => 'pending',
            ]);
            $step2->approvals()->create([
                'user_id' => $nextApproverId,
                'status'  => 'pending',
            ]);
        }
    }

    private function syncPaidLeaveToConfig($lr)
    {
        $date = Carbon::parse($lr->start_date);
        $userId = $lr->user_id;

        // Tính tổng số ngày nghỉ có lương + nghỉ bù đã ĐƯỢC DUYỆT trong tháng này
        $totalApprovedPaidDays = LeaveRequest::where('user_id', $userId)
            ->whereIn('type', ['paid', 'compensatory'])
            ->where('status', 'approved')
            ->whereYear('start_date', $date->year)
            ->whereMonth('start_date', $date->month)
            ->sum('total_days');

        $salaryConfig = \App\Models\UserSalaryConfig::firstOrCreate(['user_id' => $userId]);
        $salaryConfig->paid_leave_days = $totalApprovedPaidDays;
        $salaryConfig->save();

        // Kích hoạt tính lại bảng lương nháp (nếu có nháp)
        $dummyAttendance = new \stdClass;
        $dummyAttendance->user_id = $userId;
        $dummyAttendance->date = $lr->start_date;
        $dummyAttendance->check_in = true; // dummy
        $dummyAttendance->check_out = true; // dummy

        // Gọi lại hàm cập nhật payroll trong controller này (nếu có sẵn)
        $this->updatePayrollDays($dummyAttendance);
    }

    /**
     * Public wrapper cho syncPaidLeaveToConfig, được gọi từ ProposalController
     * khi duyệt/xóa đề xuất liên kết với đơn nghỉ phép.
     */
    public function syncPaidLeaveToConfigFromProposal($lr)
    {
        $this->syncPaidLeaveToConfig($lr);
    }

    public function syncCompensatoryLeaveFromProposal($lr)
    {
        $this->syncCompensatoryLeave($lr);
    }

    private function syncCompensatoryLeave($lr)
    {
        // Nếu là thao tác xóa (Model không tồn tại trong CSDL hoặc đang bị xóa), ta chỉ cập nhật lại ngày công trong bảng lương
        $exists = LeaveRequest::where('id', $lr->id)->exists();

        if ($exists && $lr->status === 'approved' && $lr->worked_date) {
            $workedDate = Carbon::parse($lr->worked_date)->format('Y-m-d');
            
            // Tìm bản ghi chấm công thực tế của ngày đã làm việc
            $attendance = Attendance::where('user_id', $lr->user_id)
                ->whereDate('date', $workedDate)
                ->first();

            if ($attendance && $attendance->check_in && $attendance->check_out && $lr->worked_from && $lr->worked_to) {
                $checkIn = Carbon::parse($attendance->check_in);
                $checkOut = Carbon::parse($attendance->check_out);

                // Thời gian đã làm trong đơn (được định dạng HH:MM, ghép ngày workedDate)
                $workedFrom = Carbon::parse($lr->worked_date . ' ' . Carbon::parse($lr->worked_from)->format('H:i:s'));
                $workedTo = Carbon::parse($lr->worked_date . ' ' . Carbon::parse($lr->worked_to)->format('H:i:s'));

                // Khoảng thời gian giao nhau
                $overlapStart = $checkIn->gt($workedFrom) ? $checkIn : $workedFrom;
                $overlapEnd = $checkOut->lt($workedTo) ? $checkOut : $workedTo;

                if ($overlapStart->lt($overlapEnd)) {
                    $overlapHours = $overlapStart->diffInMinutes($overlapEnd) / 60;
                    $overlapDays = round($overlapHours / 8, 2);
                    
                    // Cập nhật lại total_days của LeaveRequest thực tế theo chấm công
                    $lr->total_days = $overlapDays;
                    $lr->saveQuietly();
                } else {
                    $lr->total_days = 0;
                    $lr->saveQuietly();
                }
            } else {
                $lr->total_days = 0;
                $lr->saveQuietly();
            }
        }

        // Cập nhật số ngày nghỉ có lương trong cấu hình lương của nhân viên (bao gồm nghỉ bù)
        $date = Carbon::parse($lr->start_date);
        $userId = $lr->user_id;

        // Tính tổng số ngày phép có lương + nghỉ bù đã được duyệt trong tháng này
        $totalApprovedPaidDays = LeaveRequest::where('user_id', $userId)
            ->whereIn('type', ['paid', 'compensatory'])
            ->where('status', 'approved')
            ->whereYear('start_date', $date->year)
            ->whereMonth('start_date', $date->month)
            ->sum('total_days');

        $salaryConfig = \App\Models\UserSalaryConfig::firstOrCreate(['user_id' => $userId]);
        $salaryConfig->paid_leave_days = $totalApprovedPaidDays;
        $salaryConfig->save();

        // Cập nhật bảng lương nháp
        $dummyAttendance = new \stdClass;
        $dummyAttendance->user_id = $userId;
        $dummyAttendance->date = $lr->start_date;
        $dummyAttendance->check_in = true;
        $dummyAttendance->check_out = true;
        $this->updatePayrollDays($dummyAttendance);
    }

    private function syncOvertimeToPayroll($lr)
    {
        $userId = $lr->user_id;
        $dateStr = \Carbon\Carbon::parse($lr->start_date)->format('Y-m-d');

        // Tìm các bản ghi chấm công trong ngày của nhân viên
        $attendances = Attendance::where('user_id', $userId)
            ->whereDate('date', $dateStr)
            ->get();

        if ($attendances->isNotEmpty()) {
            foreach ($attendances as $att) {
                $this->updatePayrollDays($att);
            }
        } else {
            // Nếu chưa có chấm công, chạy cập nhật với dummy
            $dummyAttendance = new \stdClass;
            $dummyAttendance->user_id = $userId;
            $dummyAttendance->date = $dateStr;
            $dummyAttendance->check_in = true;
            $dummyAttendance->check_out = true;
            $this->updatePayrollDays($dummyAttendance);
        }
    }

    public function syncOvertimeToPayrollFromProposal($lr)
    {
        $this->syncOvertimeToPayroll($lr);
    }

    private function syncAttendanceClarification($lr)
    {
        $morningStart   = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
        $morningEnd     = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
        $afternoonStart = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
        $afternoonEnd   = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');

        [$h, $m] = explode(':', $morningEnd);
        $morningEndMin = (int)$h * 60 + (int)$m;

        $start = Carbon::parse($lr->start_date);
        $end   = Carbon::parse($lr->end_date);

        $day = $start->copy()->startOfDay();
        $lastDay = $end->copy()->startOfDay();

        while ($day->lte($lastDay)) {
            $dateStr = $day->format('Y-m-d');

            if ($day->isSameDay($start)) {
                $checkIn = $start;
            } else {
                $checkIn = $day->copy()->setTimeFromTimeString($morningStart);
            }

            if ($day->isSameDay($end)) {
                $checkOut = $end;
            } else {
                $checkOut = $day->copy()->setTimeFromTimeString($afternoonEnd);
            }

            // Khoảng thời gian ca sáng
            $mStart = Carbon::parse($dateStr . ' ' . $morningStart);
            $mEnd   = Carbon::parse($dateStr . ' ' . $morningEnd);
            $overlapMStart = $checkIn->gt($mStart) ? $checkIn : $mStart;
            $overlapMEnd   = $checkOut->lt($mEnd) ? $checkOut : $mEnd;

            // Khoảng thời gian ca chiều
            $aStart = Carbon::parse($dateStr . ' ' . $afternoonStart);
            $aEnd   = Carbon::parse($dateStr . ' ' . $afternoonEnd);
            $overlapAStart = $checkIn->gt($aStart) ? $checkIn : $aStart;
            $overlapAEnd   = $checkOut->lt($aEnd) ? $checkOut : $aEnd;

            $existings = Attendance::where('user_id', $lr->user_id)
                ->whereDate('date', $dateStr)
                ->get();

            // Nếu có khoảng giao với ca sáng
            if ($overlapMStart->lt($overlapMEnd)) {
                $morningAtt = $existings->first(function($att) use ($morningEndMin) {
                    $extCheckIn = Carbon::parse($att->check_in);
                    return ($extCheckIn->hour * 60 + $extCheckIn->minute) <= $morningEndMin;
                });

                if ($morningAtt) {
                    $morningAtt->update([
                        'check_in'  => $overlapMStart,
                        'check_out' => $overlapMEnd,
                        'status'    => 'present',
                        'note'      => $lr->reason ? ('Giải trình ca sáng: ' . $lr->reason) : 'Đã duyệt giải trình ca sáng',
                    ]);
                    $this->updatePayrollDays($morningAtt);
                } else {
                    $newAtt = Attendance::create([
                        'user_id'   => $lr->user_id,
                        'date'      => $dateStr,
                        'check_in'  => $overlapMStart,
                        'check_out' => $overlapMEnd,
                        'status'    => 'present',
                        'note'      => $lr->reason ? ('Giải trình ca sáng: ' . $lr->reason) : 'Đã duyệt giải trình ca sáng',
                    ]);
                    $this->updatePayrollDays($newAtt);
                }
            }

            // Nếu có khoảng giao với ca chiều
            if ($overlapAStart->lt($overlapAEnd)) {
                $afternoonAtt = $existings->first(function($att) use ($morningEndMin) {
                    $extCheckIn = Carbon::parse($att->check_in);
                    return ($extCheckIn->hour * 60 + $extCheckIn->minute) > $morningEndMin;
                });

                if ($afternoonAtt) {
                    $afternoonAtt->update([
                        'check_in'  => $overlapAStart,
                        'check_out' => $overlapAEnd,
                        'status'    => 'present',
                        'note'      => $lr->reason ? ('Giải trình ca chiều: ' . $lr->reason) : 'Đã duyệt giải trình ca chiều',
                    ]);
                    $this->updatePayrollDays($afternoonAtt);
                } else {
                    $newAtt = Attendance::create([
                        'user_id'   => $lr->user_id,
                        'date'      => $dateStr,
                        'check_in'  => $overlapAStart,
                        'check_out' => $overlapAEnd,
                        'status'    => 'present',
                        'note'      => $lr->reason ? ('Giải trình ca chiều: ' . $lr->reason) : 'Đã duyệt giải trình ca chiều',
                    ]);
                    $this->updatePayrollDays($newAtt);
                }
            }

            $day->addDay();
        }
    }

    public function syncAttendanceClarificationFromProposal($lr)
    {
        $this->syncAttendanceClarification($lr);
    }

    private function deleteAttendanceClarification($lr)
    {
        $start = Carbon::parse($lr->start_date);
        $end   = Carbon::parse($lr->end_date);

        $day = $start->copy()->startOfDay();
        $lastDay = $end->copy()->startOfDay();

        while ($day->lte($lastDay)) {
            $dateStr = $day->format('Y-m-d');

            $attendances = Attendance::where('user_id', $lr->user_id)
                ->whereDate('date', $dateStr)
                ->get();

            foreach ($attendances as $attendance) {
                $checkIn = Carbon::parse($attendance->check_in);
                if ($checkIn->gte($start) && $checkIn->lte($end)) {
                    $dummy = clone $attendance;
                    $attendance->delete();
                    $this->updatePayrollDays($dummy);
                }
            }

            $day->addDay();
        }
    }

    public function deleteAttendanceClarificationFromProposal($lr)
    {
        $this->deleteAttendanceClarification($lr);
    }

    // ===================== HOLIDAY CRUD =====================
    public function storeHoliday(Request $request)
    {
        $this->authorize('create_holiday');
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'date_end' => 'nullable|date|after_or_equal:date',
            'type' => 'required|in:national,company,other',
            'note' => 'nullable|string',
            'is_recurring' => 'nullable|boolean',
        ]);

        CompanyHoliday::create([
            'name' => $request->name,
            'date' => $request->date,
            'date_end' => $request->date_end ?: null,
            'type' => $request->type,
            'note' => $request->note,
            'is_recurring' => $request->has('is_recurring'),
        ]);

        return redirect()->back()
            ->with('success', 'Đã thêm ngày nghỉ thành công!');
    }

    public function destroyHoliday($id)
    {
        $this->authorize('delete_holiday');
        CompanyHoliday::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Đã xoá ngày nghỉ thành công!');
    }

    public function gpsCheckIn(Request $request)
    {
        $this->authorize('create_gps_attendance');
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'image' => 'required|string',
        ]);

        // Kiểm tra xem có lượt check-in nào chưa check-out không
        $existing = Attendance::where('user_id', $request->user_id)
            ->where('date', $request->date)
            ->whereNull('check_out')
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Bạn đang có một phiên làm việc chưa Check-out. Vui lòng Check-out trước khi Check-in mới!');
        }

        $now = Carbon::now();
        if (!$this->validateCheckInTime($now)) {
            return redirect()->back()->with('error', 'Chỉ được phép chấm công trước giờ vào làm tối đa 60 phút!');
        }

        $imagePath = null;
        if ($request->filled('image')) {
            $imageName = 'attendance_in_' . $request->user_id . '_' . time() . '.jpg';
            $imageData = $request->image;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = base64_decode($imageData);
                $imagePath = 'attendance/' . $imageName;
                \Storage::disk('public')->put($imagePath, $imageData);
            }
        }

        $attendance = Attendance::create([
            'user_id' => $request->user_id,
            'date' => $request->date,
            'check_in' => $now,
            'status' => $this->resolveCheckInStatus($request->user_id, $now),
            'work_shift_id' => $this->resolveWorkShiftId($request->user_id, $now),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'attendance_location_id' => $request->attendance_location_id,
            'image_check_in' => $imagePath,
            'is_teaching' => $request->has('is_teaching') ? 1 : 0,
        ]);

        // Gửi thông báo nếu đi muộn
        $this->notifyLateCheckIn($attendance, $now);

        return redirect()->back()->with('success', 'Check-in thành công!');
    }

    /**
     * Xác định buổi check-in (morning/afternoon) dựa trên cài đặt toàn hệ thống.
     * Trả về 'morning' hoặc 'afternoon'.
     */
    private function resolveSession(Carbon $checkInTime): string
    {
        // Thời điểm kết thúc buổi sáng (dùng để phân biệt sáng/chiều)
        $morningEndStr = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
        [$h, $m] = explode(':', $morningEndStr);
        $morningEndMin = (int) $h * 60 + (int) $m;

        $checkInMin = $checkInTime->hour * 60 + $checkInTime->minute;

        return $checkInMin <= $morningEndMin ? 'morning' : 'afternoon';
    }

    /**
     * Xác định trạng thái check-in: 'present' hoặc 'late'.
     * Dùng cài đặt giờ vào toàn hệ thống, không phụ thuộc phân ca cá nhân.
     */
    private function resolveCheckInStatus(int $userId, Carbon $checkInTime): string
    {
        // Sau 5h chiều (17:00) thì luôn là present
        if ($checkInTime->hour >= 17) {
            return 'present';
        }

        $session = $this->resolveSession($checkInTime);

        if ($session === 'morning') {
            $startStr = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
            $toleranceM = (int) \App\Models\AttendanceSetting::get('morning_late_tolerance', '15');
        } else {
            $startStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
            $toleranceM = (int) \App\Models\AttendanceSetting::get('afternoon_late_tolerance', '15');
        }

        [$h, $m] = explode(':', $startStr);
        $deadlineMin = (int) $h * 60 + (int) $m + $toleranceM;
        $checkInMin = $checkInTime->hour * 60 + $checkInTime->minute;

        return $checkInMin > $deadlineMin ? 'late' : 'present';
    }

    private function validateCheckInTime(Carbon $now): bool
    {
        // Sau 17h cho phép chấm công
        if ($now->hour >= 17) {
            return true;
        }

        $session = $this->resolveSession($now);
        if ($session === 'morning') {
            $startStr = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
        } else {
            $startStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
        }

        [$h, $m] = explode(':', $startStr);
        $startMin = (int) $h * 60 + (int) $m;
        $nowMin = $now->hour * 60 + $now->minute;

        // Chỉ cho phép trước giờ vào làm tối đa 60p
        if ($nowMin < ($startMin - 60)) {
            return false;
        }

        return true;
    }

    /**
     * Không còn dùng phân ca cá nhân – trả về null.
     * Giữ lại method để không phá vỡ call trong gpsCheckIn/imageCheckIn.
     */
    private function resolveWorkShiftId(int $userId, Carbon $checkInTime): ?int
    {
        return null;
    }

    /**
     * Gửi thông báo đi muộn cho user được chỉ định trong cài đặt.
     */
    private function notifyLateCheckIn($attendance, Carbon $checkInTime): void
    {
        if ($attendance->status !== 'late') {
            return;
        }

        $notifyUserId = \App\Models\AttendanceSetting::get('late_notify_user_id');
        if (!$notifyUserId) {
            return;
        }

        $employee = User::find($attendance->user_id);
        if (!$employee) {
            return;
        }

        $session = $this->resolveSession($checkInTime);
        $sessionLabel = $session === 'morning' ? 'Buổi sáng' : 'Buổi chiều';
        $checkInFormatted = $checkInTime->format('H:i');
        $employeeCode = $employee->code ? " ({$employee->code})" : '';

        $gpsUrl = route('admin.work-shifts.index', [
            'tab' => 'gps',
            'gps_user_id' => $employee->id,
            'gps_date' => $attendance->date,
        ]);

        News::create([
            'title' => "⚠️ Nhân viên {$employee->name}{$employeeCode} đi muộn",
            'content' => "<strong>{$employee->name}</strong>{$employeeCode} đã check-in muộn." .
                         "\n<strong>Ca làm:</strong> {$sessionLabel}" .
                         "\n<strong>Giờ chấm công:</strong> {$checkInFormatted}" .
                         "\n<strong>Ngày:</strong> " . Carbon::parse($attendance->date)->format('d/m/Y') .
                         "\n\n<a href='{$gpsUrl}' class='btn btn-sm btn-primary'><i class='fas fa-eye me-1'></i>Xem chi tiết</a>",
            'recipient_type' => 'user',
            'recipient_ids' => [(string) $notifyUserId],
            'created_by' => $attendance->user_id,
        ]);
    }

    public function gpsCheckOut(Request $request)
    {
        $this->authorize('create_gps_attendance');
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'image' => 'required|string',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);
        $attendance->check_out = Carbon::now();

        if ($request->filled('image')) {
            $imageName = 'attendance_out_' . $attendance->user_id . '_' . time() . '.jpg';
            $imageData = $request->image;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = base64_decode($imageData);
                $imagePath = 'attendance/' . $imageName;
                \Storage::disk('public')->put($imagePath, $imageData);
                $attendance->image_check_out = $imagePath;
            }
        }

        // Only set latitude/longitude if not already set (since check-in has priority)
        if (!$attendance->latitude && $request->filled('latitude')) {
            $attendance->latitude = $request->latitude;
        }
        if (!$attendance->longitude && $request->filled('longitude')) {
            $attendance->longitude = $request->longitude;
        }

        $attendance->save();

        $this->updatePayrollDays($attendance);

        return redirect()->back()->with('success', 'Check-out thành công!');
    }

    public function imageCheckIn(Request $request)
    {
        $this->authorize('create_gps_attendance');
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'image' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // Check if the user is allowed to check in directly with image
        $allowedDeptsRaw = \App\Models\AttendanceSetting::get('allowed_direct_image_attendance_departments', '[]');
        $allowedDeptIds = json_decode($allowedDeptsRaw, true) ?: [];
        if (!empty($allowedDeptIds)) {
            $userToCheck = User::find($request->user_id) ?? auth()->user();
            if ($userToCheck && !in_array($userToCheck->department_id, $allowedDeptIds) && !auth()->user()->isAdmin()) {
                return response()->json(['success' => false, 'message' => 'Tài khoản không thuộc phòng ban được sử dụng chức năng này.'], 403);
            }
        }

        $existing = Attendance::where('user_id', $request->user_id)
            ->where('date', $request->date)
            ->whereNull('check_out')
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Bạn đang có một phiên làm việc chưa Check-out!'], 400);
        }

        // Processing Image
        $imageName = 'attendance_in_'.$request->user_id.'_'.time().'.jpg';
        $imageData = $request->image;
        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
            $imageData = base64_decode($imageData);

            $path = 'attendance/'.$imageName;
            \Storage::disk('public')->put($path, $imageData);

            $now = Carbon::now();
            if (!$this->validateCheckInTime($now)) {
                return response()->json(['success' => false, 'message' => 'Chỉ được phép chấm công trước giờ vào làm tối đa 60 phút!'], 400);
            }

            $attendance = Attendance::create([
                'user_id' => $request->user_id,
                'date' => $request->date,
                'check_in' => $now,
                'status' => $this->resolveCheckInStatus($request->user_id, $now),
                'work_shift_id' => $this->resolveWorkShiftId($request->user_id, $now),
                'image_check_in' => $path,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_teaching' => $request->has('is_teaching') ? 1 : 0,
            ]);

            // Gửi thông báo nếu đi muộn
            $this->notifyLateCheckIn($attendance, $now);

            return response()->json(['success' => true, 'message' => 'Check-in bằng hình ảnh thành công!']);
        }

        return response()->json(['success' => false, 'message' => 'Lỗi xử lý hình ảnh.'], 400);
    }

    public function imageCheckOut(Request $request)
    {
        $this->authorize('create_gps_attendance');
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'image' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        // Check if the user is allowed to check out directly with image
        $allowedDeptsRaw = \App\Models\AttendanceSetting::get('allowed_direct_image_attendance_departments', '[]');
        $allowedDeptIds = json_decode($allowedDeptsRaw, true) ?: [];
        if (!empty($allowedDeptIds)) {
            $userToCheck = User::find($attendance->user_id);
            if ($userToCheck && !in_array($userToCheck->department_id, $allowedDeptIds) && !auth()->user()->isAdmin()) {
                return response()->json(['success' => false, 'message' => 'Tài khoản không thuộc phòng ban được sử dụng chức năng này.'], 403);
            }
        }

        $attendance->check_out = Carbon::now();

        // Handle Image Save
        $imageName = 'attendance_out_'.$attendance->user_id.'_'.time().'.jpg';
        $imageData = $request->image;
        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
            $imageData = base64_decode($imageData);

            $path = 'attendance/'.$imageName;
            \Storage::disk('public')->put($path, $imageData);

            $attendance->image_check_out = $path;

            // Only set latitude/longitude if not already set (since check-in has priority)
            if (!$attendance->latitude && $request->filled('latitude')) {
                $attendance->latitude = $request->latitude;
            }
            if (!$attendance->longitude && $request->filled('longitude')) {
                $attendance->longitude = $request->longitude;
            }

            $attendance->save();

            $this->updatePayrollDays($attendance);

            return response()->json(['success' => true, 'message' => 'Check-out bằng hình ảnh thành công!']);
        }

        return response()->json(['success' => false, 'message' => 'Lỗi xử lý hình ảnh.'], 400);
    }

    public function updateAttendance(Request $request, $id)
    {
        $this->authorize('update_gps_attendance');

        $request->validate([
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'note' => 'nullable|string|max:255',
        ]);

        $attendance = Attendance::findOrFail($id);

        $date = $attendance->date;
        $attendance->check_in = Carbon::parse($date.' '.$request->check_in);
        $attendance->status = $this->resolveCheckInStatus($attendance->user_id, $attendance->check_in);

        if ($request->check_out) {
            $attendance->check_out = Carbon::parse($date.' '.$request->check_out);
        } else {
            $attendance->check_out = null;
        }

        if ($request->has('note')) {
            $attendance->note = $request->note;
        }

        $attendance->save();

        // Recalculate payroll
        $this->updatePayrollDays($attendance);

        return redirect()->back()->with('success', 'Đã cập nhật lượt chấm công thành công! Hệ thống đã tính lại lương và công.');
    }

    public function destroyAttendance(Request $request, $id)
    {
        $this->authorize('update_gps_attendance');

        $attendance = Attendance::findOrFail($id);

        // Clone lại đối tượng để có thông tin user_id và date truyền vào hàm update sau khi đã xóa mềm/cứng
        $dummyForRecalc = clone $attendance;

        $attendance->delete();

        // Cập nhật lại ngày công và tăng ca sau khi xóa
        $this->updatePayrollDays($dummyForRecalc);

        return redirect()->back()->with('success', 'Đã xoá lượt chấm công thành công! Hệ thống đã tính lại lương và công.');
    }

    private function updatePayrollDays($attendance)
    {
        if (! $attendance->check_in || ! $attendance->check_out) {
            return;
        }

        $date = \Carbon\Carbon::parse($attendance->date);

        // Tính lại tổng công thực tế và OT dựa trên chung 1 bộ Core Logic
        $summary = \App\Http\Controllers\Admin\PayrollController::calculateAttendanceSummary(
            $attendance->user_id,
            $date->month,
            $date->year
        );

        $salaryConfig = \App\Models\UserSalaryConfig::firstOrCreate(
            ['user_id' => $attendance->user_id]
        );

        $salaryConfig->overtime_normal_hours = $summary['overtime_normal_hours'];
        $salaryConfig->overtime_holiday_hours = $summary['overtime_holiday_hours'];
        $salaryConfig->save();

        $payroll = \App\Models\Payroll::where('user_id', $attendance->user_id)
            ->where('month', $date->month)
            ->where('year', $date->year)
            ->first();

        // Chỉ cập nhật nháp. Tiền lương thực tế và tổng tiền OT sẽ được chốt khi kế toán bấm "Sinh Lương"
        if ($payroll && $payroll->status === 'draft') {
            $payroll->actual_working_days = $summary['actual_working_days'];
            $payroll->save();
        }
    }

    public function exportAttendances(Request $request)
    {
        $month = $request->get('month', Carbon::today()->month);
        $year = $request->get('year', Carbon::today()->year);
        $userIdParam = $request->get('user_id', 'all');

        $user = auth()->user();
        $canUpdateGps = $user->can('update_gps_attendance');

        if (!$canUpdateGps && $userIdParam !== (string)$user->id) {
            $userIdParam = (string)$user->id; // Ép về user hiện tại nếu ko có quyền
        }

        $users = collect();
        if ($userIdParam === 'all') {
            $users = User::where('is_active', 1)->orderBy('name')->get();
        } else {
            $u = User::find($userIdParam);
            if ($u) {
                $users->push($u);
            }
        }

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', 'Không tìm thấy dữ liệu người dùng.');
        }

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $stdDays = \App\Models\StandardWorkingDay::where('month', $month)->where('year', $year)->value('standard_days') ?? 26;

        // Lấy danh sách ngày lễ
        $holidays = CompanyHoliday::all();
        $holidayDates = [];
        foreach ($holidays as $h) {
            $period = $h->date_end ? \Carbon\CarbonPeriod::create($h->date, $h->date_end) : [Carbon::parse($h->date)];
            foreach ($period as $p) {
                if ($h->is_recurring) {
                    $holidayDates[] = Carbon::create($year, $p->month, $p->day)->format('Y-m-d');
                } else {
                    $holidayDates[] = $p->format('Y-m-d');
                }
            }
        }
        $holidayDates = array_unique($holidayDates);

        // Lấy danh sách nghỉ phép đã duyệt
        $leaveRequests = LeaveRequest::whereIn('user_id', $users->pluck('id'))
            ->where('status', 'approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->orWhereBetween('end_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
            })
            ->get();

        $compensatoryRequests = LeaveRequest::whereIn('user_id', $users->pluck('id'))
            ->where('type', 'compensatory')
            ->where('status', 'approved')
            ->whereYear('worked_date', $year)
            ->whereMonth('worked_date', $month)
            ->get();

        $spreadsheet = new Spreadsheet();

        if ($userIdParam === 'all') {
            // XUẤT BẢNG TỔNG HỢP CHO TẤT CẢ NHÂN VIÊN
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Tong_Hop_Cham_Cong');

            // Header
            $sheet->setCellValue('A1', 'BẢNG TỔNG HỢP CHẤM CÔNG THÁNG ' . $month . '/' . $year . ' (Công chuẩn: ' . $stdDays . ')');
            $sheet->mergeCells('A1:AG1');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $headers = ['STT', 'Mã NV', 'Họ Tên'];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $headers[] = $d;
            }
            $headers[] = 'Công chuẩn';
            $headers[] = 'Công thực tế';
            $headers[] = 'Nghỉ phép (P)';
            $headers[] = 'TC thường';
            $headers[] = 'TC Lễ/Đêm';
            $headers[] = 'Tổng công';

            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '3', $header);
                $sheet->getStyle($col . '3')->getFont()->setBold(true);
                $sheet->getStyle($col . '3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $col++;
            }

            $row = 4;
            foreach ($users as $index => $u) {
                $sheet->setCellValue('A' . $row, $index + 1);
                $sheet->setCellValue('B' . $row, $u->code ?? '');
                $sheet->setCellValue('C' . $row, $u->name);

                $attendances = Attendance::with('workShift')->where('user_id', $u->id)
                    ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->get()
                    ->groupBy('date');

                $col = 'D';
                $userPaidLeaveDays = 0;
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $currentDate = $startDate->copy()->addDays($d - 1);
                    $dateStr = $currentDate->format('Y-m-d');
                    
                    // Kiểm tra chấm công
                    $dayAtts = $attendances->get($dateStr);
                    $hoursToday = 0;
                    if ($dayAtts) {
                        $normalHoursUsed = ['morning' => 0, 'afternoon' => 0];
                        foreach ($dayAtts as $att) {
                            if ($att->check_in && $att->check_out) {
                                $checkIn = Carbon::parse($att->check_in);
                                $checkOut = Carbon::parse($att->check_out);

                                $shift = $att->workShift;
                                $sessionsToCheck = [];

                                if ($shift && $shift->start_time && $shift->end_time) {
                                    $sessionsToCheck[] = [
                                        'key' => 'custom_' . $shift->id,
                                        'start_time' => $shift->start_time,
                                        'end_time' => $shift->end_time,
                                    ];
                                } else {
                                    $morningStartStr   = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
                                    $morningEndStr     = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
                                    $afternoonStartStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
                                    $afternoonEndStr   = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');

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
                                    $sessStart = Carbon::parse($dateStr . ' ' . $sess['start_time']);
                                    $sessEnd = Carbon::parse($dateStr . ' ' . $sess['end_time']);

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
                                        $dayOvertimeRequests = $leaveRequests->where('user_id', $u->id)
                                            ->where('type', 'overtime')
                                            ->filter(function ($lr) use ($dateStr) {
                                                return Carbon::parse($lr->start_date)->format('Y-m-d') === $dateStr;
                                            });

                                        foreach ($dayOvertimeRequests as $ot) {
                                            if (!$ot->start_date || !$ot->end_date) {
                                                continue;
                                            }
                                            $otStart = Carbon::parse($ot->start_date);
                                            $otEnd = Carbon::parse($ot->end_date);

                                            $overlapStart = $normalCheckIn->gt($otStart) ? $normalCheckIn : $otStart;
                                            $overlapEnd = $normalCheckOut->lt($otEnd) ? $normalCheckOut : $otEnd;

                                            if ($overlapStart->lt($overlapEnd)) {
                                                $overtimeWithinShiftMinutes += $overlapStart->diffInMinutes($overlapEnd);
                                            }
                                        }

                                        $normalMinutes = max(0, $normalMinutesWithinShift - $overtimeWithinShiftMinutes);

                                        $sessionDuration = Carbon::parse($sess['start_time'])->diffInMinutes(Carbon::parse($sess['end_time'])) / 60;
                                        $usedInSession = $normalHoursUsed[$sess['key']] ?? 0;
                                        $remainingInSession = max(0, $sessionDuration - $usedInSession);
                                        $normalHours = min($normalMinutes / 60, $remainingInSession);
                                        
                                        $normalHoursUsed[$sess['key']] = $usedInSession + $normalHours;
                                        $normalHoursTotal += $normalHours;
                                    }
                                }

                                // Tính số phút trùng khớp giữa thời gian chấm công và thời gian đăng ký tăng ca đã duyệt
                                $overtimeMinutes = 0;
                                $dayOvertimeRequests = $leaveRequests->where('user_id', $u->id)
                                    ->where('type', 'overtime')
                                    ->filter(function ($lr) use ($dateStr) {
                                        return Carbon::parse($lr->start_date)->format('Y-m-d') === $dateStr;
                                    });

                                foreach ($dayOvertimeRequests as $ot) {
                                    if (!$ot->start_date || !$ot->end_date) {
                                        continue;
                                    }
                                    $otStart = Carbon::parse($ot->start_date);
                                    $otEnd = Carbon::parse($ot->end_date);

                                    $overlapStart = $checkIn->gt($otStart) ? $checkIn : $otStart;
                                    $overlapEnd = $checkOut->lt($otEnd) ? $checkOut : $otEnd;

                                    if ($overlapStart->lt($overlapEnd)) {
                                        $overtimeMinutes += $overlapStart->diffInMinutes($overlapEnd);
                                    }
                                }

                                $overtimeHours = $overtimeMinutes / 60;

                                // Compensatory worked requests
                                $compWorkedMinutes = 0;
                                $dayCompensatoryRequests = $compensatoryRequests->where('user_id', $u->id)
                                    ->filter(function ($lr) use ($dateStr) {
                                        return $lr->worked_date && Carbon::parse($lr->worked_date)->format('Y-m-d') === $dateStr;
                                    });

                                foreach ($dayCompensatoryRequests as $comp) {
                                    if (!$comp->worked_from || !$comp->worked_to) {
                                        continue;
                                    }
                                    $compStart = Carbon::parse($dateStr . ' ' . Carbon::parse($comp->worked_from)->format('H:i:s'));
                                    $compEnd = Carbon::parse($dateStr . ' ' . Carbon::parse($comp->worked_to)->format('H:i:s'));

                                    $overlapStart = $checkIn->gt($compStart) ? $checkIn : $compStart;
                                    $overlapEnd = $checkOut->lt($compEnd) ? $checkOut : $compEnd;

                                    if ($overlapStart->lt($overlapEnd)) {
                                        $overlapMinutesCount = $overlapStart->diffInMinutes($overlapEnd);

                                        foreach ($sessionsToCheck as $sess) {
                                            $sessStart = Carbon::parse($dateStr . ' ' . $sess['start_time']);
                                            $sessEnd = Carbon::parse($dateStr . ' ' . $sess['end_time']);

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

                                $isNightTeaching = ($att->is_teaching && Carbon::parse($att->check_in)->hour >= 18);
                                if ($isNightTeaching) {
                                    $hours *= 2;
                                }
                                $hoursToday += $hours;
                            }
                        }
                    }

                    // Kiểm tra nghỉ phép
                    $leave = $leaveRequests->where('user_id', $u->id)->filter(function ($lr) use ($dateStr) {
                        return $dateStr >= $lr->start_date && $dateStr <= $lr->end_date;
                    })->first();

                    if ($hoursToday > 0) {
                        $sheet->setCellValue($col . $row, round($hoursToday / 8, 2));
                    } elseif ($leave) {
                        if ($leave->type == 'paid' || $leave->type == 'compensatory') {
                            $sheet->setCellValue($col . $row, 'P');
                            $sheet->getStyle($col . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_BLUE));
                            $userPaidLeaveDays += $leave->total_days;
                        } else {
                            $sheet->setCellValue($col . $row, 'KP');
                            $sheet->getStyle($col . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED));
                        }
                    }
                    
                    // Highlight cuối tuần / lễ
                    $isHolidayOrSunday = $currentDate->isSunday() || in_array($dateStr, $holidayDates);
                    if ($isHolidayOrSunday) {
                        $sheet->getStyle($col . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F0F0');
                    }

                    $col++;
                }

                // Gọi hàm tính tổng công từ PayrollController
                $summary = \App\Http\Controllers\Admin\PayrollController::calculateAttendanceSummary($u->id, $month, $year);
                
                // Lấy số ngày nghỉ phép có lương chính xác từ config hoặc tính lại
                // Ở đây tính lại từ LeaveRequest trong tháng cho chính xác nhất
                $actualPaidLeave = $leaveRequests->where('user_id', $u->id)->whereIn('type', ['paid', 'compensatory'])->sum('total_days');

                $sheet->setCellValue($col++ . $row, $summary['standard_days']);
                $sheet->setCellValue($col++ . $row, $summary['actual_working_days']);
                $sheet->setCellValue($col++ . $row, $actualPaidLeave);
                $sheet->setCellValue($col++ . $row, $summary['overtime_normal_hours']);
                $sheet->setCellValue($col++ . $row, $summary['overtime_holiday_hours']);
                $sheet->setCellValue($col++ . $row, $summary['actual_working_days'] + $actualPaidLeave);

                $row++;
            }

            // Auto size columns
            foreach (range('A', 'C') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }
            
            // Format borders
            $lastCol = $sheet->getHighestColumn();
            $lastRow = $row - 1;
            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ];
            if ($lastRow >= 3) {
                $sheet->getStyle('A3:' . $lastCol . $lastRow)->applyFromArray($styleArray);
            }

        } else {
            // XUẤT CHI TIẾT TỪNG NHÂN VIÊN
            foreach ($users as $index => $u) {
                if ($index === 0) {
                    $sheet = $spreadsheet->getActiveSheet();
                } else {
                    $sheet = $spreadsheet->createSheet();
                }
                
                $sheetTitle = substr(preg_replace('/[^a-zA-Z0-9]/', '', \Str::slug($u->name, '')), 0, 30);
                $sheet->setTitle($sheetTitle ?: 'User_'.$u->id);

                // Ghi Header
                $sheet->setCellValue('A1', 'BẢNG CHẤM CÔNG CHI TIẾT THÁNG ' . $month . '/' . $year . ' (Công chuẩn: ' . $stdDays . ')');
                $sheet->mergeCells('A1:G1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A2', 'Nhân viên: ' . $u->name);
                $sheet->mergeCells('A2:G2');
                
                $headers = ['Ngày', 'Giờ Vào', 'Giờ Ra', 'Công', 'Trạng thái', 'Giảng dạy', 'Ghi chú'];
                $col = 'A';
                foreach ($headers as $header) {
                    $sheet->setCellValue($col . '4', $header);
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                    $sheet->getStyle($col . '4')->getFont()->setBold(true);
                    $sheet->getStyle($col . '4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $col++;
                }

                // Lấy dữ liệu
                $attendances = Attendance::with('workShift')->where('user_id', $u->id)
                    ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->orderBy('date', 'asc')
                    ->orderBy('check_in', 'asc')
                    ->get();

                $grouped = $attendances->groupBy('date');

                $row = 5;
                $daysInMonth = $startDate->daysInMonth;
                $totalHoursMonth = 0;

                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $currentDate = $startDate->copy()->addDays($d - 1);
                    $dateStr = $currentDate->format('Y-m-d');
                    $displayDate = $currentDate->format('d/m/Y');

                    $dayAtts = $grouped->get($dateStr);
                    $leave = $leaveRequests->where('user_id', $u->id)->filter(function ($lr) use ($dateStr) {
                        return $dateStr >= $lr->start_date && $dateStr <= $lr->end_date;
                    })->first();

                    if ($dayAtts && $dayAtts->count() > 0) {
                        $normalHoursUsed = ['morning' => 0, 'afternoon' => 0];
                        foreach ($dayAtts as $att) {
                            $sheet->setCellValue('A' . $row, $displayDate);
                            $sheet->setCellValue('B' . $row, $att->check_in ? Carbon::parse($att->check_in)->format('H:i') : '');
                            $sheet->setCellValue('C' . $row, $att->check_out ? Carbon::parse($att->check_out)->format('H:i') : '');
                            
                            $hours = 0;
                            if ($att->check_in && $att->check_out) {
                                $checkIn = Carbon::parse($att->check_in);
                                $checkOut = Carbon::parse($att->check_out);

                                $shift = $att->workShift;
                                $sessionsToCheck = [];

                                if ($shift && $shift->start_time && $shift->end_time) {
                                    $sessionsToCheck[] = [
                                        'key' => 'custom_' . $shift->id,
                                        'start_time' => $shift->start_time,
                                        'end_time' => $shift->end_time,
                                    ];
                                } else {
                                    $morningStartStr   = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
                                    $morningEndStr     = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
                                    $afternoonStartStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
                                    $afternoonEndStr   = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');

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
                                    $sessStart = Carbon::parse($dateStr . ' ' . $sess['start_time']);
                                    $sessEnd = Carbon::parse($dateStr . ' ' . $sess['end_time']);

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
                                        $dayOvertimeRequests = $leaveRequests->where('user_id', $u->id)
                                            ->where('type', 'overtime')
                                            ->filter(function ($lr) use ($dateStr) {
                                                return Carbon::parse($lr->start_date)->format('Y-m-d') === $dateStr;
                                            });

                                        foreach ($dayOvertimeRequests as $ot) {
                                            if (!$ot->start_date || !$ot->end_date) {
                                                continue;
                                            }
                                            $otStart = Carbon::parse($ot->start_date);
                                            $otEnd = Carbon::parse($ot->end_date);

                                            $overlapStart = $normalCheckIn->gt($otStart) ? $normalCheckIn : $otStart;
                                            $overlapEnd = $normalCheckOut->lt($otEnd) ? $normalCheckOut : $otEnd;

                                            if ($overlapStart->lt($overlapEnd)) {
                                                $overtimeWithinShiftMinutes += $overlapStart->diffInMinutes($overlapEnd);
                                            }
                                        }

                                        $normalMinutes = max(0, $normalMinutesWithinShift - $overtimeWithinShiftMinutes);

                                        $sessionDuration = Carbon::parse($sess['start_time'])->diffInMinutes(Carbon::parse($sess['end_time'])) / 60;
                                        $usedInSession = $normalHoursUsed[$sess['key']] ?? 0;
                                        $remainingInSession = max(0, $sessionDuration - $usedInSession);
                                        $normalHours = min($normalMinutes / 60, $remainingInSession);
                                        
                                        $normalHoursUsed[$sess['key']] = $usedInSession + $normalHours;
                                        $normalHoursTotal += $normalHours;
                                    }
                                }

                                // Tính số phút trùng khớp giữa thời gian chấm công và thời gian đăng ký tăng ca đã duyệt
                                $overtimeMinutes = 0;
                                $dayOvertimeRequests = $leaveRequests->where('user_id', $u->id)
                                    ->where('type', 'overtime')
                                    ->filter(function ($lr) use ($dateStr) {
                                        return Carbon::parse($lr->start_date)->format('Y-m-d') === $dateStr;
                                    });

                                foreach ($dayOvertimeRequests as $ot) {
                                    if (!$ot->start_date || !$ot->end_date) {
                                        continue;
                                    }
                                    $otStart = Carbon::parse($ot->start_date);
                                    $otEnd = Carbon::parse($ot->end_date);

                                    $overlapStart = $checkIn->gt($otStart) ? $checkIn : $otStart;
                                    $overlapEnd = $checkOut->lt($otEnd) ? $checkOut : $otEnd;

                                    if ($overlapStart->lt($overlapEnd)) {
                                        $overtimeMinutes += $overlapStart->diffInMinutes($overlapEnd);
                                    }
                                }

                                $overtimeHours = $overtimeMinutes / 60;

                                // Compensatory worked requests
                                $compWorkedMinutes = 0;
                                $dayCompensatoryRequests = $compensatoryRequests->where('user_id', $u->id)
                                    ->filter(function ($lr) use ($dateStr) {
                                        return $lr->worked_date && Carbon::parse($lr->worked_date)->format('Y-m-d') === $dateStr;
                                    });

                                foreach ($dayCompensatoryRequests as $comp) {
                                    if (!$comp->worked_from || !$comp->worked_to) {
                                        continue;
                                    }
                                    $compStart = Carbon::parse($dateStr . ' ' . Carbon::parse($comp->worked_from)->format('H:i:s'));
                                    $compEnd = Carbon::parse($dateStr . ' ' . Carbon::parse($comp->worked_to)->format('H:i:s'));

                                    $overlapStart = $checkIn->gt($compStart) ? $checkIn : $compStart;
                                    $overlapEnd = $checkOut->lt($compEnd) ? $checkOut : $compEnd;

                                    if ($overlapStart->lt($overlapEnd)) {
                                        $overlapMinutesCount = $overlapStart->diffInMinutes($overlapEnd);

                                        foreach ($sessionsToCheck as $sess) {
                                            $sessStart = Carbon::parse($dateStr . ' ' . $sess['start_time']);
                                            $sessEnd = Carbon::parse($dateStr . ' ' . $sess['end_time']);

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

                                $isNightTeaching = ($att->is_teaching && Carbon::parse($att->check_in)->hour >= 18);
                                if ($isNightTeaching) {
                                    $hours *= 2;
                                }
                                $sheet->setCellValue('D' . $row, round($hours / 8, 2));
                                $totalHoursMonth += $hours;
                            } else {
                                $sheet->setCellValue('D' . $row, '');
                            }

                            $statusText = '';
                            if ($att->status == 'present') $statusText = 'Đúng giờ';
                            elseif ($att->status == 'late') $statusText = 'Đi muộn';
                            elseif ($att->status == 'early_leave') $statusText = 'Về sớm';
                            elseif ($att->status == 'absent') $statusText = 'Vắng';
                            
                            $sheet->setCellValue('E' . $row, $statusText);
                            $sheet->setCellValue('F' . $row, $att->is_teaching ? 'Có' : '');
                            $sheet->setCellValue('G' . $row, $att->note);
                            
                            $row++;
                        }
                    } elseif ($leave) {
                        $sheet->setCellValue('A' . $row, $displayDate);
                        $sheet->setCellValue('B' . $row, '');
                        $sheet->setCellValue('C' . $row, '');
                        $sheet->setCellValue('D' . $row, ($leave->type == 'paid' || $leave->type == 'compensatory') ? $leave->total_days : '0');
                        $sheet->setCellValue('E' . $row, $leave->type == 'paid' ? 'Nghỉ phép (P)' : ($leave->type == 'compensatory' ? 'Nghỉ bù (P)' : 'Nghỉ KP'));
                        $sheet->setCellValue('F' . $row, '');
                        $sheet->setCellValue('G' . $row, $leave->reason);
                        $row++;
                    } else {
                        $sheet->setCellValue('A' . $row, $displayDate);
                        $sheet->setCellValue('B' . $row, '');
                        $sheet->setCellValue('C' . $row, '');
                        $sheet->setCellValue('D' . $row, '');
                        
                        $isHolidayOrSunday = $currentDate->isSunday() || in_array($dateStr, $holidayDates);
                        $sheet->setCellValue('E' . $row, $isHolidayOrSunday ? 'Lễ/Chủ nhật' : 'Không có dữ liệu');
                        
                        $sheet->setCellValue('F' . $row, '');
                        $sheet->setCellValue('G' . $row, '');
                        $row++;
                    }
                }

                // Gọi hàm tính tổng công từ PayrollController để khớp với bảng lương
                $summary = \App\Http\Controllers\Admin\PayrollController::calculateAttendanceSummary($u->id, $month, $year);
                $actualPaidLeave = $leaveRequests->where('user_id', $u->id)->whereIn('type', ['paid', 'compensatory'])->sum('total_days');

                $row += 1;
                $sheet->setCellValue('C' . $row, 'Công chuẩn:');
                $sheet->setCellValue('D' . $row, $summary['standard_days']);
                $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true);

                $row++;
                $sheet->setCellValue('C' . $row, 'Công thực tế (GPS/Dạy):');
                $sheet->setCellValue('D' . $row, $summary['actual_working_days']);
                $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true);

                $row++;
                $sheet->setCellValue('C' . $row, 'Nghỉ phép hưởng lương:');
                $sheet->setCellValue('D' . $row, $actualPaidLeave);
                $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true);

                $row++;
                $sheet->setCellValue('C' . $row, 'TC thường (giờ):');
                $sheet->setCellValue('D' . $row, $summary['overtime_normal_hours']);
                $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true);

                $row++;
                $sheet->setCellValue('C' . $row, 'TC Lễ/Đêm (giờ):');
                $sheet->setCellValue('D' . $row, $summary['overtime_holiday_hours']);
                $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true);

                $row++;
                $sheet->setCellValue('C' . $row, 'TỔNG CÔNG:');
                $sheet->setCellValue('D' . $row, $summary['actual_working_days'] + $actualPaidLeave);
                $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true)->setSize(12);
                
                // Format borders
                $lastCol = $sheet->getHighestColumn();
                $lastRow = $row;
                $styleArray = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ];
                if ($lastRow >= 4) {
                    $sheet->getStyle('A4:' . $lastCol . $lastRow)->applyFromArray($styleArray);
                }
            }
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = ($userIdParam === 'all' ? 'Bang_Tong_Hop_Cham_Cong_' : 'Chi_Tiet_Cham_Cong_') . $month . '_' . $year . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Xuất file Excel danh sách nhân sự đi muộn cả tháng theo từng ngày
     */
    /**
     * Xuất file Excel danh sách nhân sự đi muộn / về sớm cả tháng theo từng ngày
     */
    public function exportLateAttendances(Request $request)
    {
        $month = (int) $request->get('month', Carbon::today()->month);
        $year = (int) $request->get('year', Carbon::today()->year);
        $userIdParam = $request->get('user_id', 'all');

        $user = auth()->user();
        $canUpdateGps = $user->can('update_gps_attendance');

        if (! $canUpdateGps && $userIdParam !== (string) $user->id) {
            $userIdParam = (string) $user->id;
        }

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $query = Attendance::with(['user', 'workShift', 'location'])
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);

        if ($userIdParam !== 'all') {
            $query->where('user_id', $userIdParam);
        }

        $allAttendances = $query->get();

        // Lọc các bản ghi thực sự có vi phạm đi muộn hoặc về sớm (> 0 phút)
        $lateAttendances = $allAttendances->filter(function ($att) {
            $lateMins = $this->calculateLateMinutes($att);
            $earlyMins = $this->calculateEarlyMinutes($att);

            if ($lateMins > 0 || $earlyMins > 0) {
                return true;
            }

            if ($att->status === 'late') {
                return true;
            }

            return false;
        })->sortBy(function ($att) {
            return $att->date.' '.($att->check_in ? Carbon::parse($att->check_in)->format('H:i:s') : '00:00:00');
        });

        // Lấy danh sách giải trình / xin nghỉ đã duyệt
        $userIds = $allAttendances->pluck('user_id')->unique();
        $approvedLeaves = LeaveRequest::whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->orWhereBetween('end_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
            })
            ->get();

        $spreadsheet = new Spreadsheet();

        // SHEET 1: Chi tiết từng ngày vi phạm đi muộn / về sớm (Cả tháng)
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Chi_Tiet_Di_Muon_Ve_Som');

        $sheet1->setCellValue('A1', 'BẢNG THỐNG KÊ CHI TIẾT NHÂN SỰ ĐI MUỘN / VỀ SỚM THÁNG '.$month.'/'.$year);
        $sheet1->mergeCells('A1:K1');
        $sheet1->getStyle('A1')->getFont()->setBold(true)->setSize(15)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF990000'));
        $sheet1->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet1->setCellValue('A2', 'Từ ngày 01/'.sprintf('%02d', $month).'/'.$year.' đến '.$endDate->format('d/m/Y').' | Tổng số lượt vi phạm: '.$lateAttendances->count().' (Dòng bôi màu xanh lá là lượt vi phạm đã có đơn đề xuất được duyệt)');
        $sheet1->mergeCells('A2:K2');
        $sheet1->getStyle('A2')->getFont()->setItalic(true)->setSize(11);
        $sheet1->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $colHeaders = [
            'A' => 'STT',
            'B' => 'Ngày',
            'C' => 'Thứ',
            'D' => 'Mã NV',
            'E' => 'Họ và Tên',
            'F' => 'Loại vi phạm',
            'G' => 'Ca làm việc',
            'H' => 'Giờ Check-in',
            'I' => 'Giờ Check-out',
            'J' => 'Phút vi phạm',
            'K' => 'Ghi chú / Giải trình',
        ];

        foreach ($colHeaders as $col => $title) {
            $cell = $col.'4';
            $sheet1->setCellValue($cell, $title);
            $sheet1->getStyle($cell)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
            $sheet1->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFC00000');
            $sheet1->getStyle($cell)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle($cell)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        }
        $sheet1->getRowDimension(4)->setRowHeight(26);

        $row = 5;
        $stt = 1;
        $dayOfWeekMap = [
            0 => 'Chủ Nhật',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
        ];

        foreach ($lateAttendances as $att) {
            $dateObj = Carbon::parse($att->date);
            $dayOfWeek = $dayOfWeekMap[$dateObj->dayOfWeek] ?? '';
            $u = $att->user;

            $lateMins = $this->calculateLateMinutes($att);
            $earlyMins = $this->calculateEarlyMinutes($att);

            $isLate = ($att->status === 'late' || $lateMins > 0);
            $isEarly = ($att->status === 'early_leave' || $earlyMins > 0);

            if ($isLate && $isEarly) {
                $violationType = 'Đi muộn & Về sớm';
                $displayCheckIn = $att->check_in ? Carbon::parse($att->check_in)->format('H:i:s') : '—';
                $displayCheckOut = $att->check_out ? Carbon::parse($att->check_out)->format('H:i:s') : '—';
                $violationMinutes = "Muộn {$lateMins}p, Sớm {$earlyMins}p";
            } elseif ($isLate) {
                $violationType = 'Đi muộn';
                $displayCheckIn = $att->check_in ? Carbon::parse($att->check_in)->format('H:i:s') : '—';
                $displayCheckOut = '—'; // Đi muộn chỉ lấy giờ check-in
                $violationMinutes = $lateMins > 0 ? "Muộn {$lateMins} phút" : 'Đi muộn';
            } elseif ($isEarly) {
                $violationType = 'Về sớm';
                $displayCheckIn = '—'; // Về sớm chỉ lấy giờ check-out
                $displayCheckOut = $att->check_out ? Carbon::parse($att->check_out)->format('H:i:s') : '—';
                $violationMinutes = $earlyMins > 0 ? "Sớm {$earlyMins} phút" : 'Về sớm';
            } else {
                $violationType = 'Đi muộn';
                $displayCheckIn = $att->check_in ? Carbon::parse($att->check_in)->format('H:i:s') : '—';
                $displayCheckOut = '—';
                $violationMinutes = 'Đi muộn';
            }

            if ($att->workShift && $att->workShift->start_time) {
                $shiftName = ($att->workShift->name ?? 'Ca làm').' ('.substr($att->workShift->start_time, 0, 5).')';
            } else {
                $checkInMin = $att->check_in ? (Carbon::parse($att->check_in)->hour * 60 + Carbon::parse($att->check_in)->minute) : 0;
                $morningEndStr = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
                [$hEnd, $mEnd] = explode(':', $morningEndStr);
                if ($checkInMin <= ((int) $hEnd * 60 + (int) $mEnd)) {
                    $shiftName = 'Ca sáng ('.\App\Models\AttendanceSetting::get('morning_start_time', '08:00').')';
                } else {
                    $shiftName = 'Ca chiều ('.\App\Models\AttendanceSetting::get('afternoon_start_time', '13:30').')';
                }
            }

            $leaveNote = '';
            $hasApprovedLeave = false;
            if ($u) {
                $userLeaves = $approvedLeaves->where('user_id', $u->id)->filter(function ($l) use ($att) {
                    return Carbon::parse($l->start_date)->format('Y-m-d') <= $att->date && Carbon::parse($l->end_date)->format('Y-m-d') >= $att->date;
                });
                if ($userLeaves->count() > 0) {
                    $hasApprovedLeave = true;
                    $lReasons = $userLeaves->pluck('reason')->filter()->join('; ');
                    $leaveNote = 'Đã duyệt đơn giải trình: '.($lReasons ?: 'Đã duyệt');
                }
            }

            if ($att->note) {
                $leaveNote = $leaveNote ? ($leaveNote.' | Ghi chú: '.$att->note) : $att->note;
            }

            $sheet1->setCellValue('A'.$row, $stt++);
            $sheet1->setCellValue('B'.$row, $dateObj->format('d/m/Y'));
            $sheet1->setCellValue('C'.$row, $dayOfWeek);
            $sheet1->setCellValue('D'.$row, $u->code ?? '');
            $sheet1->setCellValue('E'.$row, $u->name ?? 'N/A');
            $sheet1->setCellValue('F'.$row, $violationType);
            $sheet1->setCellValue('G'.$row, $shiftName);
            $sheet1->setCellValue('H'.$row, $displayCheckIn);
            $sheet1->setCellValue('I'.$row, $displayCheckOut);
            $sheet1->setCellValue('J'.$row, $violationMinutes);
            $sheet1->setCellValue('K'.$row, $leaveNote);

            $sheet1->getStyle('A'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('B'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('C'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('D'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('F'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('H'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('I'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('J'.$row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('J'.$row)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFC00000'));

            if ($hasApprovedLeave) {
                // Bôi màu xanh lá cho dòng có đơn đề xuất được duyệt
                $sheet1->getStyle('A'.$row.':K'.$row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFD4EDDA');
                $sheet1->getStyle('K'.$row)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF155724'));
            }

            $row++;
        }

        $lastRow1 = max(4, $row - 1);
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCCCCCC'],
                ],
            ],
        ];
        if ($lastRow1 >= 4) {
            $sheet1->getStyle('A4:K'.$lastRow1)->applyFromArray($styleArray);
        }

        foreach (range('A', 'K') as $col) {
            $sheet1->getColumnDimension($col)->setAutoSize(true);
        }

        // SHEET 2: TỔNG HỢP THEO NHÂN VIÊN
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Tong_Hop_Nhan_Su');

        $sheet2->setCellValue('A1', 'TỔNG HỢP SỐ LẦN ĐI MUỘN / VỀ SỚM CỦA NHÂN SỰ THÁNG '.$month.'/'.$year);
        $sheet2->mergeCells('A1:G1');
        $sheet2->getStyle('A1')->getFont()->setBold(true)->setSize(15)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF990000'));
        $sheet2->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet2->setCellValue('A2', 'Thống kê tổng hợp số lần vi phạm có đơn được duyệt và chưa có đơn');
        $sheet2->mergeCells('A2:G2');
        $sheet2->getStyle('A2')->getFont()->setItalic(true)->setSize(11);
        $sheet2->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $s2Headers = ['STT', 'Mã NV', 'Họ và Tên', 'Tổng số vi phạm', 'Có đơn được duyệt', 'Không có đơn', 'Chi tiết các ngày vi phạm'];
        $s2Cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
        foreach ($s2Cols as $i => $col) {
            $cell = $col.'4';
            $sheet2->setCellValue($cell, $s2Headers[$i]);
            $sheet2->getStyle($cell)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
            $sheet2->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFC00000');
            $sheet2->getStyle($cell)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle($cell)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        }
        $sheet2->getRowDimension(4)->setRowHeight(26);

        $groupedByUser = $lateAttendances->groupBy('user_id');
        $r2 = 5;
        $stt2 = 1;
        foreach ($groupedByUser as $uid => $atts) {
            $u = $atts->first()->user;
            $approvedCount = 0;
            $unapprovedCount = 0;

            $richText = new \PhpOffice\PhpSpreadsheet\RichText\RichText();
            $index = 0;
            foreach ($atts as $a) {
                if ($index > 0) {
                    $richText->createText(', ');
                }

                $lateMins = $this->calculateLateMinutes($a);
                $earlyMins = $this->calculateEarlyMinutes($a);
                $isLate = ($a->status === 'late' || $lateMins > 0);
                $isEarly = ($a->status === 'early_leave' || $earlyMins > 0);

                if ($isLate && $isEarly) {
                    $cIn = $a->check_in ? Carbon::parse($a->check_in)->format('H:i') : '--:--';
                    $cOut = $a->check_out ? Carbon::parse($a->check_out)->format('H:i') : '--:--';
                    $timeStr = "Vào $cIn - Ra $cOut";
                } elseif ($isLate) {
                    $cIn = $a->check_in ? Carbon::parse($a->check_in)->format('H:i') : '--:--';
                    $timeStr = "Vào $cIn";
                } elseif ($isEarly) {
                    $cOut = $a->check_out ? Carbon::parse($a->check_out)->format('H:i') : '--:--';
                    $timeStr = "Ra $cOut";
                } else {
                    $timeStr = 'Vi phạm';
                }

                $isApproved = $approvedLeaves->where('user_id', $a->user_id)->filter(function ($l) use ($a) {
                    return Carbon::parse($l->start_date)->format('Y-m-d') <= $a->date && Carbon::parse($l->end_date)->format('Y-m-d') >= $a->date;
                })->count() > 0;

                $itemText = Carbon::parse($a->date)->format('d/m')." ($timeStr)";

                if ($isApproved) {
                    $approvedCount++;
                    // Chỗ nào có đơn thì cho chữ màu xanh lá nổi bật
                    $run = $richText->createTextRun($itemText);
                    $run->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF155724'));
                } else {
                    $unapprovedCount++;
                    $richText->createText($itemText);
                }

                $index++;
            }

            $sheet2->setCellValue('A'.$r2, $stt2++);
            $sheet2->setCellValue('B'.$r2, $u->code ?? '');
            $sheet2->setCellValue('C'.$r2, $u->name ?? 'N/A');
            $sheet2->setCellValue('D'.$r2, $atts->count());
            $sheet2->setCellValue('E'.$r2, $approvedCount);
            $sheet2->setCellValue('F'.$r2, $unapprovedCount);
            $sheet2->setCellValue('G'.$r2, $richText);

            $sheet2->getStyle('A'.$r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle('B'.$r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle('D'.$r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle('E'.$r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle('F'.$r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Cột 'Có đơn được duyệt' (E) bôi xanh lá nhạt
            if ($approvedCount > 0) {
                $sheet2->getStyle('E'.$r2)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF155724'));
                $sheet2->getStyle('E'.$r2)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFD4EDDA');
            }

            // Cột 'Không có đơn' (F) bôi đỏ nhạt
            if ($unapprovedCount > 0) {
                $sheet2->getStyle('F'.$r2)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF721C24'));
                $sheet2->getStyle('F'.$r2)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8D7DA');
            }

            // Nếu 100% lần vi phạm đều có đơn -> bôi cả dòng xanh lá nhạt
            if ($approvedCount > 0 && $unapprovedCount === 0) {
                $sheet2->getStyle('A'.$r2.':G'.$r2)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFD4EDDA');
            }

            $r2++;
        }

        $lastRow2 = max(4, $r2 - 1);
        if ($lastRow2 >= 4) {
            $sheet2->getStyle('A4:G'.$lastRow2)->applyFromArray($styleArray);
        }

        foreach (range('A', 'G') as $col) {
            $sheet2->getColumnDimension($col)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $fileName = 'Danh_Sach_Nhan_Su_Di_Muon_Ve_Som_Thang_'.sprintf('%02d', $month).'_'.$year.'.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.urlencode($fileName).'"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Tính số phút đi muộn thực tế của một bản ghi điểm danh
     */
    private function calculateLateMinutes($att)
    {
        if (! $att || ! $att->check_in) {
            return 0;
        }

        $checkIn = Carbon::parse($att->check_in);
        $dateStr = Carbon::parse($att->date)->format('Y-m-d');

        if ($att->workShift && $att->workShift->start_time) {
            $startTimeStr = $att->workShift->start_time;
            $tolerance = (int) ($att->workShift->late_tolerance_minutes ?? 0);
        } else {
            $checkInMin = $checkIn->hour * 60 + $checkIn->minute;
            $morningEndStr = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
            [$hEnd, $mEnd] = explode(':', $morningEndStr);
            $morningEndMin = (int) $hEnd * 60 + (int) $mEnd;

            if ($checkInMin <= $morningEndMin) {
                $startTimeStr = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
                $tolerance = (int) \App\Models\AttendanceSetting::get('morning_late_tolerance', '15');
            } else {
                $startTimeStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
                $tolerance = (int) \App\Models\AttendanceSetting::get('afternoon_late_tolerance', '15');
            }
        }

        $shiftStart = Carbon::parse($dateStr.' '.$startTimeStr);
        $deadline = $shiftStart->copy()->addMinutes($tolerance);

        if ($checkIn->gt($deadline)) {
            return (int) ceil($checkIn->diffInMinutes($shiftStart));
        }

        return 0;
    }

    /**
     * Tính số phút về sớm thực tế của một bản ghi điểm danh
     */
    private function calculateEarlyMinutes($att)
    {
        if (! $att || ! $att->check_out) {
            return 0;
        }

        $checkIn = $att->check_in ? Carbon::parse($att->check_in) : null;
        $checkOut = Carbon::parse($att->check_out);
        $dateStr = Carbon::parse($att->date)->format('Y-m-d');

        // 1. Nếu có ca làm việc cụ thể (WorkShift)
        if ($att->workShift && $att->workShift->end_time) {
            $shiftEnd = Carbon::parse($dateStr.' '.$att->workShift->end_time);
            if ($checkOut->lt($shiftEnd)) {
                return (int) ceil($checkOut->diffInMinutes($shiftEnd));
            }

            return 0;
        }

        // 2. Phân ca theo cài đặt hệ thống (Ca sáng 08:00-12:00, Ca chiều 13:30-17:30)
        $morningEndStr = \App\Models\AttendanceSetting::get('morning_end_time', '12:00');
        $afternoonStartStr = \App\Models\AttendanceSetting::get('afternoon_start_time', '13:30');
        $afternoonEndStr = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');

        $morningEnd = Carbon::parse($dateStr.' '.$morningEndStr);
        $afternoonStart = Carbon::parse($dateStr.' '.$afternoonStartStr);
        $afternoonEnd = Carbon::parse($dateStr.' '.$afternoonEndStr);

        // Xác định ca dựa trên giờ check-in
        $checkInSession = $checkIn ? $this->resolveSession($checkIn) : null;

        if ($checkInSession === 'morning') {
            // Check-in ca sáng
            if ($checkOut->gt($afternoonStart)) {
                // Có làm sang ca chiều -> So sánh với giờ hết ca chiều (17:30)
                if ($checkOut->lt($afternoonEnd)) {
                    return (int) ceil($checkOut->diffInMinutes($afternoonEnd));
                }

                return 0;
            } else {
                // Chỉ làm ca sáng (về xung quanh giờ nghỉ trưa) -> So sánh với giờ hết ca sáng (12:00)
                if ($checkOut->lt($morningEnd)) {
                    return (int) ceil($checkOut->diffInMinutes($morningEnd));
                }

                return 0;
            }
        } else {
            // Check-in ca chiều -> So sánh với giờ kết thúc ca chiều (17:30)
            if ($checkOut->lt($afternoonEnd)) {
                return (int) ceil($checkOut->diffInMinutes($afternoonEnd));
            }

            return 0;
        }
    }

    public function toggleTeachingRole(Request $request, \App\Models\Role $role)
    {
        $this->authorize('create_work_shift');
        $role->is_teaching = ! $role->is_teaching;
        $role->save();

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái giảng dạy cho chức vụ!');
    }

    private function syncBusinessTrip($lr)
    {
        $morningStart   = \App\Models\AttendanceSetting::get('morning_start_time', '08:00');
        $afternoonEnd   = \App\Models\AttendanceSetting::get('afternoon_end_time', '17:30');

        $start = Carbon::parse($lr->start_date);
        $end   = Carbon::parse($lr->end_date);

        $day = $start->copy()->startOfDay();
        $lastDay = $end->copy()->startOfDay();

        while ($day->lte($lastDay)) {
            $dateStr = $day->format('Y-m-d');
            
            $dayStart = $day->copy()->setTimeFromTimeString($morningStart);
            $dayEnd = $day->copy()->setTimeFromTimeString($afternoonEnd);
            
            if ($day->isSameDay($start)) {
                $checkIn = $start;
            } else {
                $checkIn = $dayStart;
            }
            
            if ($day->isSameDay($end)) {
                $checkOut = $end;
            } else {
                $checkOut = $dayEnd;
            }

            $attendance = Attendance::where('user_id', $lr->user_id)
                ->where('date', $dateStr)
                ->first();

            if ($attendance) {
                // Đã có bản ghi chấm công: cập nhật thời gian, giữ nguyên các cột khác (bao gồm ảnh)
                $attendance->update([
                    'check_in'  => $checkIn,
                    'check_out' => $checkOut,
                    'status'    => 'present',
                    'note'      => 'Đi công tác: ' . ($lr->reason ?? 'Đã duyệt'),
                ]);
            } else {
                // Chưa có bản ghi chấm công: thêm mới
                $attendance = Attendance::create([
                    'user_id'   => $lr->user_id,
                    'date'      => $dateStr,
                    'check_in'  => $checkIn,
                    'check_out' => $checkOut,
                    'status'    => 'present',
                    'note'      => 'Đi công tác: ' . ($lr->reason ?? 'Đã duyệt'),
                ]);
            }

            $this->updatePayrollDays($attendance);

            $day->addDay();
        }
    }

    public function syncBusinessTripFromProposal($lr)
    {
        $this->syncBusinessTrip($lr);
    }

    private function deleteBusinessTrip($lr)
    {
        $start = Carbon::parse($lr->start_date);
        $end   = Carbon::parse($lr->end_date);

        $day = $start->copy()->startOfDay();
        $lastDay = $end->copy()->startOfDay();

        while ($day->lte($lastDay)) {
            $dateStr = $day->format('Y-m-d');
            
            $attendance = Attendance::where('user_id', $lr->user_id)
                ->whereDate('date', $dateStr)
                ->first();

            if ($attendance) {
                $hasImage = !empty($attendance->image_check_in) || !empty($attendance->image_check_out);
                if ($hasImage) {
                    // Có hình ảnh chấm công: giữ lại và đổi note thành 'Hủy đi công tác'
                    $attendance->update([
                        'note' => 'Hủy đi công tác',
                    ]);
                    $this->updatePayrollDays($attendance);
                } else {
                    // Không có ảnh: tiến hành xóa
                    $dummy = clone $attendance;
                    $attendance->delete();
                    $this->updatePayrollDays($dummy);
                }
            }

            $day->addDay();
        }
    }

    public function deleteBusinessTripFromProposal($lr)
    {
        $this->deleteBusinessTrip($lr);
    }

    public function storeDeptShiftProposal(Request $request)
    {
        $user = auth()->user();

        // 1. Check permission
        $managedDeptIds = \App\Models\Department::where('manager_id', $user->id)->where('is_active', 1)->pluck('id')->toArray();
        $managedDeptIds = array_values(array_unique($managedDeptIds));
        
        $isDeptManager = $user->isAdmin() || !empty($managedDeptIds);

        if (!$isDeptManager) {
            abort(403, 'Bạn không có quyền thực hiện chức năng này.');
        }

        // 2. Validate
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'days' => 'required|array|min:1',
            'days.*' => 'integer|between:0,6',
            'times' => 'required|array',
            'times.*.start' => 'required|date_format:H:i',
            'times.*.end' => 'required|date_format:H:i',
            'reason' => 'nullable|string',
        ]);

        $userIds = $request->user_ids;
        $days = $request->days;
        $times = $request->times;
        $reason = $request->reason;

        // Get names of selected users
        $users = User::whereIn('id', $userIds)->get();
        $userNames = $users->pluck('name')->toArray();

        // Map day names in Vietnamese
        $dayNames = [
            0 => 'Chủ nhật',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
        ];

        // 3. Build human readable text and JSON metadata
        $schedules = [];
        $scheduleText = "";
        foreach ($days as $day) {
            $day = intval($day);
            $start = $times[$day]['start'] ?? '08:00';
            $end = $times[$day]['end'] ?? '17:30';
            
            $schedules[] = [
                'day_of_week' => $day,
                'start_time' => $start,
                'end_time' => $end,
            ];

            $scheduleText .= "- " . $dayNames[$day] . ": " . $start . " → " . $end . "\n";
        }

        $proposalTitle = "Đề xuất tăng ca phòng ban - " . $user->name;
        $humanText = "DANH SÁCH NHÂN SỰ ĐỀ XUẤT TĂNG CA:\n" 
            . implode("\n", array_map(fn($name) => "- " . $name, $userNames)) . "\n\n"
            . "KHOẢNG THỜI GIAN ĐỀ XUẤT:\n"
            . "Từ ngày: " . Carbon::parse($request->start_date)->format('d/m/Y') . " - Đến ngày: " . Carbon::parse($request->end_date)->format('d/m/Y') . "\n\n"
            . "LỊCH PHÂN CA LÀM THÊM (TĂNG CA):\n"
            . $scheduleText . "\n"
            . "LÝ DO ĐỀ XUẤT:\n"
            . ($reason ?? 'Không có');

        $metadata = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'users' => $userIds,
            'schedules' => $schedules,
            'reason' => $reason,
        ];

        $proposalContent = $humanText . "\n\n---JSON_DATA---\n" . json_encode($metadata);

        // 4. Create Proposal
        $proposal = \App\Models\Proposal::create([
            'title'    => $proposalTitle,
            'category' => 'Đề xuất tăng ca phòng ban',
            'content'  => $proposalContent,
            'user_id'  => $user->id,
            'priority' => \App\Enums\ProposalPriority::Normal->value,
            'status'   => 'pending',
        ]);

        // 5. Setup approval steps
        $currentStepLevel = 1;
        $managerId = $user->user_id;

        // Step 1: Lấy theo cấu hình Bước 1 của 'dept_overtime'
        $step1Approvers = $this->getConfiguredApproverIds('dept_overtime', 1);
        if (!empty($step1Approvers)) {
            $step1 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Người duyệt bước 1',
                'approval_type' => 'or',
                'status'        => 'pending',
            ]);
            foreach ($step1Approvers as $uid) {
                $step1->approvals()->create([
                    'user_id' => $uid,
                    'status'  => 'pending',
                ]);
            }
            $currentStepLevel++;
        } elseif ($managerId && \App\Models\User::where('id', $managerId)->exists()) {
            // Nếu cấu hình Bước 1 trống -> Dùng Cấp trên trực tiếp nếu có
            $step1 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Cấp trên trực tiếp duyệt',
                'approval_type' => 'or',
                'status'        => 'pending',
            ]);
            $step1->approvals()->create([
                'user_id' => $managerId,
                'status'  => 'pending',
            ]);
            $currentStepLevel++;
        }

        // Step 2 & 3: Configure according to 'dept_overtime' settings
        $step2Approvers = $this->getConfiguredApproverIds('dept_overtime', 2);
        if (!empty($step2Approvers)) {
            $step2 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Người duyệt bước 2',
                'approval_type' => 'or',
                'status'        => 'pending',
            ]);
            foreach ($step2Approvers as $uid) {
                $step2->approvals()->create([
                    'user_id' => $uid,
                    'status'  => 'pending',
                ]);
            }
            $currentStepLevel++;
        }

        $step3Approvers = $this->getConfiguredApproverIds('dept_overtime', 3);
        if (!empty($step3Approvers)) {
            $step3 = $proposal->steps()->create([
                'step_level'    => $currentStepLevel,
                'name'          => 'Người duyệt bước 3',
                'approval_type' => 'or',
                'status'        => 'pending',
            ]);
            foreach ($step3Approvers as $uid) {
                $step3->approvals()->create([
                    'user_id' => $uid,
                    'status'  => 'pending',
                ]);
            }
            $currentStepLevel++;
        }

        // Fallback: If no steps were configured, route to Admin users
        if ($currentStepLevel === 1) {
            $admins = User::where('is_active', 1)->get()->filter(fn($u) => $u->isAdmin());
            if ($admins->isNotEmpty()) {
                $step1 = $proposal->steps()->create([
                    'step_level'    => 1,
                    'name'          => 'Ban Giám Đốc duyệt',
                    'approval_type' => 'or',
                    'status'        => 'pending',
                ]);
                foreach ($admins as $admin) {
                    $step1->approvals()->create([
                        'user_id' => $admin->id,
                        'status'  => 'pending',
                    ]);
                }
            }
        }

        // 6. Send notification for first step
        $firstStep = $proposal->steps()->where('step_level', 1)->first();
        if ($firstStep && $firstStep->approvals->isNotEmpty()) {
            $approverIds = $firstStep->approvals->pluck('user_id')->map(fn($id) => (string)$id)->toArray();
            $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
            \App\Models\News::create([
                'title' => 'Bạn có một đề xuất tăng ca phòng ban mới cần duyệt từ ' . $user->name,
                'content' => 'Trưởng phòng **' . $user->name . '** vừa gửi đề xuất tăng ca phòng ban mới.' . $link,
                'recipient_type' => 'user',
                'recipient_ids' => $approverIds,
                'created_by' => $user->id,
            ]);
        }

        return redirect()->back()->with('success', 'Đã gửi đề xuất tăng ca phòng ban thành công!');
    }

    public function syncDeptShiftFromProposal($proposal)
    {
        $parts = explode("\n\n---JSON_DATA---\n", $proposal->content);
        if (count($parts) < 2) {
            return;
        }

        $data = json_decode($parts[1], true);
        if (!$data || empty($data['users']) || empty($data['schedules']) || empty($data['start_date']) || empty($data['end_date'])) {
            return;
        }

        $userIds = $data['users'];
        $schedules = $data['schedules'];
        $schedulesByDay = collect($schedules)->keyBy('day_of_week');

        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->startOfDay();

        $day = $start->copy();
        while ($day->lte($end)) {
            $dayOfWeek = $day->dayOfWeek; // 0=Sunday, 1=Monday, ..., 6=Saturday
            if ($schedulesByDay->has($dayOfWeek)) {
                $sched = $schedulesByDay->get($dayOfWeek);
                $dateStr = $day->format('Y-m-d');
                $startTime = $sched['start_time'];
                $endTime = $sched['end_time'];

                $startDt = Carbon::parse($dateStr . ' ' . $startTime);
                $endDt = Carbon::parse($dateStr . ' ' . $endTime);
                $diffMins = $startDt->diffInMinutes($endDt);
                $totalDays = round($diffMins / 60 / 8, 2);

                foreach ($userIds as $userId) {
                    $lr = \App\Models\LeaveRequest::create([
                        'user_id' => $userId,
                        'type' => 'overtime',
                        'start_date' => $startDt,
                        'end_date' => $endDt,
                        'total_days' => $totalDays,
                        'reason' => 'Tăng ca phòng ban (Đề xuất đã duyệt): ' . ($data['reason'] ?? 'Không có lý do'),
                        'status' => 'approved',
                        'proposal_id' => $proposal->id,
                        'manager_id' => $proposal->user_id,
                        'approver_name' => 'Hệ thống',
                    ]);

                    $this->syncOvertimeToPayroll($lr);
                }
            }
            $day->addDay();
        }
    }
}


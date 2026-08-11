<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaborController extends Controller
{
    public function profile()
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            return redirect()->route('login-labor');
        }
        $worker = \App\Models\Worker::find($workerId);
        return view('labor.profile.index', compact('worker'));
    }

    public function profileEdit()
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            return redirect()->route('login-labor');
        }
        $worker = \App\Models\Worker::find($workerId);
        return view('labor.profile.edit', compact('worker'));
    }

    public function profileUpdate(Request $request)
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            return redirect()->route('login-labor');
        }
        $worker = \App\Models\Worker::find($workerId);

        if (!$worker) {
            return back()->with('error', 'Không tìm thấy thông tin hồ sơ.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'gender' => 'required|in:Nam,Nữ,Khác',
            'cccd' => 'required|string|max:20',
            'onboarding_date' => 'nullable|date',
        ]);

        $worker->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'gender' => $request->gender,
            'onboarding_date' => $request->onboarding_date,
        ]);

        return redirect()->route('labor.profile')->with('success', 'Cập nhật hồ sơ thành công.');
    }

    public function reward()
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            return redirect()->route('login-labor');
        }
        $worker = \App\Models\Worker::find($workerId);

        // Get salaries from job_posting_salaries based on worker's job_posting_id
        $salaries = [];
        if ($worker->job_posting_id) {
            $salaries = \App\Models\JobPostingSalary::where('job_posting_id', $worker->job_posting_id)->get();
        }

        // Get approved transactions (phiếu chi) for this worker
        $transactions = $worker->transactions()->where('status', 'approved')->latest('transaction_date')->get();

        return view('labor.reward', compact('worker', 'salaries', 'transactions'));
    }

    public function attendance()
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            return redirect()->route('login-labor');
        }
        $worker = \App\Models\Worker::find($workerId);

        // Get current month from request or use current date
        $month = request('month', now()->month);
        $year = request('year', now()->year);
        $currentMonth = \Carbon\Carbon::create($year, $month, 1);

        // Get attendances for the current month
        $attendances = \App\Models\LaborAttendance::with('attendanceLocation')
            ->where('worker_id', $workerId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        // Get active check-in globally for this worker (for night shifts or pending checkouts)
        $activeAttendance = \App\Models\LaborAttendance::with('attendanceLocation')
            ->where('worker_id', $workerId)
            ->whereNull('check_out')
            ->first();

        // Get allowed locations
        $locations = \App\Models\AttendanceLocation::orderBy('name')->get();

        // Get attendance settings
        $attendanceSettings = [
            'morning_start_time'      => config('work_shifts_labor.morning_start_time', '08:00'),
            'morning_late_tolerance'  => config('work_shifts_labor.morning_late_tolerance', 15),
            'morning_end_time'        => config('work_shifts_labor.morning_end_time', '12:00'),
            'afternoon_start_time'    => config('work_shifts_labor.afternoon_start_time', '13:30'),
            'afternoon_late_tolerance'=> config('work_shifts_labor.afternoon_late_tolerance', 15),
            'afternoon_end_time'      => config('work_shifts_labor.afternoon_end_time', '17:30'),
        ];

        try {
            $dbSettings = \Illuminate\Support\Facades\DB::table('settings')
                ->where('group', 'work_shifts_labor')
                ->pluck('value', 'key')
                ->toArray();
            if (!empty($dbSettings)) {
                $attendanceSettings = array_merge($attendanceSettings, $dbSettings);
            }
        } catch (\Exception $e) {
            // settings table may not exist yet
        }

        // Calculate milestone notification messages
        $milestoneNotifications = [];
        if ($worker && $worker->job_posting_id) {
            $rawAccumulatedCong = \App\Console\Commands\CheckLaborAttendanceThresholds::getWorkerAccumulatedCong($workerId);
            $accumulatedCong = ceil($rawAccumulatedCong);
            $configs = \App\Models\JobPostingNotificationConfig::where('job_posting_id', $worker->job_posting_id)
                ->orderBy('required_days', 'asc')
                ->get();
            
            foreach ($configs as $config) {
                if ($accumulatedCong < $config->required_days) {
                    $daysNeeded = ceil($config->required_days) - $accumulatedCong;
                    $daysNeededFormatted = (int)$daysNeeded;
                    $targetDaysFormatted = (int)ceil($config->required_days);
                    $milestoneNotifications[] = "Bạn cần đi làm thêm {$daysNeededFormatted} ngày nữa để đạt được mốc thưởng {$targetDaysFormatted} ngày làm. Hãy cố gắng đi làm để nhận thưởng!";
                }
            }
        }

        return view('labor.attendance', compact('worker', 'attendances', 'currentMonth', 'locations', 'attendanceSettings', 'activeAttendance', 'milestoneNotifications'));
    }

    public function attendanceCheckIn(Request $request)
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            if ($request->wantsJson() || $request->has('image')) {
                return response()->json(['success' => false, 'message' => 'Phiên đăng nhập đã hết hạn.'], 401);
            }
            return redirect()->route('login-labor');
        }

        $request->validate([
            'date' => 'required|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'attendance_location_id' => 'nullable|exists:attendance_locations,id',
            'image' => 'nullable|string',
        ]);

        // Check if there is any active check-in globally
        $existing = \App\Models\LaborAttendance::where('worker_id', $workerId)
            ->whereNull('check_out')
            ->first();

        if ($existing) {
            if ($request->wantsJson() || $request->has('image')) {
                return response()->json(['success' => false, 'message' => 'Bạn đang có một phiên làm việc chưa Check-out!'], 400);
            }
            return redirect()->back()->with('error', 'Bạn đang có một phiên làm việc chưa Check-out. Vui lòng Check-out trước khi Check-in mới!');
        }

        // Get settings to compute status (fallback)
        $settings = [
            'morning_start_time'      => config('work_shifts_labor.morning_start_time', '08:00'),
            'morning_late_tolerance'  => config('work_shifts_labor.morning_late_tolerance', 15),
            'morning_end_time'        => config('work_shifts_labor.morning_end_time', '12:00'),
            'afternoon_start_time'    => config('work_shifts_labor.afternoon_start_time', '13:30'),
            'afternoon_late_tolerance'=> config('work_shifts_labor.afternoon_late_tolerance', 15),
            'afternoon_end_time'      => config('work_shifts_labor.afternoon_end_time', '17:30'),
        ];
        try {
            $dbSettings = \Illuminate\Support\Facades\DB::table('settings')
                ->where('group', 'work_shifts_labor')
                ->pluck('value', 'key')
                ->toArray();
            if (!empty($dbSettings)) {
                $settings = array_merge($settings, $dbSettings);
            }
        } catch (\Exception $e) {}

        // Resolve work shift assignment for labor
        $dayOfWeek = \Carbon\Carbon::parse($request->date)->dayOfWeek;
        $assignment = \Illuminate\Support\Facades\DB::table('work_shift_labor')
            ->where('worker_id', $workerId)
            ->where('day_of_week', $dayOfWeek)
            ->first();
        $workShiftLaborId = $assignment ? $assignment->work_shifts_labor_id : null;

        $now = now();
        $status = 'on_time';

        if ($workShiftLaborId) {
            $shift = \App\Models\WorkShiftLabor::find($workShiftLaborId);
            if ($shift) {
                // Calculate target start time on the check-in date
                $shiftStart = \Carbon\Carbon::parse($request->date)->setTimeFromTimeString($shift->start_time);
                $tolerance = $shift->late_tolerance_minutes ?? 0;
                $deadline = $shiftStart->copy()->addMinutes($tolerance);

                if ($now->gt($deadline)) {
                    $status = 'late';
                } else {
                    $status = 'on_time';
                }
            }
        } else {
            $status = $this->resolveCheckInStatus($now, $settings);
        }

        // Handle Image if present
        $imagePath = null;
        if ($request->filled('image')) {
            $imageData = $request->image;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = base64_decode($imageData);
                $imageName = 'labor_att_in_' . $workerId . '_' . time() . '.jpg';
                $imagePath = 'attendance/' . $imageName;
                \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, $imageData);
            }
        }

        \App\Models\LaborAttendance::create([
            'worker_id' => $workerId,
            'date' => $request->date,
            'check_in' => $now,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'attendance_location_id' => $request->attendance_location_id,
            'work_shift_labor_id' => $workShiftLaborId,
            'status' => $status,
            'image_check_in' => $imagePath,
        ]);

        if ($request->wantsJson() || $request->has('image')) {
            return response()->json(['success' => true, 'message' => 'Check-in thành công!']);
        }

        return redirect()->back()->with('success', 'Check-in thành công!');
    }

    public function attendanceCheckOut(Request $request)
    {
        $workerId = session('labor_worker_id');
        if (!$workerId) {
            if ($request->wantsJson() || $request->has('image')) {
                return response()->json(['success' => false, 'message' => 'Phiên đăng nhập đã hết hạn.'], 401);
            }
            return redirect()->route('login-labor');
        }

        $request->validate([
            'attendance_id' => 'nullable|exists:labor_attendances,id',
            'image' => 'nullable|string',
        ]);

        $attendance = null;
        if ($request->filled('attendance_id')) {
            $attendance = \App\Models\LaborAttendance::where('id', $request->attendance_id)
                ->where('worker_id', $workerId)
                ->first();
        } else {
            // Find latest active check-in
            $attendance = \App\Models\LaborAttendance::where('worker_id', $workerId)
                ->whereNull('check_out')
                ->latest('check_in')
                ->first();
        }

        if (!$attendance) {
            if ($request->wantsJson() || $request->has('image')) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy phiên làm việc đang mở.'], 400);
            }
            return redirect()->back()->with('error', 'Không tìm thấy phiên làm việc đang mở.');
        }

        // Get settings to compute early leave status
        $settings = [
            'morning_start_time'      => config('work_shifts_labor.morning_start_time', '08:00'),
            'morning_late_tolerance'  => config('work_shifts_labor.morning_late_tolerance', 15),
            'morning_end_time'        => config('work_shifts_labor.morning_end_time', '12:00'),
            'afternoon_start_time'    => config('work_shifts_labor.afternoon_start_time', '13:30'),
            'afternoon_late_tolerance'=> config('work_shifts_labor.afternoon_late_tolerance', 15),
            'afternoon_end_time'      => config('work_shifts_labor.afternoon_end_time', '17:30'),
        ];
        try {
            $dbSettings = \Illuminate\Support\Facades\DB::table('settings')
                ->where('group', 'work_shifts_labor')
                ->pluck('value', 'key')
                ->toArray();
            if (!empty($dbSettings)) {
                $settings = array_merge($settings, $dbSettings);
            }
        } catch (\Exception $e) {}

        $now = now();
        $status = $attendance->status; // Default: keep the check-in status

        if ($attendance->work_shift_labor_id) {
            $shift = \App\Models\WorkShiftLabor::find($attendance->work_shift_labor_id);
            if ($shift) {
                // Determine scheduled end time. The date of the shift is $attendance->date.
                $shiftDate = \Carbon\Carbon::parse($attendance->date);
                $scheduledEnd = $shiftDate->copy()->setTimeFromTimeString($shift->end_time);
                
                // If shift spans midnight (start_time > end_time)
                if (\Carbon\Carbon::parse($shift->end_time)->lt(\Carbon\Carbon::parse($shift->start_time))) {
                    $scheduledEnd->addDay();
                }

                $tolerance = $shift->early_leave_tolerance_minutes ?? 0;
                $deadline = $scheduledEnd->copy()->subMinutes($tolerance);

                if ($now->lt($deadline)) {
                    $status = 'early_leave';
                }
            }
        } else {
            $status = $this->resolveCheckOutStatus($now, $attendance->status, $settings);
        }

        // Handle Image if present
        $imagePath = null;
        if ($request->filled('image')) {
            $imageData = $request->image;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = base64_decode($imageData);
                $imageName = 'labor_att_out_' . $workerId . '_' . time() . '.jpg';
                $imagePath = 'attendance/' . $imageName;
                \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, $imageData);
            }
        }

        $updateData = [
            'check_out' => $now,
            'status' => $status,
        ];
        if ($imagePath) {
            $updateData['image_check_out'] = $imagePath;
        }

        $attendance->update($updateData);

        // Immediately check and trigger notifications for this worker!
        try {
            \App\Console\Commands\CheckLaborAttendanceThresholds::checkWorkerThresholds($workerId);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Lỗi khi kiểm tra mốc công sau check-out: ' . $e->getMessage());
        }

        if ($request->wantsJson() || $request->has('image')) {
            return response()->json(['success' => true, 'message' => 'Check-out thành công!']);
        }

        return redirect()->back()->with('success', 'Check-out thành công!');
    }

    private function resolveCheckInStatus(\Carbon\Carbon $checkInTime, array $settings): string
    {
        if ($checkInTime->hour >= 17) {
            return 'on_time';
        }

        $morningEndStr = $settings['morning_end_time'] ?? '12:00';
        [$h, $m] = explode(':', $morningEndStr);
        $morningEndMin = (int) $h * 60 + (int) $m;
        $checkInMin = $checkInTime->hour * 60 + $checkInTime->minute;

        $session = $checkInMin <= $morningEndMin ? 'morning' : 'afternoon';

        if ($session === 'morning') {
            $startStr = $settings['morning_start_time'] ?? '08:00';
            $toleranceM = (int) ($settings['morning_late_tolerance'] ?? 15);
        } else {
            $startStr = $settings['afternoon_start_time'] ?? '13:30';
            $toleranceM = (int) ($settings['afternoon_late_tolerance'] ?? 15);
        }

        [$h, $m] = explode(':', $startStr);
        $deadlineMin = (int) $h * 60 + (int) $m + $toleranceM;

        return $checkInMin > $deadlineMin ? 'late' : 'on_time';
    }

    private function resolveCheckOutStatus(\Carbon\Carbon $checkOutTime, string $currentStatus, array $settings): string
    {
        $endStr = $settings['afternoon_end_time'] ?? '17:30';
        [$h, $m] = explode(':', $endStr);
        $endMin = (int) $h * 60 + (int) $m;
        $checkOutMin = $checkOutTime->hour * 60 + $checkOutTime->minute;

        if ($checkOutMin < $endMin) {
            return 'early_leave';
        }
        return $currentStatus;
    }

    public function publicProgram()
    {
        $studyAbroadCategoryId = \App\Models\SiteSetting::get('labor_study_abroad_category');
        $exportCategoryId = \App\Models\SiteSetting::get('labor_export_category');

        $collectDescendantIds = function (int $parentId) use (&$collectDescendantIds): array {
            $ids = [$parentId];
            $children = \App\Models\PostCategory::where('parent_id', $parentId)->pluck('id');
            foreach ($children as $childId) {
                $ids = array_merge($ids, $collectDescendantIds($childId));
            }
            return $ids;
        };

        // Query Study Abroad posts
        $studyAbroadPosts = collect();
        if ($studyAbroadCategoryId) {
            $studyAbroadIds = $collectDescendantIds((int) $studyAbroadCategoryId);
            $studyAbroadPosts = \App\Models\Post::with('blocks')
                ->where('status', 'published')
                ->whereIn('category_id', $studyAbroadIds)
                ->latest()
                ->get();
        }

        // Query Export posts
        $exportPosts = collect();
        if ($exportCategoryId) {
            $exportIds = $collectDescendantIds((int) $exportCategoryId);
            $exportPosts = \App\Models\Post::with('blocks')
                ->where('status', 'published')
                ->whereIn('category_id', $exportIds)
                ->latest()
                ->get();
        }

        // Get global header/footer settings
        $defaultHeaderContent = [
            'logo' => '',
            'logo_text' => config('app.name', 'KBTECH'),
            'logo_link' => '/',
            'buttons' => [],
            'navsub_buttons' => [],
            'navsub_groups' => [],
            'navsub_bg_color' => '',
            'navsub_height' => '',
            'navsub_font_size' => '',
            'bg_color' => '#ffffff',
            'text_color' => '#000000',
            'font_family' => 'inherit',
            'full_width' => false,
        ];

        $defaultFooterContent = [
            'logo_url' => '',
            'about_text' => config('app.name', 'KBTECH') . ' - Landing page builder',
            'copyright' => 'Copyright © ' . now()->year . ' ' . config('app.name', 'KBTECH'),
            'columns' => [],
            'socials' => [],
            'bg_color' => '#2D3748',
            'text_color' => '#ffffff',
            'full_width' => false,
        ];

        $globalHeaderRaw = \App\Models\SiteSetting::get('global_header_content');
        $globalHeaderContent = is_string($globalHeaderRaw) ? json_decode($globalHeaderRaw, true) : null;
        if (!is_array($globalHeaderContent)) $globalHeaderContent = [];
        $globalHeaderContent = array_merge($defaultHeaderContent, $globalHeaderContent);

        $globalFooterRaw = \App\Models\SiteSetting::get('global_footer_content');
        $globalFooterContent = is_string($globalFooterRaw) ? json_decode($globalFooterRaw, true) : null;
        if (!is_array($globalFooterContent)) $globalFooterContent = [];
        $globalFooterContent = array_merge($defaultFooterContent, $globalFooterContent);

        $marqueeText = \App\Models\SiteSetting::get('labor_program_marquee_text');
        if (is_null($marqueeText)) {
            $marqueeText = 'Chào mừng bạn đến với Cổng thông tin Chương trình của KBTECH! Khám phá ngay các cơ hội du học Nhật Bản, Hàn Quốc, Đài Loan và hàng ngàn vị trí xuất khẩu lao động, kỹ sư chất lượng cao thu nhập hấp dẫn! Chúc bạn tìm được cơ hội phát triển bản thân lý tưởng nhất!';
        }

        return view('labor.program', compact(
            'studyAbroadPosts',
            'exportPosts',
            'globalHeaderContent',
            'globalFooterContent',
            'marqueeText'
        ));
    }
}

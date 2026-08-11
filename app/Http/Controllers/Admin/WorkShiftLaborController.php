<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkShiftLabor;
use App\Models\Worker;
use App\Models\LaborAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WorkShiftLaborController extends Controller
{
    /**
     * Display the main page with tabs (ca làm + cài đặt giờ).
     */
    public function index(Request $request)
    {
        $shifts = WorkShiftLabor::orderBy('start_time')->get();

        $attendanceSettings = [
            'morning_start_time'      => config('work_shifts_labor.morning_start_time', '08:00'),
            'morning_late_tolerance'  => config('work_shifts_labor.morning_late_tolerance', 15),
            'morning_end_time'        => config('work_shifts_labor.morning_end_time', '12:00'),
            'afternoon_start_time'    => config('work_shifts_labor.afternoon_start_time', '13:30'),
            'afternoon_late_tolerance'=> config('work_shifts_labor.afternoon_late_tolerance', 15),
            'afternoon_end_time'      => config('work_shifts_labor.afternoon_end_time', '17:30'),
        ];

        // Try to load from DB settings table if available
        try {
            $dbSettings = DB::table('settings')
                ->where('group', 'work_shifts_labor')
                ->pluck('value', 'key')
                ->toArray();
            if (!empty($dbSettings)) {
                $attendanceSettings = array_merge($attendanceSettings, $dbSettings);
            }
        } catch (\Exception $e) {
            // settings table may not exist yet
        }

        // Timesheet calculations
        $selectedMonth = $request->integer('month', (int)date('m'));
        $selectedYear = $request->integer('year', (int)date('Y'));

        // Days in selected month
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $selectedMonth, $selectedYear);
        $monthDays = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $monthDays[] = Carbon::create($selectedYear, $selectedMonth, $d);
        }

        $workerId = $request->input('worker_id');
        $workersQuery = Worker::where('status', 'Đang làm');
        if ($workerId) {
            $workersQuery->where('id', $workerId);
        }
        $workers = $workersQuery->orderBy('name')->get();
        
        $attendances = LaborAttendance::with('workShiftLabor')
            ->whereYear('date', $selectedYear)
            ->whereMonth('date', $selectedMonth)
            ->get()
            ->groupBy('worker_id');

        $timesheetData = [];

        foreach ($workers as $worker) {
            $workerAttends = $attendances->get($worker->id) ?? collect();
            
            $daysData = [];
            $totalHours = 0;
            $totalCappedHours = 0;
            $hasLate = false;
            $hasUnder8 = false;
            $workDates = [];

            foreach ($monthDays as $day) {
                $dateStr = $day->format('Y-m-d');
                $att = $workerAttends->first(fn($a) => $a->date && $a->date->format('Y-m-d') === $dateStr);
                
                $hours = 0;
                $isLate = false;
                $isAbsent = true;

                if ($att && $att->check_in && $att->status !== 'absent') {
                    $isAbsent = false;
                    $isLate = ($att->status === 'late');
                    if ($att->check_out) {
                        $hours = abs($att->check_out->diffInMinutes($att->check_in) / 60);
                    }
                    $totalHours += $hours;
                    $totalCappedHours += min(8, $hours);
                    $workDates[] = $dateStr;

                    if ($isLate) {
                        $hasLate = true;
                    }
                    if ($hours > 0 && $hours < 8) {
                        $hasUnder8 = true;
                    }
                }

                $daysData[$dateStr] = [
                    'hours' => $hours,
                    'is_late' => $isLate,
                    'is_absent' => $isAbsent,
                    'record' => $att,
                ];
            }

            // Gap calculation
            $hasGap = false;
            if (!empty($workDates)) {
                sort($workDates);
                $firstWorkDate = Carbon::parse($workDates[0]);
                $lastWorkDate = Carbon::parse(end($workDates));

                $current = clone $firstWorkDate;
                while ($current->lte($lastWorkDate)) {
                    if (!$current->isSunday()) {
                        $currStr = $current->format('Y-m-d');
                        if (!in_array($currStr, $workDates)) {
                            $hasGap = true;
                            break;
                        }
                    }
                    $current->addDay();
                }
            }

            $conclusions = [];
            if ($hasLate) {
                $conclusions[] = 'Có đi muộn';
            }
            if ($hasUnder8) {
                $conclusions[] = 'Không đủ 8 tiếng';
            }
            if ($hasGap) {
                $conclusions[] = 'Không liên tục';
            }

            if (empty($conclusions)) {
                if (!empty($workDates)) {
                    $conclusion = 'Đạt chuẩn';
                } else {
                    $conclusion = 'Không đi làm';
                }
            } else {
                $conclusion = implode(', ', $conclusions);
            }

            $timesheetData[] = [
                'worker' => $worker,
                'days' => $daysData,
                'total_hours' => $totalHours,
                'total_cong' => $totalCappedHours / 8,
                'conclusion' => $conclusion,
            ];
        }

        return view('admin.work_shifts_labor.index', compact(
            'shifts',
            'attendanceSettings',
            'selectedMonth',
            'selectedYear',
            'monthDays',
            'timesheetData'
        ));
    }

    /**
     * Store a new shift.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                           => 'required|string|max:255',
            'start_time'                     => 'required|date_format:H:i',
            'end_time'                       => 'required|date_format:H:i',
            'early_leave_tolerance_minutes'  => 'nullable|integer|min:0',
            'late_tolerance_minutes'         => 'nullable|integer|min:0',
            'is_overtime'                    => 'boolean',
            'is_active'                      => 'boolean',
        ]);

        $data['is_overtime'] = $request->boolean('is_overtime');
        $data['is_active']   = $request->boolean('is_active', true);

        WorkShiftLabor::create($data);

        return redirect()->route('admin.work-shifts-labor.index', ['tab' => 'shifts'])
            ->with('success', 'Đã thêm ca làm mới.');
    }

    /**
     * Update an existing shift.
     */
    public function update(Request $request, WorkShiftLabor $workShiftsLabor)
    {
        $data = $request->validate([
            'name'                           => 'required|string|max:255',
            'start_time'                     => 'required|date_format:H:i',
            'end_time'                       => 'required|date_format:H:i',
            'early_leave_tolerance_minutes'  => 'nullable|integer|min:0',
            'late_tolerance_minutes'         => 'nullable|integer|min:0',
            'is_overtime'                    => 'boolean',
            'is_active'                      => 'boolean',
        ]);

        $data['is_overtime'] = $request->boolean('is_overtime');
        $data['is_active']   = $request->boolean('is_active', true);

        $workShiftsLabor->update($data);

        return redirect()->route('admin.work-shifts-labor.index', ['tab' => 'shifts'])
            ->with('success', 'Đã cập nhật ca làm.');
    }

    /**
     * Delete a shift.
     */
    public function destroy(WorkShiftLabor $workShiftsLabor)
    {
        $workShiftsLabor->delete();

        return redirect()->route('admin.work-shifts-labor.index', ['tab' => 'shifts'])
            ->with('success', 'Đã xóa ca làm.');
    }

    /**
     * Save attendance time settings.
     */
    public function saveAttendanceSettings(Request $request)
    {
        $data = $request->validate([
            'morning_start_time'       => 'required|date_format:H:i',
            'morning_late_tolerance'   => 'required|integer|min:0|max:120',
            'morning_end_time'         => 'required|date_format:H:i',
            'afternoon_start_time'     => 'required|date_format:H:i',
            'afternoon_late_tolerance' => 'required|integer|min:0|max:120',
            'afternoon_end_time'       => 'required|date_format:H:i',
        ]);

        try {
            foreach ($data as $key => $value) {
                DB::table('settings')->updateOrInsert(
                    ['group' => 'work_shifts_labor', 'key' => $key],
                    ['value' => $value, 'updated_at' => now()]
                );
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.work-shifts-labor.index', ['tab' => 'attendance-settings'])
                ->with('error', 'Không thể lưu cài đặt: ' . $e->getMessage());
        }

        return redirect()->route('admin.work-shifts-labor.index', ['tab' => 'attendance-settings'])
            ->with('success', 'Đã lưu cài đặt giờ vào làm.');
    }
}

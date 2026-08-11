<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CompanyHoliday;
use App\Models\Payroll;
use App\Models\PayrollTransaction;
use App\Models\StandardWorkingDay;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        // Mặc định cho phép tất cả user vào xem (ít nhất là xem của bản thân)
        $tab = $request->get('tab', 'payrolls');

        // --- Tab Bảng Lương ---
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $query = Payroll::with('user.salaryConfig')
            ->where('month', $month)
            ->where('year', $year);

        // Phân quyền dữ liệu
        if (! $user->can('view_payroll')) {
            $query->where('user_id', $user->id);
            $tab = 'payrolls'; // Cưỡng chế tab bảng lương nếu không có quyền xem tổng
        }

        if ($request->filled('search') && $tab === 'payrolls') {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('code', 'like', '%'.$request->search.'%');
            });
        }

        $allowedSorts = ['id', 'base_salary', 'total_bonus', 'total_penalty', 'total_advance', 'net_salary', 'status', 'created_at'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $payrolls = $query->paginate(20)->withQueryString();

        // --- Tab Cơ Cấu Lương (Chỉ cho phép người có quyền xem) ---
        $salaryConfigUsers = collect();
        if ($user->can('view_payroll')) {
            $salaryConfigUsers = User::with(['salaryConfig', 'department', 'branch'])
                ->where('is_active', 1)
                ->when($request->filled('search') && $tab === 'configs', function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%')
                        ->orWhere('code', 'like', '%'.$request->search.'%');
                })
                ->paginate(20)->withQueryString();
        }

        return view('admin.payrolls.index', compact(
            'tab', 'payrolls', 'month', 'year',
            'sortColumn', 'sortOrder', 'salaryConfigUsers'
        ));
    }

    public function updateConfig(Request $request, User $user)
    {
        $data = $request->only([
            'official_salary',
            'base_salary',
            'kpi_salary',
            'default_bonus',
            'position_allowance',
            'responsibility_allowance',
            'probation_allowance',
            'paid_leave_days',
            'overtime_normal_hours',
            'overtime_holiday_hours',
            'health_insurance_percent',
            'insurance_amount',
        ]);

        // Convert empty string to null
        foreach ($data as $key => $val) {
            $data[$key] = $val === '' ? null : $val;
        }

        $user->salaryConfig()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->back()->with('success', 'Đã cập nhật cơ cấu lương cho nhân viên '.$user->name);
    }

    public function storeStandardDays(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
            'standard_days' => 'required|numeric|min:1',
        ]);

        StandardWorkingDay::updateOrCreate(
            ['month' => $request->month, 'year' => $request->year],
            ['standard_days' => $request->standard_days]
        );

        return redirect()->back()->with('success', "Đã lưu Công chuẩn cho tháng {$request->month}/{$request->year}.");
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $month = $request->month;
        $year = $request->year;

        $standardWorkingDay = StandardWorkingDay::where('month', $month)->where('year', $year)->first();
        if (! $standardWorkingDay) {
            return redirect()->back()->with('error', "Vui lòng 'Cài Công Chuẩn' cho tháng {$month}/{$year} trước khi sinh lương!");
        }

        $standardDaysInput = $standardWorkingDay->standard_days;

        // Bắt đầu giao dịch DB
        DB::beginTransaction();

        try {
            $users = User::with('salaryConfig')->where('is_active', 1)->get();

            $successCount = 0;

            foreach ($users as $user) {
                $result = self::calculateForUser($user, $month, $year, $standardDaysInput);
                if ($result) {
                    $successCount++;
                }
            }

            DB::commit();

            return redirect()->route('admin.payrolls.index', ['month' => $month, 'year' => $year])
                ->with('success', "Đã tạo/cập nhật bảng lương cho {$successCount} nhân viên.");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Lỗi khi tạo bảng lương: '.$e->getMessage());
        }
    }

    public static function calculateAttendanceSummary(
        $user_id,
        $month,
        $year,
        $preloadedAttendances = null,
        $preloadedOvertime = null,
        $preloadedCompensatory = null,
        $holidayDates = null,
        $standardWorkingHours = null
    ) {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        if ($standardWorkingHours === null) {
            $standardDays = StandardWorkingDay::where('month', $month)->where('year', $year)->value('standard_days') ?? 26;
            $standardWorkingHours = $standardDays * 8;
        } else {
            $standardDays = $standardWorkingHours / 8;
        }

        if ($preloadedAttendances !== null) {
            $attendances = $preloadedAttendances;
        } else {
            $attendances = Attendance::with('workShift')->where('user_id', $user_id)
                ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->orderBy('check_in') // Sắp xếp theo check_in để xác định chính xác ca nào làm lố giờ chuẩn
                ->get();
        }

        if ($holidayDates === null) {
            // Lấy tất cả ngày lễ trong tháng/năm hiện tại (bao gồm lặp lại)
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
        }

        if ($preloadedOvertime !== null) {
            $overtimeRequests = $preloadedOvertime;
        } else {
            $overtimeRequests = \App\Models\LeaveRequest::where('user_id', $user_id)
                ->where('type', 'overtime')
                ->where('status', 'approved')
                ->whereYear('start_date', $year)
                ->whereMonth('start_date', $month)
                ->get();
        }

        if ($preloadedCompensatory !== null) {
            $compensatoryRequests = $preloadedCompensatory;
        } else {
            $compensatoryRequests = \App\Models\LeaveRequest::where('user_id', $user_id)
                ->where('type', 'compensatory')
                ->where('status', 'approved')
                ->whereYear('worked_date', $year)
                ->whereMonth('worked_date', $month)
                ->get();
        }

        $accumulatedNormalHours = 0;
        $overtimeNormalHours = 0;
        $overtimeHolidayHours = 0;
        $normalHoursUsedToday = []; // Theo dõi số giờ bình thường đã dùng theo từng ca trong ngày

        foreach ($attendances as $att) {
            if (! $att->check_in || ! $att->check_out) {
                continue;
            }

            $checkIn = Carbon::parse($att->check_in);
            $checkOut = Carbon::parse($att->check_out);
            $attDateStr = Carbon::parse($att->date)->format('Y-m-d');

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
                $sessStart = Carbon::parse($attDateStr . ' ' . $sess['start_time']);
                $sessEnd = Carbon::parse($attDateStr . ' ' . $sess['end_time']);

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
                    foreach ($overtimeRequests as $ot) {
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
                    $usedInSession = $normalHoursUsedToday[$attDateStr][$sess['key']] ?? 0;
                    $remainingInSession = max(0, $sessionDuration - $usedInSession);
                    $normalHours = min($normalMinutes / 60, $remainingInSession);
                    
                    $normalHoursUsedToday[$attDateStr][$sess['key']] = $usedInSession + $normalHours;
                    $normalHoursTotal += $normalHours;
                }
            }

            // Overtime requests
            $overtimeMinutes = 0;
            foreach ($overtimeRequests as $ot) {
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

            // Compensatory worked requests
            $compWorkedMinutes = 0;
            $dayCompensatoryRequests = $compensatoryRequests->filter(function ($lr) use ($attDateStr) {
                return $lr->worked_date && Carbon::parse($lr->worked_date)->format('Y-m-d') === $attDateStr;
            });

            foreach ($dayCompensatoryRequests as $comp) {
                if (!$comp->worked_from || !$comp->worked_to) {
                    continue;
                }
                $compStart = Carbon::parse($attDateStr . ' ' . Carbon::parse($comp->worked_from)->format('H:i:s'));
                $compEnd = Carbon::parse($attDateStr . ' ' . Carbon::parse($comp->worked_to)->format('H:i:s'));

                $overlapStart = $checkIn->gt($compStart) ? $checkIn : $compStart;
                $overlapEnd = $checkOut->lt($compEnd) ? $checkOut : $compEnd;

                if ($overlapStart->lt($overlapEnd)) {
                    $overlapMinutesCount = $overlapStart->diffInMinutes($overlapEnd);

                    // Subtract standard shift bounds to prevent double-counting
                    foreach ($sessionsToCheck as $sess) {
                        $sessStart = Carbon::parse($attDateStr . ' ' . $sess['start_time']);
                        $sessEnd = Carbon::parse($attDateStr . ' ' . $sess['end_time']);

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

            $overtimeHours = $overtimeMinutes / 60;
            $compWorkedHours = $compWorkedMinutes / 60;

            $hours = $normalHoursTotal + $overtimeHours + $compWorkedHours;

            $isNightTeaching = ($att->is_teaching && Carbon::parse($att->check_in)->hour >= 18);
            if ($isNightTeaching) {
                $hours *= 2;
            }

            $attDate = Carbon::parse($att->date);
            $isHolidayOrSunday = $attDate->isSunday() || in_array($attDate->format('Y-m-d'), $holidayDates);

            // Xử lý tích lũy công thực tế (ngày thường + ngày lễ bù đủ công chuẩn)
            $remainingBeforeOvertime = $standardWorkingHours - $accumulatedNormalHours;

            if ($remainingBeforeOvertime > 0) {
                if ($hours <= $remainingBeforeOvertime) {
                    $accumulatedNormalHours += $hours;
                } else {
                    // Ca trực này làm tổng giờ vượt ngưỡng Công chuẩn của tháng
                    $accumulatedNormalHours += $remainingBeforeOvertime;
                    $excessHoursThisShift = $hours - $remainingBeforeOvertime;

                    if ($isHolidayOrSunday || $isNightTeaching) {
                        $overtimeHolidayHours += $excessHoursThisShift;
                    } else {
                        $overtimeNormalHours += $excessHoursThisShift;
                    }
                }
            } else {
                // Toàn bộ cục giờ này là giờ làm việc vượt chuẩn (OT)
                if ($isHolidayOrSunday || $isNightTeaching) {
                    $overtimeHolidayHours += $hours;
                } else {
                    $overtimeNormalHours += $hours;
                }
            }
        }

        return [
            'standard_days' => $standardDays,
            'actual_working_days' => round($accumulatedNormalHours / 8, 2),
            'overtime_normal_hours' => round($overtimeNormalHours, 2),
            'overtime_holiday_hours' => round($overtimeHolidayHours, 2),
        ];
    }

    public static function calculateForUser($user, $month, $year, $standardDaysInput)
    {
        // Kiểm tra xem payroll đã duyệt chưa
        $existingPayroll = Payroll::where('user_id', $user->id)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        if ($existingPayroll && $existingPayroll->status !== 'draft') {
            return false;
        }

        // 1. Tính toán số liệu công thực tế và tăng ca động từ chấm công thực tế của tháng/năm
        $attendanceSummary = self::calculateAttendanceSummary($user->id, $month, $year);
        $standardDays = $standardDaysInput;
        $actualWorkingDays = $attendanceSummary['actual_working_days'];

        // 2. Đọc cơ cấu lương từ salaryConfig (snapshot tại thời điểm tính)
        $cfg = $user->salaryConfig;

        $baseSalary = $cfg ? ($cfg->base_salary ?? 0) : 0;
        $officialSalary = $cfg ? ($cfg->official_salary ?? 0) : 0;
        $kpiSalary = $cfg ? ($cfg->kpi_salary ?? 0) : 0;
        $defaultBonusConfig = $cfg ? ($cfg->default_bonus ?? 0) : 0;
        $positionAllowance = $cfg ? ($cfg->position_allowance ?? 0) : 0;
        $responsibilityAllowance = $cfg ? ($cfg->responsibility_allowance ?? 0) : 0;
        $probationAllowance = $cfg ? ($cfg->probation_allowance ?? 0) : 0;

        // Tính tổng số ngày nghỉ có lương đã được duyệt trong tháng/năm này từ LeaveRequest (bao gồm nghỉ bù)
        $paidLeaveDays = \App\Models\LeaveRequest::where('user_id', $user->id)
            ->whereIn('type', ['paid', 'compensatory'])
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->whereMonth('start_date', $month)
            ->sum('total_days');

        $overtimeNormalHours = $attendanceSummary['overtime_normal_hours'];
        $overtimeHolidayHours = $attendanceSummary['overtime_holiday_hours'];

        // 3. Tính các thành phần theo công thực tế
        $std = $standardDays > 0 ? $standardDays : 1;

        $baseDayEarned = ($baseSalary / $std) * $actualWorkingDays;
        $positionEarned = ($positionAllowance / $std) * $actualWorkingDays;
        $responsibilityEarned = ($responsibilityAllowance / $std) * $actualWorkingDays;
        $probationEarned = $probationAllowance * $actualWorkingDays; // PC học việc = số tiền * công thực tế

        $supportBase = $officialSalary - $baseSalary - $positionAllowance - $responsibilityAllowance;
        $supportEarned = ($supportBase != 0) ? ($supportBase / $std) * $actualWorkingDays : 0;

        // Tính lương tăng ca, lễ, phép
        $overtimeNormalEarned = ($baseSalary / $std / 8) * $overtimeNormalHours * 1.5;
        $overtimeHolidayEarned = ($baseSalary / $std / 8) * $overtimeHolidayHours * 2.0;
        $paidLeaveEarned = ($baseSalary / $std) * $paidLeaveDays;

        $salaryEarned = $baseDayEarned + $positionEarned + $responsibilityEarned + $probationEarned + $supportEarned + $overtimeNormalEarned + $overtimeHolidayEarned + $paidLeaveEarned;

        // 4. Tổng hợp Transaction
        $transactions = PayrollTransaction::where('user_id', $user->id)
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->whereIn('status', ['approved', 'applied'])
            ->get();

        $totalBonus = $transactions->where('type', 'bonus')->sum('amount');
        $totalPenalty = $transactions->where('type', 'penalty')->sum('amount');
        $totalAdvance = $transactions->where('type', 'advance')->sum('amount');

        $insPercent = $cfg ? ($cfg->health_insurance_percent ?? 0) : 0;
        $insAmount = $cfg ? ($cfg->insurance_amount ?? 0) : 0;
        $insDeduction = ($insPercent * $insAmount) / 100;

        $netSalary = $salaryEarned + $totalBonus - $totalPenalty - $totalAdvance - $insDeduction;
        if ($netSalary < 0) {
            $netSalary = 0;
        }

        // 5. Payload lưu DB
        $payload = [
            'base_salary' => $baseSalary,
            'official_salary' => $officialSalary,
            'kpi_salary' => $kpiSalary,
            'default_bonus_config' => $defaultBonusConfig,
            'position_allowance' => $positionAllowance,
            'responsibility_allowance' => $responsibilityAllowance,
            'probation_allowance' => $probationAllowance,
            'standard_days' => $standardDays,
            'actual_working_days' => $actualWorkingDays,
            'salary_earned' => $salaryEarned,
            'base_day_earned' => $baseDayEarned,
            'position_earned' => $positionEarned,
            'responsibility_earned' => $responsibilityEarned,
            'probation_earned' => $probationEarned,
            'support_earned' => $supportEarned,
            'overtime_normal_earned' => $overtimeNormalEarned,
            'overtime_holiday_earned' => $overtimeHolidayEarned,
            'paid_leave_earned' => $paidLeaveEarned,
            'total_bonus' => $totalBonus,
            'total_penalty' => $totalPenalty,
            'total_advance' => $totalAdvance,
            'net_salary' => $netSalary,
        ];

        if ($existingPayroll) {
            $payroll = $existingPayroll;
            $payroll->update($payload);
        } else {
            $payroll = Payroll::create(array_merge($payload, [
                'user_id' => $user->id,
                'month' => $month,
                'year' => $year,
                'status' => 'draft',
            ]));
        }

        // Cập nhật lại trạng thái transactions
        if ($transactions->isNotEmpty()) {
            PayrollTransaction::whereIn('id', $transactions->pluck('id'))->update([
                'payroll_id' => $payroll->id,
                'status' => 'applied',
            ]);
        }

        return true;
    }

    public function show(Payroll $payroll)
    {
        $payroll->load(['user', 'transactions' => function ($q) {
            $q->orderBy('type')->orderBy('transaction_date', 'desc');
        }]);

        return view('admin.payrolls.show', compact('payroll'));
    }

    public function updateStatus(Request $request, Payroll $payroll)
    {
        $this->authorize('approve_payroll');

        $request->validate([
            'status' => 'required|in:draft,approved,paid',
        ]);

        $oldStatus = $payroll->status;
        $newStatus = $request->status;

        $payroll->update(['status' => $newStatus]);

        if ($oldStatus != 'paid' && $newStatus == 'paid') {
            \App\Models\Transaction::create([
                'customer_name' => $payroll->user->name,
                'address' => '11 Huỳnh Thúc Kháng, Phường Trường Vinh, Tỉnh Nghệ An, Việt Nam',
                'type' => 'expense',
                'amount' => $payroll->net_salary,
                'payment_method' => 'transfer',
                'status' => 'completed',
                'description' => "Thanh toán lương tháng {$payroll->month}/{$payroll->year} cho nhân viên {$payroll->user->name}",
                'reference_id' => $payroll->id,
                'reference_type' => Payroll::class,
                'user_id' => auth()->id(),
                'transaction_date' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Đã duyệt lương và tạo phiếu chi tự động (nếu thanh toán).');
    }

    public function exportExcel(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $payrolls = Payroll::with('user.salaryConfig')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->mergeCells('A1:N1');
        $sheet->setCellValue('A1', "BẢNG LƯƠNG THÁNG {$month}/{$year} - KBTECH");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Headers
        $headers = [
            'A3' => 'STT',
            'B3' => 'Mã NV',
            'C3' => 'Họ và Tên',
            'D3' => 'Lương cơ bản',
            'E3' => 'Công chuẩn',
            'F3' => 'Công thực tế',
            'G3' => 'Lương thời gian',
            'H3' => 'Phụ cấp (CV, TN...)',
            'I3' => 'Lương Tăng ca',
            'J3' => 'Tổng Thưởng',
            'K3' => 'Tổng Phạt',
            'L3' => 'Đã Ứng',
            'M3' => 'Bảo hiểm xã hội',
            'N3' => 'Thực lĩnh',
            'O3' => 'Ký nhận',
        ];

        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        // Header styles
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF4E73DF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A3:O3')->applyFromArray($headerStyle);

        $row = 4;
        foreach ($payrolls as $index => $payroll) {
            $user = $payroll->user;
            $allowances = $payroll->position_earned + $payroll->responsibility_earned + $payroll->probation_earned + $payroll->support_earned;
            $overtime = $payroll->overtime_normal_earned + $payroll->overtime_holiday_earned;

            $insPercent = $payroll->user->salaryConfig->health_insurance_percent ?? 0;
            $insAmount = $payroll->user->salaryConfig->insurance_amount ?? 0;
            $insDeduction = ($insPercent * $insAmount) / 100;

            $sheet->setCellValue('A'.$row, $index + 1);
            $sheet->setCellValue('B'.$row, $user->code ?? '');
            $sheet->setCellValue('C'.$row, $user->name);
            $sheet->setCellValue('D'.$row, $payroll->base_salary);
            $sheet->setCellValue('E'.$row, $payroll->standard_days);
            $sheet->setCellValue('F'.$row, $payroll->actual_working_days);
            $sheet->setCellValue('G'.$row, $payroll->base_day_earned);
            $sheet->setCellValue('H'.$row, $allowances);
            $sheet->setCellValue('I'.$row, $overtime);
            $sheet->setCellValue('J'.$row, $payroll->total_bonus);
            $sheet->setCellValue('K'.$row, $payroll->total_penalty);
            $sheet->setCellValue('L'.$row, $payroll->total_advance);
            $sheet->setCellValue('M'.$row, $insDeduction);
            $sheet->setCellValue('N'.$row, $payroll->net_salary);
            $sheet->setCellValue('O'.$row, '');

            $row++;
        }

        // Format Numbers
        if ($row > 4) {
            $sheet->getStyle('D4:N'.($row - 1))->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A3:O'.($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        // Auto size columns
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = "Bang_Luong_{$month}_{$year}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.urlencode($fileName).'"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function payslip(Payroll $payroll)
    {
        $payroll->load(['user.department', 'user.branch', 'transactions']);

        return view('admin.payrolls.payslip', compact('payroll'));
    }
}

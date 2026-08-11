<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceLocation;
use App\Models\WorkShift;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\StandardWorkingDay;
use App\Models\FinePolicy;
use App\Models\UserSalaryConfig;
use App\Models\Payroll;
use App\Models\PayrollTransaction;
use App\Models\User;

class HRAndAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $admin = User::where('email', 'admin@kbtech.edu.vn')->first() ?? User::first();
        $manager = User::where('email', 'quan@kbtech.edu.vn')->first() ?? $admin;

        // 1. Attendance Location
        $loc1 = AttendanceLocation::updateOrCreate(
            ['name' => 'Trụ sở chính Lê Lợi (Quận 1, TP.HCM)'],
            [
                'description' => '123 Đường Lê Lợi, Quận 1, TP. Hồ Chí Minh',
                'latitude' => 10.77690000,
                'longitude' => 106.70090000,
                'radius' => 200,
            ]
        );

        $loc2 = AttendanceLocation::updateOrCreate(
            ['name' => 'Chi nhánh Phố Huế (Hà Nội)'],
            [
                'description' => '45 Phố Huế, Quận Hai Bà Trưng, Hà Nội',
                'latitude' => 21.01780000,
                'longitude' => 105.85220000,
                'radius' => 200,
            ]
        );

        // 2. Work Shifts
        $shift1 = WorkShift::updateOrCreate(
            ['name' => 'Ca hành chính (08:00 - 17:00)'],
            [
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_active' => true,
            ]
        );

        // 3. Attendance records
        foreach ($users as $user) {
            $location = ($user->branch_id == 2) ? $loc2 : $loc1;

            // Attendance for past 3 days
            for ($d = 1; $d <= 3; $d++) {
                $dateStr = now()->subDays($d)->toDateString();
                Attendance::updateOrCreate(
                    ['user_id' => $user->id, 'date' => $dateStr],
                    [
                        'work_shift_id' => $shift1->id,
                        'attendance_location_id' => $location->id,
                        'check_in' => "$dateStr 07:55:00",
                        'check_out' => "$dateStr 17:05:00",
                        'status' => 'present',
                    ]
                );
            }

            // Salary Config
            UserSalaryConfig::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'official_salary' => 15000000.00,
                    'base_salary' => 15000000.00,
                    'insurance_amount' => 1500000.00,
                    'position_allowance' => 2000000.00,
                ]
            );
        }

        // 4. Leave Request
        $saleUser = User::where('email', 'sale1@kbtech.edu.vn')->first() ?? $users->first();
        LeaveRequest::updateOrCreate(
            ['user_id' => $saleUser->id, 'start_date' => now()->addDays(5)->toDateString()],
            [
                'type' => 'paid',
                'end_date' => now()->addDays(6)->toDateString(),
                'total_days' => 2,
                'reason' => 'Nghỉ phép cá nhân giải quyết công việc gia đình',
                'status' => 'approved',
                'manager_id' => $manager?->id,
                'manager_note' => 'Đã duyệt, yêu cầu bàn giao công việc tư vấn cho Sale 2.',
                'approver_name' => $manager?->name,
            ]
        );

        // 5. Standard Working Days & Fine Policies
        StandardWorkingDay::updateOrCreate(
            ['month' => '07', 'year' => '2026'],
            ['standard_days' => 22]
        );

        FinePolicy::updateOrCreate(
            ['name' => 'Quy định phạt đi muộn / Về sớm'],
            [
                'fine_amounts' => [50000, 100000, 150000],
                'max_fine' => 500000,
            ]
        );

        // 6. Payroll
        foreach ($users->take(5) as $user) {
            $pr = Payroll::updateOrCreate(
                ['user_id' => $user->id, 'month' => 7, 'year' => 2026],
                [
                    'base_salary' => 15000000,
                    'official_salary' => 15000000,
                    'kpi_salary' => 3000000,
                    'position_allowance' => 2000000,
                    'standard_days' => 22,
                    'actual_working_days' => 22,
                    'salary_earned' => 15000000,
                    'position_earned' => 2000000,
                    'total_bonus' => 1000000,
                    'total_penalty' => 0,
                    'total_advance' => 0,
                    'net_salary' => 18000000,
                    'status' => 'approved',
                ]
            );

            PayrollTransaction::updateOrCreate(
                ['payroll_id' => $pr->id, 'type' => 'bonus'],
                [
                    'user_id' => $user->id,
                    'amount' => 1000000,
                    'transaction_date' => now()->subDays(5)->toDateString(),
                    'description' => 'Khen thưởng hoàn thành xuất sắc KPI tuyển dụng tháng 7',
                    'status' => 'approved',
                ]
            );
        }
    }
}

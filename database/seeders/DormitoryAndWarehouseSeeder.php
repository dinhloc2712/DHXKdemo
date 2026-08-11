<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dormitory;
use App\Models\DormitoryStudentHistory;
use App\Models\DormitoryUtilityBill;
use App\Models\Warehouse;
use App\Models\WarehouseRecord;
use App\Models\StudentProfile;
use App\Models\User;

class DormitoryAndWarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $students = StudentProfile::all();
        $admin = User::where('email', 'admin@kbtech.edu.vn')->first() ?? User::first();

        // 1. Dormitory Rooms
        $dorm1 = Dormitory::updateOrCreate(
            ['room_number' => 'P101-KTX-NAM'],
            [
                'bed_count' => 6,
                'available_beds' => 4,
                'room_type' => 'Nam',
                'last_electricity_index' => 1250,
                'electricity_price' => 3500.00,
                'water_price' => 100000.00,
            ]
        );

        $dorm2 = Dormitory::updateOrCreate(
            ['room_number' => 'P202-KTX-NU'],
            [
                'bed_count' => 6,
                'available_beds' => 5,
                'room_type' => 'Nữ',
                'last_electricity_index' => 980,
                'electricity_price' => 3500.00,
                'water_price' => 100000.00,
            ]
        );

        // Assign Students to KTX
        foreach ($students as $student) {
            $room = ($student->student_code === 'DH-202602') ? $dorm2 : $dorm1;

            DormitoryStudentHistory::updateOrCreate(
                ['dormitory_id' => $room->id, 'student_profile_id' => $student->id],
                [
                    'check_in_date' => now()->subMonths(1)->toDateString(),
                    'status' => 'active',
                    'note' => 'Học viên nội trú chuẩn bị xuất cảnh.',
                ]
            );
        }

        // Utility Bill
        DormitoryUtilityBill::updateOrCreate(
            ['dormitory_id' => $dorm1->id, 'billing_month' => '2026-07'],
            [
                'old_electricity_index' => 1100,
                'new_electricity_index' => 1250,
                'electricity_price' => 3500,
                'water_price' => 100000,
                'total_amount' => 625000,
                'details' => ['Số điện tiêu thụ' => 150, 'Số người ở' => 2],
            ]
        );

        // 2. Warehouse
        $wh = Warehouse::updateOrCreate(
            ['name' => 'Kho Đồng phục & Học liệu KBTECH'],
            [
                'item_name' => 'Bộ đồng phục & Sách giáo khoa',
                'sizes_config' => [
                    ['name' => 'Bộ đồng phục KBTECH', 'sizes' => ['S', 'M', 'L', 'XL']],
                    ['name' => 'Sách giáo khoa N5 / Tiếng Hàn', 'sizes' => []],
                    ['name' => 'Balo du học', 'sizes' => []],
                ],
            ]
        );

        foreach ($students as $student) {
            WarehouseRecord::updateOrCreate(
                ['warehouse_id' => $wh->id, 'voucher_no' => 'PX-2026-' . $student->id],
                [
                    'student_profile_id' => $student->id,
                    'batch_id' => 'DOT-NHAP-HOC-K15',
                    'date' => now()->subDays(15)->toDateString(),
                    'content' => 'Xuất đồng phục và tài liệu học tập cho học viên mới',
                    'target_name' => $student->full_name,
                    'target_detail' => $student->student_code,
                    'program' => $student->program_country,
                    'exporter' => $admin?->name,
                    'receiver' => $student->full_name,
                    'out_data' => [
                        'Bộ đồng phục KBTECH_M' => 2,
                        'Sách giáo khoa N5 / Tiếng Hàn_default' => 1,
                        'Balo du học_default' => 1,
                    ],
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Worker;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Str;

class UngVienCTVSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Nguyễn Văn Hùng', 'Trần Thị Mai', 'Lê Hoàng Nam', 'Phạm Minh Tuấn', 'Hoàng Thu Trang',
            'Đặng Văn Lâm', 'Vũ Thị Hồng', 'Bùi Xuân Trường', 'Lý Gia Hân', 'Phan Thanh Thúy',
            'Nguyễn Quốc Anh', 'Trần Bảo Ngọc', 'Lê Hải Yến', 'Đỗ Duy Mạnh', 'Bùi Tiến Dũng'
        ];

        $statuses = ['khách phát sinh', 'Data chăm sóc', 'Đang chờ xử lý'];
        $addresses = ['Hà Nội', 'Nghệ An', 'TP. Hồ Chí Minh', 'Đà Nẵng', 'Thanh Hóa'];
        
        $departmentIds = Department::pluck('id')->toArray();
        $recruiterIds = User::whereHas('role', function($q) {
            $q->where('name', 'admin');
        })->pluck('id')->toArray(); // Try to map to admins/recruiters

        if (empty($recruiterIds)) {
            $recruiterIds = User::pluck('id')->toArray();
        }

        foreach ($names as $name) {
            Worker::create([
                'name' => $name,
                'email' => Str::lower(Str::ascii(Str::replace(' ', '', $name))) . rand(10, 99) . '@gmail.com',
                'phone' => '0' . rand(900000000, 999999999),
                'address' => $addresses[array_rand($addresses)],
                'demand' => 'Ứng viên CTV',
                'status' => $statuses[array_rand($statuses)],
                'department_id' => !empty($departmentIds) ? $departmentIds[array_rand($departmentIds)] : null,
                'recruiter_id' => !empty($recruiterIds) ? $recruiterIds[array_rand($recruiterIds)] : null,
                'source' => 'Seeder',
                'created_at' => now()->subDays(rand(0, 30)),
                'updated_at' => now(),
            ]);
        }
    }
}

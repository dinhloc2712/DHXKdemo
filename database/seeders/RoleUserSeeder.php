<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run()
    {
        // 1. Define Roles
        $roles = [
            'admin'      => 'Quản trị hệ thống',
            'manager'    => 'Quản lý',
            'staff'      => 'Nhân viên',
            'sale'       => 'Nhân viên Kinh doanh / Tư vấn',
            'processor'  => 'Nhân viên Xử lý hồ sơ',
            'teacher'    => 'Giảng viên',
            'inspector'  => 'Đăng kiểm viên',
            'refferer'   => 'Cộng tác viên (CTV)',
            'customer'   => 'Khách hàng',
        ];

        foreach ($roles as $name => $displayName) {
            Role::firstOrCreate(
                ['name' => $name],
                ['display_name' => $displayName, 'guard_name' => 'web']
            );
        }

        $hqBranch = Branch::where('code', 'TSC')->first();
        $hnBranch = Branch::where('code', 'HN01')->first();

        $bgdDept = Department::where('code', 'BGD')->first();
        $pnsDept = Department::where('code', 'PNS')->first();
        $btcDept = Department::where('code', 'BTC')->first();
        $pkdDept = Department::where('code', 'PKDHN')->first() ?? Department::first();
        $ptvDept = Department::where('code', 'PTVHN')->first() ?? Department::first();

        // 2. Define Users
        $users = [
            [
                'code' => 'NV-001',
                'name' => 'Nguyễn Văn An (Admin)',
                'email' => 'admin@kbtech.edu.vn',
                'role' => 'admin',
                'phone' => '0901234567',
                'branch_id' => $hqBranch?->id,
                'department_id' => $bgdDept?->id,
                'position' => 'Tổng Giám đốc',
            ],
            [
                'code' => 'NV-002',
                'name' => 'Lê Văn Quản (Quản lý)',
                'email' => 'quan@kbtech.edu.vn',
                'role' => 'manager',
                'phone' => '0909090909',
                'branch_id' => $hqBranch?->id,
                'department_id' => $pnsDept?->id,
                'position' => 'Trưởng phòng Nhân sự',
            ],
            [
                'code' => 'NV-003',
                'name' => 'Trần Thị Bích (QL Hà Nội)',
                'email' => 'manager.hn@kbtech.edu.vn',
                'role' => 'manager',
                'phone' => '0987654321',
                'branch_id' => $hnBranch?->id,
                'department_id' => $pkdDept?->id,
                'position' => 'Giám đốc Chi nhánh HN',
            ],
            [
                'code' => 'NV-004',
                'name' => 'Phạm Thị Thảo (Tư vấn viên 1)',
                'email' => 'sale1@kbtech.edu.vn',
                'role' => 'sale',
                'phone' => '0912334455',
                'branch_id' => $hnBranch?->id,
                'department_id' => $ptvDept?->id,
                'position' => 'Chuyên viên Tư vấn XKLĐ',
            ],
            [
                'code' => 'NV-005',
                'name' => 'Bùi Hoàng Nam (Tư vấn viên 2)',
                'email' => 'sale2@kbtech.edu.vn',
                'role' => 'sale',
                'phone' => '0912334456',
                'branch_id' => $hqBranch?->id,
                'department_id' => $pkdDept?->id,
                'position' => 'Chuyên viên Tư vấn Du học',
            ],
            [
                'code' => 'NV-006',
                'name' => 'Trần Thị Nhân (NV Hồ sơ)',
                'email' => 'nhan@kbtech.edu.vn',
                'role' => 'processor',
                'phone' => '0934567890',
                'branch_id' => $hqBranch?->id,
                'department_id' => $pnsDept?->id,
                'position' => 'Chuyên viên Xử lý hồ sơ',
            ],
            [
                'code' => 'NV-007',
                'name' => 'Yamada Sensei (Giáo viên Nhật)',
                'email' => 'teacher1@kbtech.edu.vn',
                'role' => 'teacher',
                'phone' => '0945678901',
                'branch_id' => $hqBranch?->id,
                'department_id' => $pnsDept?->id,
                'position' => 'Giảng viên Tiếng Nhật',
            ],
            [
                'code' => 'NV-008',
                'name' => 'Kim Min Soo (Giáo viên Hàn)',
                'email' => 'teacher2@kbtech.edu.vn',
                'role' => 'teacher',
                'phone' => '0956789012',
                'branch_id' => $hnBranch?->id,
                'department_id' => $ptvDept?->id,
                'position' => 'Giảng viên Tiếng Hàn',
            ],
            [
                'code' => 'NV-009',
                'name' => 'Nguyễn Văn Kiểm (Đăng kiểm)',
                'email' => 'kiem@kbtech.edu.vn',
                'role' => 'inspector',
                'phone' => '0967890123',
                'branch_id' => $hqBranch?->id,
                'department_id' => $pnsDept?->id,
                'position' => 'Chuyên viên Kiểm định',
            ],
            [
                'code' => 'NV-010',
                'name' => 'Nguyễn Thụ Hưởng (CTV)',
                'email' => 'ctv@kbtech.edu.vn',
                'role' => 'refferer',
                'phone' => '0978901234',
                'branch_id' => null,
                'department_id' => null,
                'position' => 'Cộng tác viên tuyển dụng',
            ],
            [
                'code' => 'KH-001',
                'name' => 'Phạm Văn Khách (Khách hàng)',
                'email' => 'khach@kbtech.edu.vn',
                'role' => 'customer',
                'phone' => '0989012345',
                'branch_id' => null,
                'department_id' => null,
                'position' => null,
            ],
        ];

        foreach ($users as $userData) {
            $role = Role::where('name', $userData['role'])->first();
            
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'code' => $userData['code'],
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $role?->id,
                    'phone' => $userData['phone'],
                    'branch_id' => $userData['branch_id'],
                    'department_id' => $userData['department_id'],
                    'position' => $userData['position'],
                    'is_active' => true,
                    'start_date' => now()->subMonths(12)->toDateString(),
                    'joined_date' => now()->subMonths(12)->toDateString(),
                    'employment_status' => 'official',
                ]
            );
        }
    }
}

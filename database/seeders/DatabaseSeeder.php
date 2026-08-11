<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            BranchDepartmentSeeder::class,
            RoleUserSeeder::class,
            LaborAndFactorySeeder::class,
            EducationPartnerSeeder::class,
            EducationAndStudentSeeder::class,
            ClassroomAndTeachingSeeder::class,
            DormitoryAndWarehouseSeeder::class,
            HRAndAttendanceSeeder::class,
            FinanceAndProposalSeeder::class,
            BookingAndTourSeeder::class,
            ContentAndCommunicationSeeder::class,
        ]);
    }
}

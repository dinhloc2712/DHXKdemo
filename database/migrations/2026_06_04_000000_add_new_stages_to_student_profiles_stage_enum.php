<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE student_profiles MODIFY COLUMN stage ENUM('input','school','embassy','coe','fail','on_hold','visa','departed','withdrawn') NOT NULL DEFAULT 'input'");
    }

    public function down(): void
    {
        // Move records from new stages back to closest valid stage before shrinking enum
        DB::statement("UPDATE student_profiles SET stage = 'coe'      WHERE stage = 'fail'");
        DB::statement("UPDATE student_profiles SET stage = 'visa'     WHERE stage = 'on_hold'");
        DB::statement("UPDATE student_profiles SET stage = 'visa'     WHERE stage = 'departed'");

        DB::statement("ALTER TABLE student_profiles MODIFY COLUMN stage ENUM('input','school','embassy','coe','visa','withdrawn') NOT NULL DEFAULT 'input'");
    }
};

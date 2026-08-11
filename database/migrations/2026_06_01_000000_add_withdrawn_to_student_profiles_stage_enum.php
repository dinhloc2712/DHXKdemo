<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE student_profiles MODIFY COLUMN stage ENUM('input','school','embassy','coe','visa','withdrawn') NOT NULL DEFAULT 'input'");
    }

    public function down(): void
    {
        DB::statement("UPDATE student_profiles SET stage = 'visa' WHERE stage = 'withdrawn'");
        DB::statement("ALTER TABLE student_profiles MODIFY COLUMN stage ENUM('input','school','embassy','coe','visa') NOT NULL DEFAULT 'input'");
    }
};

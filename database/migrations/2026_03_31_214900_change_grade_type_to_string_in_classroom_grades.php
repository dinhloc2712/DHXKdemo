<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL không cho ALTER trực tiếp từ ENUM sang VARCHAR bằng Blueprint thông thường,
        // nên dùng raw SQL để đảm bảo an toàn và giữ data hiện có.
        DB::statement("ALTER TABLE `classroom_grades` MODIFY COLUMN `grade_type` VARCHAR(100) NOT NULL DEFAULT 'quiz'");
    }

    public function down(): void
    {
        // Khi rollback, convert lại về enum (các giá trị không thuộc enum sẽ bị set về default)
        DB::statement("ALTER TABLE `classroom_grades` MODIFY COLUMN `grade_type` ENUM('midterm','final','practice','quiz','other') NOT NULL DEFAULT 'quiz'");
    }
};

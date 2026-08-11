<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            // Xóa cột cũ
            $table->dropColumn(['age_from', 'age_to']);

            // Thêm cột mới - Dùng trực tiếp kiểu dữ liệu cho gọn
            $table->string('age')->nullable()->after('is_domestic');
            $table->string('ot_work_shift')->nullable()->after('work_shift');
            $table->text('job_description')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            // 1. Xóa các cột đã thêm ở hàm up
            $table->dropColumn(['age', 'ot_work_shift', 'job_description']);

            // 2. Khôi phục lại các cột đã xóa ở hàm up (Quan trọng!)
            // Bạn cần nhớ kiểu dữ liệu cũ của chúng, ví dụ là integer
            $table->integer('age_from')->nullable();
            $table->integer('age_to')->nullable();
        });
    }
};

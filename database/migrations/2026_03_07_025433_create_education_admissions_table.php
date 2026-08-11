<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('education_partner_id')
                  ->constrained('education_partners')
                  ->cascadeOnDelete();

            // === THÔNG TIN TUYỂN SINH ===
            $table->string('program_type')->comment('Diện chương trình');
            $table->tinyInteger('intake_month')->nullable()->comment('Tháng nhập học');
            $table->smallInteger('intake_year')->nullable()->comment('Năm nhập học');
            $table->enum('quota_status', ['open', 'closed'])->default('open')
                  ->comment('open=Còn tuyển, closed=Đóng tuyển');
            $table->date('application_deadline')->nullable()->comment('Thời hạn nhận hồ sơ');
            $table->string('coe_visa_timeline')->nullable()->comment('Thời gian dự kiến ra COE/visa');

            // === ĐIỀU KIỆN TUYỂN SINH ===
            $table->string('age_requirement')->nullable()->comment('Độ tuổi');
            $table->string('education_level')->nullable()->comment('Trình độ học vấn');
            $table->string('language_requirement')->nullable()->comment('Yêu cầu tiếng');
            $table->string('gap_time_allowed')->nullable()->comment('Thời gian trống cho phép');
            $table->string('financial_requirement')->nullable()->comment('Điều kiện tài chính');
            $table->text('priority_regions')->nullable()->comment('Khu vực ưu tiên / hạn chế');

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_admissions');
    }
};

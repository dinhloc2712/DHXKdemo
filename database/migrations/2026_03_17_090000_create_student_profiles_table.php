<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('student_code')->unique()->comment('Mã hồ sơ học viên, ví dụ JP-2401');
            $table->string('full_name');
            $table->date('date_of_birth');
            $table->string('student_phone', 30)->index();
            $table->string('address');
            $table->string('parent_name')->nullable();
            $table->string('parent_phone', 30)->nullable();

            $table->string('program_country', 50)->nullable()->comment('Nhật Bản/Hàn Quốc/Đài Loan/...');
            $table->foreignId('education_partner_id')->nullable()->constrained('education_partners')->nullOnDelete();
            $table->foreignId('education_admission_id')->nullable()->constrained('education_admissions')->nullOnDelete();

            $table->foreignId('consultant_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('processor_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('stage', ['input', 'school', 'embassy', 'visa'])->default('input')->index();
            $table->string('status', 120)->default('Đang hướng dẫn hồ sơ đầu vào')->index();
            $table->enum('risk_level', ['low', 'medium', 'high'])->default('low')->index();

            $table->string('result_summary')->nullable()->comment('Kết quả đạt được gần nhất');
            $table->string('issue_note')->nullable()->comment('Cảnh báo/chướng ngại chính');
            $table->json('full_dossier_files')->nullable()->comment('Danh sách file hồ sơ hoàn thiện upload trọn bộ');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};

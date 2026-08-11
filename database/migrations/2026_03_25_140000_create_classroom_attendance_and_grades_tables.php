<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bảng phiên điểm danh
        Schema::create('classroom_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('note')->nullable();         // Ghi chú buổi học
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['classroom_id', 'date']); // 1 buổi / ngày
        });

        // Chi tiết điểm danh từng học viên trong 1 buổi
        Schema::create('classroom_attendance_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained('classroom_attendances')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->enum('status', ['present', 'late', 'absent'])->default('present');
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['attendance_id', 'student_id']);
        });

        // Bảng điểm số học viên
        Schema::create('classroom_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('grade_type', 100)->default('quiz'); // Tự nhập tên loại điểm
            $table->decimal('score', 5, 2);
            $table->decimal('max_score', 5, 2)->default(10);  // Thang điểm
            $table->date('graded_at')->nullable();
            $table->string('note')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classroom_grades');
        Schema::dropIfExists('classroom_attendance_students');
        Schema::dropIfExists('classroom_attendances');
    }
};

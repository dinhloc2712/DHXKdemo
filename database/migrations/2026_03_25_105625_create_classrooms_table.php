<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('Mã lớp, VD: JP-K45');
            $table->string('name')->comment('Tên lớp, VD: Tiếng Nhật K45 (N5)');
            $table->string('subject')->nullable()->comment('Môn học / Ngôn ngữ');
            $table->unsignedBigInteger('teacher_id')->nullable()->comment('Giáo viên chủ nhiệm (user)');
            $table->string('room')->nullable()->comment('Phòng học');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('max_students')->default(30);
            $table->enum('status', ['upcoming', 'active', 'finished', 'cancelled'])->default('upcoming');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('teacher_id')->references('id')->on('users')->nullOnDelete();
        });

        // Pivot: lớp - học viên
        Schema::create('classroom_student', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('classroom_id');
            $table->unsignedBigInteger('student_profile_id');
            $table->date('enrolled_at')->nullable();
            $table->enum('status', ['active', 'dropped', 'graduated'])->default('active');
            $table->timestamps();

            $table->foreign('classroom_id')->references('id')->on('classrooms')->cascadeOnDelete();
            $table->foreign('student_profile_id')->references('id')->on('student_profiles')->cascadeOnDelete();
            $table->unique(['classroom_id', 'student_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classroom_student');
        Schema::dropIfExists('classrooms');
    }
};

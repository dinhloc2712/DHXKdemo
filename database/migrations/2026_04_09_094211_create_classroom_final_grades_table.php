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
        Schema::create('classroom_final_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->decimal('score_30', 8, 2)->default(0);
            $table->decimal('score_50', 8, 2)->default(0);
            $table->decimal('score_20', 8, 2)->default(0);
            $table->decimal('total_score', 8, 2)->default(0);
            $table->json('config')->nullable(); // Lưu trữ các cột đã chọn
            $table->text('note')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['classroom_id', 'student_id']); // Mỗi học viên có 1 điểm tổng kết / lớp
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classroom_final_grades');
    }
};

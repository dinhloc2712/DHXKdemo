<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->date('session_date');
            $table->string('title');                  // Tiêu đề buổi học
            $table->text('content')->nullable();       // Nội dung chi tiết
            $table->string('topic')->nullable();       // Chủ đề / chương
            $table->integer('duration_minutes')->default(90); // Thời lượng (phút)
            $table->json('attachments')->nullable();   // Mảng path file đính kèm
            $table->text('notes')->nullable();         // Ghi chú
            $table->timestamps();

            $table->index(['classroom_id', 'session_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_sessions');
    }
};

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
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('title');                     // "Lịch khai giảng tuần 1 tháng 04/2026"
            $table->string('week_label')->nullable();    // "Tuần 1"
            $table->date('week_start')->nullable();      // Ngày bắt đầu tuần
            $table->date('week_end')->nullable();        // Ngày kết thúc tuần
            $table->text('notes')->nullable();           // Ghi chú chung
            $table->boolean('is_published')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};

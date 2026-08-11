<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bảng mẫu quy trình giảng dạy
        Schema::create('teaching_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('name');                  // Tên mẫu (VD: "Khóa Tiếng Nhật N5 - 20 buổi")
            $table->text('description')->nullable(); // Mô tả
            $table->timestamps();
        });

        // Các buổi trong mẫu
        Schema::create('teaching_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('teaching_templates')->cascadeOnDelete();
            $table->unsignedInteger('offset_days');  // Số ngày tính từ ngày bắt đầu (0, 2, 5, 7...)
            $table->string('title');
            $table->string('topic')->nullable();
            $table->text('content')->nullable();
            $table->unsignedInteger('duration_minutes')->default(90);
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['template_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_template_items');
        Schema::dropIfExists('teaching_templates');
    }
};

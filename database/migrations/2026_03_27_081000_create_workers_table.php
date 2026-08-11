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
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Họ và tên');
            $table->string('gender')->nullable()->comment('Giới tính (nam/nữ/khác)');
            $table->string('work_type')->nullable()->comment('Hình thức làm việc');
            $table->string('id_card')->nullable()->comment('Căn cước công dân');
            $table->string('phone')->nullable()->comment('Số điện thoại');
            $table->foreignId('job_posting_id')->nullable()->constrained('job_postings')->nullOnDelete()->comment('Liên kết tới tuyển dụng nào');
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete()->comment('Phòng ban');
            $table->foreignId('recruiter_id')->nullable()->constrained('users')->nullOnDelete()->comment('Nhân viên tuyển dụng');
            $table->string('source')->nullable()->comment('Nguồn từ ai');
            $table->string('status')->default('Đang chờ xử lý')->comment('Trạng thái');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};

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
        Schema::create('user_salary_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('official_salary', 15, 2)->nullable()->comment('Lương chính thức');
            $table->decimal('base_salary', 15, 2)->nullable()->comment('Lương cơ bản');
            $table->decimal('kpi_salary', 15, 2)->nullable()->comment('Lương chỉ tiêu');
            $table->decimal('default_bonus', 15, 2)->nullable()->comment('Thưởng');
            
            // Phụ cấp
            $table->decimal('position_allowance', 15, 2)->nullable()->comment('Phụ cấp: lương chức vụ');
            $table->decimal('responsibility_allowance', 15, 2)->nullable()->comment('Phụ cấp: lương trách nhiệm');
            $table->decimal('probation_allowance', 15, 2)->nullable()->comment('Phụ cấp: học việc');
            
            $table->decimal('paid_leave_days', 5, 2)->nullable()->default(12)->comment('Ngày phép tiêu chuẩn/năm');
            $table->decimal('health_insurance_percent', 5, 2)->nullable()->default(0)->comment('% Bảo hiểm y tế');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_salary_configs');
    }
};

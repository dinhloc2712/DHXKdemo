<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_salary_configs', function (Blueprint $table) {
            // Đổi tên ngữ nghĩa: paid_leave_days giờ là tháng thay vì năm (không cần thêm cột)
            // Thêm 2 cột số giờ tăng ca
            $table->decimal('overtime_normal_hours', 8, 2)->default(0)->after('paid_leave_days')
                ->comment('Số giờ tăng ca thường trong tháng');
            $table->decimal('overtime_holiday_hours', 8, 2)->default(0)->after('overtime_normal_hours')
                ->comment('Số giờ tăng ca lễ trong tháng');
        });
    }

    public function down(): void
    {
        Schema::table('user_salary_configs', function (Blueprint $table) {
            $table->dropColumn(['overtime_normal_hours', 'overtime_holiday_hours']);
        });
    }
};

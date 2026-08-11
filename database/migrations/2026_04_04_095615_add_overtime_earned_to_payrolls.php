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
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('overtime_normal_earned', 15, 2)->default(0)->after('base_day_earned')->comment('Lương tăng ca thường');
            $table->decimal('overtime_holiday_earned', 15, 2)->default(0)->after('overtime_normal_earned')->comment('Lương tăng ca lễ');
            $table->decimal('paid_leave_earned', 15, 2)->default(0)->after('overtime_holiday_earned')->comment('Lương ngày phép');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'overtime_normal_earned',
                'overtime_holiday_earned',
                'paid_leave_earned',
            ]);
        });
    }
};

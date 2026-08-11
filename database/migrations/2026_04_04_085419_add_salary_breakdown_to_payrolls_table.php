<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            // Snapshot cơ cấu lương tại thời điểm tính (từ salaryConfig)
            $table->decimal('official_salary', 15, 2)->default(0)->after('base_salary');
            $table->decimal('kpi_salary', 15, 2)->default(0)->after('official_salary');
            $table->decimal('default_bonus_config', 15, 2)->default(0)->after('kpi_salary');
            $table->decimal('position_allowance', 15, 2)->default(0)->after('default_bonus_config');
            $table->decimal('responsibility_allowance', 15, 2)->default(0)->after('position_allowance');

            // Giá trị đã tính theo công thực tế
            $table->decimal('position_earned', 15, 2)->default(0)->after('responsibility_allowance');
            $table->decimal('responsibility_earned', 15, 2)->default(0)->after('position_earned');
            $table->decimal('support_earned', 15, 2)->default(0)->after('responsibility_earned');
            $table->decimal('base_day_earned', 15, 2)->default(0)->after('support_earned');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'official_salary',
                'kpi_salary',
                'default_bonus_config',
                'position_allowance',
                'responsibility_allowance',
                'position_earned',
                'responsibility_earned',
                'support_earned',
                'base_day_earned',
            ]);
        });
    }
};

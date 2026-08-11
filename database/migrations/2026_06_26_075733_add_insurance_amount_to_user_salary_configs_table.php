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
        Schema::table('user_salary_configs', function (Blueprint $table) {
            $table->decimal('insurance_amount', 15, 2)->nullable()->default(0)->after('health_insurance_percent')->comment('Định mức đóng bảo hiểm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_salary_configs', function (Blueprint $table) {
            $table->dropColumn('insurance_amount');
        });
    }
};

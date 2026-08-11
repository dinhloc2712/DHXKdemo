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
        Schema::table('payroll_transactions', function (Blueprint $table) {
            $table->foreignId('fine_policy_id')->nullable()->after('payroll_id')->constrained('fine_policies')->onDelete('set null');
            $table->integer('occurrence_number')->nullable()->after('fine_policy_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_transactions', function (Blueprint $table) {
            $table->dropForeign(['fine_policy_id']);
            $table->dropColumn(['fine_policy_id', 'occurrence_number']);
        });
    }
};

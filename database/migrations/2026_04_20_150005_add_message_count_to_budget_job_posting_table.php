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
        Schema::table('budget_job_posting', function (Blueprint $table) {
            $table->integer('message_count')->default(0)->after('spent_budget');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budget_job_posting', function (Blueprint $table) {
            $table->dropColumn('message_count');
        });
    }
};

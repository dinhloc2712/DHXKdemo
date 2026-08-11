<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modify the type ENUM column to support 'compensatory'
        DB::statement("ALTER TABLE leave_requests MODIFY COLUMN type ENUM('paid', 'unpaid', 'late', 'overtime', 'attendance_clarification', 'business_trip', 'compensatory') NOT NULL");

        // 2. Add extra worked period fields
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->date('worked_date')->nullable();
            $table->time('worked_from')->nullable();
            $table->time('worked_to')->nullable();
            $table->text('work_content')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop the added columns
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropColumn(['worked_date', 'worked_from', 'worked_to', 'work_content']);
        });

        // 2. Revert the type ENUM column
        DB::statement("ALTER TABLE leave_requests MODIFY COLUMN type ENUM('paid', 'unpaid', 'late', 'overtime', 'attendance_clarification', 'business_trip') NOT NULL");
    }
};

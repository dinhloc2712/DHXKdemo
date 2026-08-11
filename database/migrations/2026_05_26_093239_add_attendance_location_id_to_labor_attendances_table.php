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
        Schema::table('labor_attendances', function (Blueprint $table) {
            $table->foreignId('attendance_location_id')
                ->nullable()
                ->after('work_shift_labor_id')
                ->constrained('attendance_locations')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('labor_attendances', function (Blueprint $table) {
            $table->dropForeign(['attendance_location_id']);
            $table->dropColumn('attendance_location_id');
        });
    }
};

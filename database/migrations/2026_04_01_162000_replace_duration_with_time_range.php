<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // teaching_template_items
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn('duration_minutes');
            $table->time('start_time')->nullable()->after('day_of_week');
            $table->time('end_time')->nullable()->after('start_time');
        });

        // teaching_sessions
        Schema::table('teaching_sessions', function (Blueprint $table) {
            $table->dropColumn('duration_minutes');
            $table->time('start_time')->nullable()->after('session_date');
            $table->time('end_time')->nullable()->after('start_time');
        });
    }

    public function down(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
            $table->unsignedInteger('duration_minutes')->default(90);
        });
        Schema::table('teaching_sessions', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
            $table->unsignedInteger('duration_minutes')->default(90);
        });
    }
};

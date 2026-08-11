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
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn(['week_number', 'day_of_week', 'start_time', 'end_time', 'topic']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->integer('week_number')->nullable()->after('id');
            $table->string('day_of_week')->nullable()->after('week_number');
            $table->time('start_time')->nullable()->after('sort_order');
            $table->time('end_time')->nullable()->after('start_time');
            $table->string('topic')->nullable()->after('title');
        });
    }
};

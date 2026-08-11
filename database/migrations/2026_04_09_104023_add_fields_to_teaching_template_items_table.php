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
            $table->string('performer')->nullable()->after('title');
            $table->unsignedInteger('duration_minutes')->nullable()->after('content');
            $table->text('control')->nullable()->after('duration_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn(['performer', 'duration_minutes', 'control']);
        });
    }
};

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
        Schema::table('teaching_progress_sessions', function (Blueprint $table) {
            $table->text('practice_exercises')->nullable()->after('progress_content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teaching_progress_sessions', function (Blueprint $table) {
            $table->dropColumn('practice_exercises');
        });
    }
};

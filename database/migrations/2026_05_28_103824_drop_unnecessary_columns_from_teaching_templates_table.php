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
        Schema::table('teaching_templates', function (Blueprint $table) {
            $table->dropForeign(['teaching_progress_id']);
            $table->dropColumn(['language', 'level', 'teaching_progress_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teaching_templates', function (Blueprint $table) {
            $table->string('language')->nullable()->after('description');
            $table->string('level')->nullable()->after('language');
            $table->unsignedBigInteger('teaching_progress_id')->nullable()->after('level')->foreign('teaching_progress_id')->references('id')->on('teaching_progresses')->onDelete('set null');
        });
    }
};

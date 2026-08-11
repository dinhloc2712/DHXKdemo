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
        Schema::table('teaching_progress', function (Blueprint $table) {
            $table->unsignedBigInteger('teaching_template_id')->nullable()->after('content')->foreign('teaching_template_id')->references('id')->on('teaching_templates')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teaching_progress', function (Blueprint $table) {
            $table->dropForeign(['teaching_template_id']);
            $table->dropColumn('teaching_template_id');
        });
    }
};

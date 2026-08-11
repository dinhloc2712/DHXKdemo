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
            $table->foreignId('teaching_template_session_id')
                ->nullable()
                ->after('template_id')
                ->constrained('teaching_template_sessions')
                ->cascadeOnDelete();
            
            // template_id might become redundant, but we'll make it nullable for now
            $table->foreignId('template_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropForeign(['teaching_template_session_id']);
            $table->dropColumn('teaching_template_session_id');
            $table->foreignId('template_id')->nullable(false)->change();
        });
    }
};

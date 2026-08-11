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
        Schema::create('teaching_progress_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teaching_progress_id')->constrained('teaching_progress')->cascadeOnDelete();
            $table->string('session_name');
            $table->text('progress_content')->nullable();
            $table->string('performer')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teaching_progress_sessions');
    }
};

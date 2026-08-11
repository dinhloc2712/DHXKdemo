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
        // Drop teaching_session_items table first
        Schema::dropIfExists('teaching_session_items');

        // Restructure teaching_sessions table
        Schema::table('teaching_sessions', function (Blueprint $table) {
            // Remove old columns
            $table->dropColumn(['start_time', 'end_time', 'duration_minutes', 'control', 'topic', 'attachments', 'notes', 'content']);
            
            // Add new columns
            $table->string('session_name')->nullable()->after('session_date');
            $table->text('progress_content')->nullable()->after('title');
            $table->text('practice_exercises')->nullable()->after('progress_content');
            $table->integer('sort_order')->nullable()->after('performer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse teaching_sessions changes
        Schema::table('teaching_sessions', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn(['session_name', 'progress_content', 'practice_exercises', 'sort_order']);
            
            // Add back old columns
            $table->time('start_time')->nullable()->after('session_date');
            $table->time('end_time')->nullable()->after('start_time');
            $table->integer('duration_minutes')->nullable()->after('title');
            $table->text('control')->nullable()->after('duration_minutes');
            $table->string('topic')->nullable()->after('control');
            $table->json('attachments')->nullable()->after('topic');
            $table->text('notes')->nullable()->after('attachments');
            $table->text('content')->nullable()->after('notes');
        });

        // Recreate teaching_session_items table
        Schema::create('teaching_session_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teaching_session_id')->nullable();
            $table->string('title');
            $table->string('performer')->nullable();
            $table->text('content')->nullable();
            $table->text('materials')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->string('control')->nullable();
            $table->text('notes')->nullable();
            $table->json('attachments')->nullable();
            $table->integer('sort_order')->nullable();
            $table->timestamps();
            
            $table->foreign('teaching_session_id')->references('id')->on('teaching_sessions')->onDelete('cascade');
        });
    }
};

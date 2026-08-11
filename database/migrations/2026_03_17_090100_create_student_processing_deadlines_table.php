<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_processing_deadlines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('deadline_type', 80)->nullable()->comment('interview, language_check, soft_file, original_file, embassy_submit, visa_apply, coe_result, visa_result, departure, enrollment');
            $table->string('title');
            $table->date('due_date')->index();
            $table->timestamp('completed_at')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_profile_id', 'completed_at', 'due_date'], 'student_deadlines_student_status_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_processing_deadlines');
    }
};

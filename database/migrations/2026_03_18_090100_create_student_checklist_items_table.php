<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->enum('status', ['missing', 'need_more', 'completed'])->default('missing')->index();
            $table->text('note')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('attachments')->nullable()->comment('Danh sách file đính kèm theo từng mục checklist');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_checklist_items');
    }
};

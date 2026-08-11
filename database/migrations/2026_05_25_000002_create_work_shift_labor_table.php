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
        Schema::create('work_shift_labor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('worker_id');
            $table->foreignId('work_shifts_labor_id')->constrained('work_shifts_labor')->onDelete('cascade');
            $table->tinyInteger('day_of_week')->comment('0=Sunday, 1=Monday, ..., 6=Saturday');
            $table->boolean('is_online')->default(false);
            $table->timestamps();

            // Prevent duplicate entries for the same worker, on the same day, for the same shift
            $table->unique(['worker_id', 'work_shifts_labor_id', 'day_of_week'], 'wsl_worker_shift_day_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_shift_labor');
    }
};

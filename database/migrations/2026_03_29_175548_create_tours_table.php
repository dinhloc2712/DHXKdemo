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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('tour_code')->unique();
            $table->string('name');
            $table->enum('type', ['DOMESTIC', 'OUTBOUND'])->default('DOMESTIC');
            $table->date('departure_date');
            $table->string('duration');
            $table->decimal('price', 15, 2);
            $table->integer('max_participants');
            $table->enum('status', ['open', 'operating', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};

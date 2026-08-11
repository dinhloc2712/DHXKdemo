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
        Schema::create('tour_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->unique()->constrained('tours')->onDelete('cascade');
            $table->string('customer_name');
            $table->string('phone');
            $table->string('id_card')->nullable(); // CCCD
            $table->integer('adult_count')->default(1);
            $table->integer('child_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_groups');
    }
};

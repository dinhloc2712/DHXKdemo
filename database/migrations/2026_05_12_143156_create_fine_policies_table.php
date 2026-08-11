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
        Schema::create('fine_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('fine_amounts')->comment('Array of fine amounts for each occurrence');
            $table->decimal('max_fine', 15, 2)->default(0)->comment('Default fine for occurrences beyond the defined array');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fine_policies');
    }
};

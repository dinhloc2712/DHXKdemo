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
        Schema::table('fine_policies', function (Blueprint $table) {
            $table->json('fine_amounts')->nullable()->change();
            $table->decimal('max_fine', 15, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fine_policies', function (Blueprint $table) {
            $table->json('fine_amounts')->nullable(false)->change();
            $table->decimal('max_fine', 15, 2)->nullable(false)->change();
        });
    }
};

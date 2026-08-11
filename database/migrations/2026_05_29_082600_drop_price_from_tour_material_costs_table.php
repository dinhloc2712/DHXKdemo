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
        Schema::table('tour_material_costs', function (Blueprint $table) {
            if (Schema::hasColumn('tour_material_costs', 'price')) {
                $table->dropColumn('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_material_costs', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->default(0);
        });
    }
};

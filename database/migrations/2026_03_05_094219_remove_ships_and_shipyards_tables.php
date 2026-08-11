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
        // Drop foreign keys in proposals
        Schema::table('proposals', function (Blueprint $table) {
            if (Schema::hasColumn('proposals', 'ship_id')) {
                $table->dropForeign(['ship_id']);
                $table->dropColumn('ship_id');
            }
        });

        // Drop foreign keys in inspections
        Schema::table('inspections', function (Blueprint $table) {
            if (Schema::hasColumn('inspections', 'ship_id')) {
                $table->dropForeign(['ship_id']);
                $table->dropColumn('ship_id');
            }
        });

        // Drop ship_user pivot table
        Schema::dropIfExists('ship_user');

        // Drop ships and shipyards
        Schema::dropIfExists('ships');
        Schema::dropIfExists('shipyards');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We won't reconstruct these tables in down() as this is a permanent removal.
    }
};

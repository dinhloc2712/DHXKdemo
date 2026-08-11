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
        Schema::table('tour_groups', function (Blueprint $table) {
            $table->dropForeign(['tour_id']);
            $table->dropUnique(['tour_id']);
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('cascade');
            $table->integer('infant_count')->default(0)->after('child_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_groups', function (Blueprint $table) {
            $table->dropForeign(['tour_id']);
            $table->unique(['tour_id']);
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('cascade');
            $table->dropColumn('infant_count');
        });
    }
};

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
        Schema::table('workers', function (Blueprint $table) {
            $table->foreignId('factory_id')->nullable()->constrained('factories')->nullOnDelete();
            $table->text('evaluation')->nullable();
            $table->string('charge_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->dropForeign(['factory_id']);
            $table->dropColumn(['factory_id', 'evaluation', 'charge_time']);
        });
    }
};

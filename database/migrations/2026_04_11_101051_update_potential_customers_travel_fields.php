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
        Schema::table('potential_customers', function (Blueprint $table) {
            $table->renameColumn('interview_time', 'departure_time');
            $table->dropColumn('interview_result');
            $table->string('departure_location')->nullable()->after('address');
            $table->string('destination_location')->nullable()->after('departure_location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('potential_customers', function (Blueprint $table) {
            $table->renameColumn('departure_time', 'interview_time');
            $table->text('interview_result')->nullable();
            $table->dropColumn(['departure_location', 'destination_location']);
        });
    }
};

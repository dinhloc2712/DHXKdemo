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
        Schema::table('warehouse_records', function (Blueprint $table) {
            $table->foreignId('student_profile_id')->nullable()->after('warehouse_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warehouse_records', function (Blueprint $table) {
            $table->dropForeign(['student_profile_id']);
            $table->dropColumn('student_profile_id');
        });
    }
};

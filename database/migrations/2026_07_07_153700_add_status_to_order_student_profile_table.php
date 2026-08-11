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
        Schema::table('order_student_profile', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('student_profile_id')->comment('Trạng thái: pending, passed, failed, reserve');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_student_profile', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

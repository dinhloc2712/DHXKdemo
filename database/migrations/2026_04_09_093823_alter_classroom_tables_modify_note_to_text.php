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
        Schema::table('classroom_attendances', function (Blueprint $table) {
            $table->text('note')->nullable()->change();
        });
        Schema::table('classroom_attendance_students', function (Blueprint $table) {
            $table->text('note')->nullable()->change();
        });
        Schema::table('classroom_grades', function (Blueprint $table) {
            $table->text('note')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classroom_attendances', function (Blueprint $table) {
            $table->string('note')->nullable()->change();
        });
        Schema::table('classroom_attendance_students', function (Blueprint $table) {
            $table->string('note')->nullable()->change();
        });
        Schema::table('classroom_grades', function (Blueprint $table) {
            $table->string('note')->nullable()->change();
        });
    }
};

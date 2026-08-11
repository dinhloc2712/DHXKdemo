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
            $table->unsignedBigInteger('converted_to_student_id')->nullable()->after('status')->comment('Lưu ID của hồ sơ StudentProfile nếu đã chuyển đổi');
            
            // Optional: You could add a foreign key if student_profiles table exists and uses id
            // $table->foreign('converted_to_student_id')->references('id')->on('student_profiles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            // $table->dropForeign(['converted_to_student_id']);
            $table->dropColumn('converted_to_student_id');
        });
    }
};

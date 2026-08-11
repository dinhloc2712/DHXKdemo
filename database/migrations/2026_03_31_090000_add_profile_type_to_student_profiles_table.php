<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('profile_type', 20)
                ->default('processing')
                ->after('student_code')
                ->index()
                ->comment('processing: hồ sơ du học, language: học viên học tiếng');
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn('profile_type');
        });
    }
};

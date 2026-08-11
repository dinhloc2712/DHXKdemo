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
        Schema::table('student_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('student_profiles', 'parent_name')) {
                $table->dropColumn('parent_name');
            }
            if (Schema::hasColumn('student_profiles', 'parent_phone')) {
                $table->dropColumn('parent_phone');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('parent_name')->nullable()->after('address');
            $table->string('parent_phone', 30)->nullable()->after('parent_name');
        });
    }
};

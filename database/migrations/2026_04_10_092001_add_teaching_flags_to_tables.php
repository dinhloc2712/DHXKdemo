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
        Schema::table('roles', function (Blueprint $table) {
            $table->boolean('is_teaching')->default(false)->after('name');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->boolean('is_teaching')->default(false)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('is_teaching');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('is_teaching');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('workers', 'input_department_id')) {
            Schema::table('workers', function (Blueprint $table) {
                $table->dropColumn('input_department_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->unsignedBigInteger('input_department_id')->nullable()->after('department_id');
        });
    }
};

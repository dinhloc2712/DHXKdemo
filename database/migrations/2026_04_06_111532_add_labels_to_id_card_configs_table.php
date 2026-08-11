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
        Schema::table('id_card_configs', function (Blueprint $table) {
            $table->string('label_birth_place')->default('出身地:');
            $table->string('label_birth_year')->default('年生:');
            $table->string('label_student_code')->default('コード:');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('id_card_configs', function (Blueprint $table) {
            $table->dropColumn(['label_birth_place', 'label_birth_year', 'label_student_code']);
        });
    }
};

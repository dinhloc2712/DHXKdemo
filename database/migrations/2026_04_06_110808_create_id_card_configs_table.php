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
        Schema::create('id_card_configs', function (Blueprint $table) {
            $table->id();
            $table->string('market')->nullable()->comment('Thị trường (VD: Nhật Bản, Hàn Quốc, ...)');
            $table->string('company_name')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_hotline')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('bg_color')->nullable()->default('#0084c8');
            $table->boolean('show_foreign_name')->default(true);
            $table->boolean('show_birth_place')->default(true);
            $table->boolean('show_birth_year')->default(true);
            $table->boolean('show_student_code')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('id_card_configs');
    }
};

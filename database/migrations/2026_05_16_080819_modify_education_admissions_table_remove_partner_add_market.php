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
        Schema::table('education_admissions', function (Blueprint $table) {
            $table->dropForeign(['education_partner_id']);
            $table->dropColumn('education_partner_id');
            $table->string('market')->nullable()->after('id')->comment('Thị trường');
        });
    }

    public function down(): void
    {
        Schema::table('education_admissions', function (Blueprint $table) {
            $table->unsignedBigInteger('education_partner_id')->nullable()->after('id');
            $table->foreign('education_partner_id')->references('id')->on('education_partners')->onDelete('cascade');
            $table->dropColumn('market');
        });
    }
};

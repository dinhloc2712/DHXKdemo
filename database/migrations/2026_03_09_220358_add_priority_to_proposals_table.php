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
        Schema::table('proposals', function (Blueprint $table) {
            $table->string('priority')->nullable()->default('normal')->after('status')->comment('Mức độ ưu tiên của đề xuất: very_low, low, normal, high, very_high ứng với Rất thấp, Thấp, Bình thường, Cao, Rất cao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn('priority');
        });
    }
};

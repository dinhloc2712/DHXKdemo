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
        Schema::table('tour_groups', function (Blueprint $table) {
            $table->string('status')->default('chưa liên hệ')->after('pickup_location')->comment('Trạng thái: chưa liên hệ, chưa thanh toán, đã thanh toán, không thanh toán, hủy');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tour_groups', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

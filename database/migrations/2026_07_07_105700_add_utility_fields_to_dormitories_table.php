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
        Schema::table('dormitories', function (Blueprint $table) {
            $table->integer('last_electricity_index')->default(0)->after('room_type')->comment('Chỉ số điện cũ / tháng trước');
            $table->integer('electricity_price')->default(3000)->after('last_electricity_index')->comment('Đơn giá điện (đ/kWh)');
            $table->integer('water_price')->default(50000)->after('electricity_price')->comment('Tiền nước mỗi người (đ)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dormitories', function (Blueprint $table) {
            $table->dropColumn(['last_electricity_index', 'electricity_price', 'water_price']);
        });
    }
};

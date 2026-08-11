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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('pnr_code', 20)->comment('Mã đặt chỗ');
            $table->enum('airline_code', ['VN', 'VJ', 'QH', 'VU'])
                ->comment('VN: Vietnam Airlines, VJ: Vietjet, QH: Bamboo, VU: Vietravel');
            $table->string('customer_name');
            $table->enum('status', ['issued', 'booked'])->default('booked')->comment('Trạng thái đặt chỗ');
            $table->string('itinerary', 50)->comment('Hành trình bay');
            $table->date('flight_date');
            $table->decimal('net_price', 15, 2)->default(0);
            $table->decimal('selling_price', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

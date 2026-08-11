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
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('customer_payment_status', ['paid', 'unpaid'])
                ->default('unpaid')
                ->comment('paid: Đã thu, unpaid: Chưa thu')
                ->after('selling_price');

            $table->enum('airline_payment_status', ['paid', 'debt'])
                ->default('debt')
                ->comment('paid: Đã trả, debt: Công nợ')
                ->after('customer_payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['customer_payment_status', 'airline_payment_status']);
        });
    }
};

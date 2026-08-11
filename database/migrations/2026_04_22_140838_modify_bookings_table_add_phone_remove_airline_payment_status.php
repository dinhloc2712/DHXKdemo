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
            $table->dropColumn('airline_payment_status');
            $table->string('phone')->nullable()->after('customer_name');
            $table->string('pnr_code')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('airline_payment_status', ['pending', 'paid'])->default('pending')->after('customer_payment_status');
            $table->dropColumn('phone');
            $table->string('pnr_code')->nullable(false)->change();
        });
    }
};

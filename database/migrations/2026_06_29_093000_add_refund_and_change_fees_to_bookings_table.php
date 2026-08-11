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
            if (!Schema::hasColumn('bookings', 'refund_amount')) {
                $table->decimal('refund_amount', 15, 2)->nullable()->default(0);
            }
            if (!Schema::hasColumn('bookings', 'change_fee')) {
                $table->decimal('change_fee', 15, 2)->nullable()->default(0);
            }
            if (!Schema::hasColumn('bookings', 'fund_fee')) {
                $table->decimal('fund_fee', 15, 2)->nullable()->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['refund_amount', 'change_fee', 'fund_fee']);
        });
    }
};

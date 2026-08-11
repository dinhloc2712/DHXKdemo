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
        Schema::table('tours', function (Blueprint $table) {
            if (!Schema::hasColumn('tours', 'deposit_payments')) {
                $table->json('deposit_payments')->nullable()->after('refund_amount');
            }
            if (!Schema::hasColumn('tours', 'payment_payments')) {
                $table->json('payment_payments')->nullable()->after('deposit_payments');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            if (Schema::hasColumn('tours', 'deposit_payments')) {
                $table->dropColumn('deposit_payments');
            }
            if (Schema::hasColumn('tours', 'payment_payments')) {
                $table->dropColumn('payment_payments');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Cập nhật ENUM cho cột customer_payment_status để hỗ trợ 'pending_refund' và 'refunded'
        DB::statement("ALTER TABLE bookings MODIFY COLUMN customer_payment_status ENUM('paid', 'unpaid', 'pending_approval', 'pending_refund', 'refunded') DEFAULT 'unpaid'");

        // 2. Thực hiện cập nhật dữ liệu cho booking có id = 201 theo yêu cầu
        DB::table('bookings')
            ->where('id', 201)
            ->update([
                'customer_payment_status' => 'pending_refund',
                'refund_amount'           => 800000,
                'updated_at'              => '2026-08-07 14:20:51',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE bookings MODIFY COLUMN customer_payment_status ENUM('paid', 'unpaid', 'pending_approval') DEFAULT 'unpaid'");
    }
};

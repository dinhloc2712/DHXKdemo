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
        Schema::create('payment_receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');
            $table->date('payment_date')->nullable()->comment('Ngày thu thực tế');
            $table->decimal('amount', 15, 2)->default(0);
            $table->enum('payment_method', ['bank_transfer', 'cash', 'installment'])
                ->default('cash')
                ->comment('bank_transfer: Chuyển khoản, cash: Tiền mặt, installment: Trả góp');
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_receipts');
    }
};

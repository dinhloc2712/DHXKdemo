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
        Schema::create('dormitory_utility_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dormitory_id')->constrained('dormitories')->onDelete('cascade');
            $table->string('billing_month', 7)->comment('Tháng tính tiền, định dạng YYYY-MM');
            $table->integer('old_electricity_index')->default(0)->comment('Chỉ số điện cũ');
            $table->integer('new_electricity_index')->default(0)->comment('Chỉ số điện mới');
            $table->integer('electricity_price')->default(3000)->comment('Đơn giá điện');
            $table->integer('water_price')->default(50000)->comment('Tiền nước mỗi người');
            $table->integer('total_amount')->default(0)->comment('Tổng tiền cả phòng');
            $table->json('details')->nullable()->comment('Thông tin chi tiết chia đều cho từng học viên');
            $table->timestamps();

            $table->unique(['dormitory_id', 'billing_month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dormitory_utility_bills');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Tên ngày nghỉ
            $table->date('date');                       // Ngày nghỉ
            $table->date('date_end')->nullable();       // Ngày kết thúc (nếu nghỉ nhiều ngày)
            $table->enum('type', ['national', 'company', 'other'])->default('company'); // Loại
            $table->text('note')->nullable();           // Ghi chú
            $table->boolean('is_recurring')->default(false); // Lặp lại hàng năm không?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_holidays');
    }
};

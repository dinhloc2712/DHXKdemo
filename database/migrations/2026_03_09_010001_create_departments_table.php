<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Tên phòng ban');
            $table->string('code')->nullable()->unique()->comment('Mã phòng ban');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete()->comment('Chi nhánh');
            $table->string('manager_name')->nullable()->comment('Tên trưởng phòng');
            $table->boolean('is_active')->default(true)->comment('Trạng thái hoạt động');
            $table->text('notes')->nullable()->comment('Ghi chú');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};

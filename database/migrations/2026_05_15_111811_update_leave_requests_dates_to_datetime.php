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
        // Đổi start_date và end_date từ date -> datetime
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dateTime('start_date')->change();
            $table->dateTime('end_date')->change();
        });

        // Thêm giá trị 'late' vào enum type
        DB::statement("ALTER TABLE leave_requests MODIFY COLUMN type ENUM('paid', 'unpaid', 'late') NOT NULL DEFAULT 'paid'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->date('start_date')->change();
            $table->date('end_date')->change();
        });

        DB::statement("ALTER TABLE leave_requests MODIFY COLUMN type ENUM('paid', 'unpaid') NOT NULL DEFAULT 'paid'");
    }
};

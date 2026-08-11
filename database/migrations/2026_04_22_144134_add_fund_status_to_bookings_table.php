<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('fund_status', ['chua_xuat', 'da_xuat'])
                ->default('chua_xuat')
                ->after('ticket_fund_id')
                ->comment('chua_xuat = chưa xuất quỹ, da_xuat = đã xuất quỹ');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('fund_status');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dateTime('end_date')->nullable()->change();
            $table->decimal('total_days', 8, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dateTime('end_date')->nullable(false)->change();
            $table->decimal('total_days', 8, 2)->nullable(false)->change();
        });
    }
};

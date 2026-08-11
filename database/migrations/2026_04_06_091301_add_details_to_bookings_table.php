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
            $table->string('seller_name')->nullable()->after('id');
            $table->unsignedTinyInteger('trip_type')->default(1)->comment('1: Một chiều, 2: Khứ hồi');
            $table->text('note')->nullable();
            $table->enum('ticket_type', ['domestic', 'international'])->default('domestic')->comment('Loại vé: Nội địa hoặc Quốc tế');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['seller_name', 'trip_type', 'note']);
        });
    }
};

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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('service_id')
                ->constrained('services', 'id')
                ->onDelete('cascade');

            $table->foreignId('customer_id')
                ->constrained('users', 'id')
                ->onDelete('cascade');

            $table->foreignId('referrer_id')
                ->nullable()
                ->constrained('users', 'id')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['referrer_id']);

            $table->dropColumn(['service_id', 'customer_id', 'referrer_id']);
        });
    }
};

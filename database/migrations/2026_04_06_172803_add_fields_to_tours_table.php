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
        Schema::table('tours', function (Blueprint $table) {
            $table->decimal('web_price', 15, 2)->nullable()->after('id');
            $table->string('customer_name')->nullable()->after('web_price');
            $table->string('phone', 20)->nullable()->after('customer_name');
            $table->string('destination')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['web_price', 'customer_name', 'phone', 'destination']);
        });
    }
};

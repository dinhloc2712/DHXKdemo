<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Convert existing plain text rows to valid JSON arrays
        $bookings = \Illuminate\Support\Facades\DB::table('bookings')->get();
        foreach ($bookings as $booking) {
            $name = $booking->customer_name;
            if ($name === null) {
                $name = '';
            }
            
            $decoded = json_decode($name, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                // Convert plain text to JSON format
                $jsonValue = json_encode([['name' => $name, 'cccd' => '']]);
                \Illuminate\Support\Facades\DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update(['customer_name' => $jsonValue]);
            }
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->json('customer_name')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('customer_name', 255)->change();
        });
    }
};

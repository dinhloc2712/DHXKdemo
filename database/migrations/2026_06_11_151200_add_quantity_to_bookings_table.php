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
        // 1. Add column and change type
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('quantity')->default(1)->after('airline_code');
            $table->json('customer_name')->change();
        });

        // 2. Convert existing plain text customer names to JSON array format
        $bookings = DB::table('bookings')->get();
        foreach ($bookings as $booking) {
            $name = $booking->customer_name;
            if ($name !== null && $name !== '') {
                $trimmed = trim($name);
                // Check if it is not already a JSON array
                if (!str_starts_with($trimmed, '[')) {
                    $json = json_encode([['name' => $trimmed, 'cccd' => '']]);
                    DB::table('bookings')->where('id', $booking->id)->update(['customer_name' => $json]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Convert JSON back to plain text customer name
        $bookings = DB::table('bookings')->get();
        foreach ($bookings as $booking) {
            $name = $booking->customer_name;
            if ($name !== null && $name !== '') {
                $trimmed = trim($name);
                if (str_starts_with($trimmed, '[')) {
                    $decoded = json_decode($trimmed, true);
                    if (is_array($decoded) && isset($decoded[0]['name'])) {
                        DB::table('bookings')->where('id', $booking->id)->update(['customer_name' => $decoded[0]['name']]);
                    }
                }
            }
        }

        // 2. Revert column changes
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('customer_name')->change();
            $table->dropColumn('quantity');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Chuyển đơn giá vật tư từ warehouse_records.in_data sang tour_material_costs.prices_data
     * để tránh xung đột với logic tính tồn kho (in_data dùng cho số lượng nhập).
     */
    public function up(): void
    {
        // 1. Thêm cột prices_data vào tour_material_costs
        Schema::table('tour_material_costs', function (Blueprint $table) {
            $table->json('prices_data')->nullable()->after('warehouse_record_id');
        });

        // 2. Migrate dữ liệu: chuyển in_data (chứa giá) từ warehouse_records sang prices_data
        $materialCosts = DB::table('tour_material_costs')
            ->join('warehouse_records', 'tour_material_costs.warehouse_record_id', '=', 'warehouse_records.id')
            ->select('tour_material_costs.id', 'warehouse_records.id as wr_id', 'warehouse_records.in_data')
            ->get();

        foreach ($materialCosts as $mc) {
            $inData = json_decode($mc->in_data, true);

            // Nếu in_data có dữ liệu (chứa giá), chuyển sang prices_data
            if (!empty($inData)) {
                DB::table('tour_material_costs')
                    ->where('id', $mc->id)
                    ->update(['prices_data' => json_encode($inData)]);

                // Reset in_data về [] (phiếu xuất không có nhập)
                DB::table('warehouse_records')
                    ->where('id', $mc->wr_id)
                    ->update(['in_data' => json_encode([])]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Chuyển ngược prices_data về warehouse_records.in_data
        $materialCosts = DB::table('tour_material_costs')
            ->whereNotNull('prices_data')
            ->get();

        foreach ($materialCosts as $mc) {
            $pricesData = json_decode($mc->prices_data, true);
            if (!empty($pricesData)) {
                DB::table('warehouse_records')
                    ->where('id', $mc->warehouse_record_id)
                    ->update(['in_data' => json_encode($pricesData)]);
            }
        }

        Schema::table('tour_material_costs', function (Blueprint $table) {
            $table->dropColumn('prices_data');
        });
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourMaterialCost extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'warehouse_record_id',
        'prices_data',
        'total_price',
    ];

    protected $casts = [
        'prices_data' => 'array',
        'total_price' => 'decimal:2',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function warehouseRecord()
    {
        return $this->belongsTo(WarehouseRecord::class);
    }
}

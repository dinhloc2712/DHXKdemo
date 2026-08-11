<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DormitoryUtilityBill extends Model
{
    use HasFactory;

    protected $fillable = [
        'dormitory_id',
        'billing_month',
        'old_electricity_index',
        'new_electricity_index',
        'electricity_price',
        'water_price',
        'total_amount',
        'details',
    ];

    protected $casts = [
        'details' => 'array',
    ];

    public function dormitory()
    {
        return $this->belongsTo(Dormitory::class, 'dormitory_id');
    }
}

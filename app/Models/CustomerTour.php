<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerTour extends Model
{
    protected $fillable = [
        'tour_customer_id',
        'name',
        'birthday',
        'phone',
        'address',
    ];

    protected $casts = [
        'birthday' => 'date',
    ];

    public function tourCustomer()
    {
        return $this->belongsTo(TourCustomer::class);
    }
}

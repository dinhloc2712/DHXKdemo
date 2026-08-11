<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourCustomer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'tour_id',
        'email',
        'gender',
        'id_card',
        'department_id',
        'user_id',
        'source',
        'status',
        'deposit_amount',
        'departure_time',
        'departure_location',
        'destination_location',
        'note',
        'evaluation',
        'address',
        'call_description',
        'pickup_location',
        'adult_count',
        'child_count',
        'infant_count',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'contact_date' => 'date',
        'adult_count' => 'integer',
        'child_count' => 'integer',
        'infant_count' => 'integer',
        'deposit_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function customerTours()
    {
        return $this->hasMany(CustomerTour::class, 'tour_customer_id');
    }
}

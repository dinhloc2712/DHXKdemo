<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketCustomer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'type',
        'email',
        'gender',
        'id_card',
        'department_id',
        'user_id',
        'source',
        'status',
        'departure_time',
        'departure_location',
        'destination_location',
        'note',
        'evaluation',
        'address',
        'call_description',
        'contact_date',
        'pax',
        'referrer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}

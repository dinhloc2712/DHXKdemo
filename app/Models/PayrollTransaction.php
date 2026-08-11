<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'payroll_id',
        'fine_policy_id',
        'type',
        'amount',
        'transaction_date',
        'occurrence_number',
        'description',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
        'occurrence_number' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function finePolicy()
    {
        return $this->belongsTo(FinePolicy::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinePolicy extends Model
{
    protected $fillable = [
        'name',
        'fine_amounts',
        'max_fine',
    ];

    protected $casts = [
        'fine_amounts' => 'array',
        'max_fine' => 'decimal:2',
    ];

    public function transactions()
    {
        return $this->hasMany(PayrollTransaction::class);
    }
}

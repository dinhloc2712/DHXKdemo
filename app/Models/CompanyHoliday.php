<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyHoliday extends Model
{
    protected $fillable = [
        'name',
        'date',
        'date_end',
        'type',
        'note',
        'is_recurring',
    ];

    protected $casts = [
        'date'         => 'date',
        'date_end'     => 'date',
        'is_recurring' => 'boolean',
    ];

    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'national' => 'danger',
            'company'  => 'primary',
            default    => 'secondary',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'national' => 'Lễ quốc gia',
            'company'  => 'Nghỉ công ty',
            default    => 'Khác',
        };
    }
}

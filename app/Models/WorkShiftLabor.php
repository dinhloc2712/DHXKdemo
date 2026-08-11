<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkShiftLabor extends Model
{
    use HasFactory;

    protected $table = 'work_shifts_labor';

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'early_leave_tolerance_minutes',
        'late_tolerance_minutes',
        'is_overtime',
        'is_active',
    ];

    protected $casts = [
        'is_overtime' => 'boolean',
        'is_active'   => 'boolean',
        'early_leave_tolerance_minutes' => 'integer',
        'late_tolerance_minutes'        => 'integer',
    ];
}

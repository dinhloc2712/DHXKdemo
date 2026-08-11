<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'early_leave_tolerance_minutes',
        'late_tolerance_minutes',
        'is_overtime',
        'is_active',
    ];

    /**
     * Get the users assigned to this work shift.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'work_shift_user')
                    ->withPivot('day_of_week', 'is_online')
                    ->withTimestamps();
    }
}

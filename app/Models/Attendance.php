<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'work_shift_id',
        'attendance_location_id',
        'check_in',
        'check_out',
        'status', // 'on_time', 'late', 'early_leave', 'absent'
        'note',
        'latitude',
        'longitude',
        'image_check_in',
        'image_check_out',
        'is_teaching',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workShift()
    {
        return $this->belongsTo(WorkShift::class);
    }

    public function location()
    {
        return $this->belongsTo(AttendanceLocation::class, 'attendance_location_id');
    }
}

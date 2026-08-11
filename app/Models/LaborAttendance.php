<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaborAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_id',
        'date',
        'work_shift_labor_id',
        'attendance_location_id',
        'check_in',
        'check_out',
        'status', // 'on_time', 'late', 'early_leave', 'absent'
        'note',
        'latitude',
        'longitude',
        'image_check_in',
        'image_check_out',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'date' => 'date',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function workShiftLabor()
    {
        return $this->belongsTo(WorkShiftLabor::class, 'work_shift_labor_id');
    }

    public function attendanceLocation()
    {
        return $this->belongsTo(AttendanceLocation::class, 'attendance_location_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassroomAttendance extends Model
{
    protected $fillable = ['classroom_id', 'date', 'session', 'note', 'recorded_by'];

    protected $casts = ['date' => 'date'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function attendanceStudents()
    {
        return $this->hasMany(ClassroomAttendanceStudent::class, 'attendance_id');
    }

    // Thống kê nhanh
    public function getPresentCountAttribute(): int
    {
        return $this->attendanceStudents->where('status', 'present')->count();
    }

    public function getAbsentCountAttribute(): int
    {
        return $this->attendanceStudents->where('status', 'absent')->count();
    }

    public function getLateCountAttribute(): int
    {
        return $this->attendanceStudents->where('status', 'late')->count();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassroomAttendanceStudent extends Model
{
    protected $table = 'classroom_attendance_students';

    protected $fillable = ['attendance_id', 'student_id', 'status', 'note'];

    public function attendance()
    {
        return $this->belongsTo(ClassroomAttendance::class, 'attendance_id');
    }

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'present' => 'Có mặt',
            'late'    => 'Đi trễ',
            'absent'  => 'Vắng',
            default   => $this->status,
        };
    }
}

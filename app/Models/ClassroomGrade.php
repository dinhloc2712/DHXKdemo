<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassroomGrade extends Model
{
    protected $fillable = [
        'classroom_id', 'student_id', 'classroom_grades_config_id', 'grade_type',
        'scores', 'graded_at', 'note', 'recorded_by',
    ];

    protected $casts = [
        'graded_at' => 'date',
        'scores' => 'array'
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function config()
    {
        return $this->belongsTo(ClassroomGradesConfig::class, 'classroom_grades_config_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->grade_type ?: '—';
    }
}

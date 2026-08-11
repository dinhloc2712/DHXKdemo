<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassroomFinalGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'student_id',
        'score_30',
        'score_50',
        'score_20',
        'total_score',
        'config',
        'details',
        'note',
        'recorded_by',
    ];

    protected $casts = [
        'config' => 'array',
        'details' => 'array',
        'score_30' => 'float',
        'score_50' => 'float',
        'score_20' => 'float',
        'total_score' => 'float',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

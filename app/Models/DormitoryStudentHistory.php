<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DormitoryStudentHistory extends Model
{
    use HasFactory;

    protected $table = 'dormitory_student_histories';

    protected $fillable = [
        'dormitory_id',
        'student_profile_id',
        'check_in_date',
        'check_out_date',
        'status',
        'note',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
    ];

    public function dormitory()
    {
        return $this->belongsTo(Dormitory::class, 'dormitory_id');
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }
}

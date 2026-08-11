<?php

namespace App\Models;

use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProcessingDeadline extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_profile_id',
        'deadline_type',
        'title',
        'due_date',
        'completed_at',
        'note',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getDaysLeftAttribute(): ?int
    {
        if (!$this->due_date || $this->completed_at) {
            return null;
        }

        return now()->startOfDay()->diffInDays($this->due_date->startOfDay(), false);
    }

    public function getDeadlineClassAttribute(): string
    {
        $daysLeft = $this->days_left;
        $class = 'deadline-safe';

        if ($daysLeft !== null) {
            if ($daysLeft < 0) {
                $class = 'deadline-overdue';
            } elseif ($daysLeft === 0) {
                $class = 'deadline-today';
            } elseif ($daysLeft <= 2) {
                $class = 'deadline-critical';
            } elseif ($daysLeft <= 7) {
                $class = 'deadline-warning';
            } elseif ($daysLeft <= 14) {
                $class = 'deadline-watch';
            }
        }

        return $class;
    }
}


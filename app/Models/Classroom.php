<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classroom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'subject',
        'teacher_id',
        'room',
        'shift',
        'start_date',
        'end_date',
        'max_students',
        'status',
        'actual_progress',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // ── Quan hệ ────────────────────────────────────────────

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(StudentProfile::class, 'classroom_student')
            ->withPivot('enrolled_at', 'status', 'attitude')
            ->withTimestamps();
    }

    public function activeStudents()
    {
        return $this->students()->wherePivot('status', 'active');
    }

    public function attendances()
    {
        return $this->hasMany(ClassroomAttendance::class);
    }

    public function grades()
    {
        return $this->hasMany(ClassroomGrade::class);
    }

    public function teachingSessions()
    {
        return $this->hasMany(TeachingSession::class);
    }

    // ── Accessor ───────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'upcoming' => 'Sắp khai giảng',
            'active' => 'Đang học',
            'finished' => 'Đã kết thúc',
            'cancelled' => 'Đã hủy',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'upcoming' => 'warning',
            'active' => 'success',
            'finished' => 'secondary',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    public function getProgressAttribute(): int
    {
        if (! $this->start_date || ! $this->end_date) {
            return 0;
        }
        $total = $this->start_date->diffInDays($this->end_date);
        if ($total <= 0) {
            return 100;
        }
        $elapsed = $this->start_date->diffInDays(now());

        return min(100, (int) round(($elapsed / $total) * 100));
    }

    protected static function booted()
    {
        static::saving(function ($classroom) {
            if (in_array($classroom->status, ['active', 'upcoming']) && $classroom->end_date && $classroom->end_date->lt(\Carbon\Carbon::today())) {
                $classroom->status = 'finished';
            }
        });

        static::created(function ($classroom) {
            if ($classroom->teacher_id) {
                \App\Models\News::notifyTeacherAssignedClassroom($classroom);
            }
        });

        static::updated(function ($classroom) {
            if ($classroom->wasChanged('teacher_id') && $classroom->teacher_id) {
                \App\Models\News::notifyTeacherAssignedClassroom($classroom);
            }
        });
    }
}

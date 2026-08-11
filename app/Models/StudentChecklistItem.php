<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentChecklistItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_profile_id',
        'title',
        'status',
        'note',
        'sort_order',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'Hoàn thành',
            'need_more' => 'Đã nhận - cần bổ sung',
            default => 'Chưa có',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'bg-success bg-opacity-10 text-success border-success',
            'need_more' => 'bg-warning bg-opacity-10 text-warning border-warning',
            default => 'bg-danger bg-opacity-10 text-danger border-danger',
        };
    }
}

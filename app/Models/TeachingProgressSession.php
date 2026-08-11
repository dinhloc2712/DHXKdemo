<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingProgressSession extends Model
{
    protected $fillable = [
        'teaching_progress_id',
        'session_name',
        'title',
        'progress_content',
        'practice_exercises',
        'performer',
        'sort_order',
        'time',
    ];

    public function teachingProgress()
    {
        return $this->belongsTo(TeachingProgress::class, 'teaching_progress_id');
    }
}

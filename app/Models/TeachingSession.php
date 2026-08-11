<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class TeachingSession extends Model
{
    protected $fillable = [
        'classroom_id', 'recorded_by', 'session_date',
        'session_name', 'title', 'progress_content', 'practice_exercises', 'performer', 'sort_order',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

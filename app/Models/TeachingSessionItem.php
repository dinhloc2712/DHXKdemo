<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingSessionItem extends Model
{
    protected $fillable = [
        'teaching_session_id', 'title', 'performer', 'content', 'materials',
        'duration_minutes', 'control', 'notes', 'attachments', 'sort_order'
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public function session()
    {
        return $this->belongsTo(TeachingSession::class, 'teaching_session_id');
    }

    public function getAttachmentsListAttribute(): array
    {
        return $this->attachments ?? [];
    }
}

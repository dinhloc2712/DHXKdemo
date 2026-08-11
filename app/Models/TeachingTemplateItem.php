<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingTemplateItem extends Model
{
    protected $fillable = [
        'template_id', 'teaching_template_session_id', 'title', 'content', 'materials',
        'duration_minutes', 'notes', 'sort_order', 'performer', 'control', 'attachments'
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public function template()
    {
        return $this->belongsTo(TeachingTemplate::class, 'template_id');
    }

    public function sessionGroup()
    {
        return $this->belongsTo(TeachingTemplateSession::class, 'teaching_template_session_id');
    }

    /** Danh sách file đính kèm dưới dạng array (không null) */
    public function getAttachmentsListAttribute(): array
    {
        return $this->attachments ?? [];
    }
}

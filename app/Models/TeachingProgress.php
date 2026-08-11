<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingProgress extends Model
{
    protected $table = 'teaching_progress';
    protected $fillable = ['content', 'created_by', 'teaching_template_id'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sessions()
    {
        return $this->hasMany(TeachingProgressSession::class, 'teaching_progress_id')->orderBy('sort_order');
    }

    public function template()
    {
        return $this->belongsTo(TeachingTemplate::class, 'teaching_template_id');
    }
}

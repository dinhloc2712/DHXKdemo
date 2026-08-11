<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingTemplate extends Model
{
    protected $table = 'teaching_templates';
    protected $fillable = ['created_by', 'name', 'description'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sessions()
    {
        return $this->hasMany(TeachingTemplateSession::class, 'template_id')->orderBy('sort_order');
    }

    public function items()
    {
        return $this->hasMany(TeachingTemplateItem::class, 'template_id')
            ->orderBy('sort_order');
    }

    public function teachingProgress()
    {
        return $this->hasOne(TeachingProgress::class, 'teaching_template_id');
    }
}

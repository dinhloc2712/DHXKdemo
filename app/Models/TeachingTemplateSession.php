<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingTemplateSession extends Model
{
    protected $fillable = ['template_id', 'title', 'sort_order', 'offset_days'];

    public function template()
    {
        return $this->belongsTo(TeachingTemplate::class, 'template_id');
    }

    public function items()
    {
        return $this->hasMany(TeachingTemplateItem::class, 'teaching_template_session_id')->orderBy('sort_order');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassroomGradesConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_name',
        'columns',
    ];

    protected $casts = [
        'columns' => 'array',
    ];
}

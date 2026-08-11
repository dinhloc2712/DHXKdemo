<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandardWorkingDay extends Model
{
    protected $fillable = ['month', 'year', 'standard_days'];
}

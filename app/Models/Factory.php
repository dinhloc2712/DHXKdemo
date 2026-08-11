<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    protected $fillable = ['name', 'partner_code', 'phone', 'address', 'market', 'type'];

    public function workers()
    {
        return $this->hasMany(Worker::class);
    }
}

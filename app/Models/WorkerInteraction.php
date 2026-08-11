<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerInteraction extends Model
{
    protected $fillable = [
        'worker_id',
        'user_id',
        'call_status',
        'note',
        'scheduled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassScheduleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_schedule_id',
        'classroom_id',
        'schedule_date',
        'day_of_week',
        'start_time',
        'end_time',
        'note',
        'sort_order',
    ];

    protected $casts = [
        'schedule_date' => 'date',
    ];

    public function schedule()
    {
        return $this->belongsTo(ClassSchedule::class, 'class_schedule_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }


}

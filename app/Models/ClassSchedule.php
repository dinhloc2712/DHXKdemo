<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'week_label',
        'week_start',
        'week_end',
        'notes',
        'is_published',
        'created_by',
    ];

    protected $casts = [
        'week_start'   => 'date',
        'week_end'     => 'date',
        'is_published' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function ($schedule) {
            $wasPublished = $schedule->wasChanged('is_published') && $schedule->is_published;
            $justCreatedPublished = $schedule->wasRecentlyCreated && $schedule->is_published;

            if ($wasPublished || $justCreatedPublished) {
                News::notifyClassSchedulePublished($schedule);
            }
        });
    }

    public function items()
    {
        return $this->hasMany(ClassScheduleItem::class)->orderBy('schedule_date')->orderBy('sort_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Group items by date for table rendering */
    public function itemsByDate()
    {
        return $this->items->groupBy('schedule_date');
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_published ? 'Đã công bố' : 'Nháp';
    }

    public function getStatusColorAttribute(): string
    {
        return $this->is_published ? 'success' : 'warning';
    }
}

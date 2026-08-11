<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPostingNotificationConfig extends Model
{
    protected $fillable = [
        'job_posting_id',
        'required_days',
        'content',
    ];

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function departments()
    {
        return $this->belongsToMany(
            Department::class,
            'job_posting_notification_config_departments',
            'config_id',
            'department_id'
        );
    }
}

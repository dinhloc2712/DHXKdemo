<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class JobPosting extends Model
{
    protected $fillable = [
        'name',
        'is_domestic',
        'age',
        'ot_work_shift',
        'job_description',
        'recruitment_period',
        'region',
        'manager_id',
        'posted_date',
        'status',
        'work_type',
        'work_shift',
        'start_date',
        'end_date',
        'interview_location',
        'latitude',
        'longitude',
        'interview_time',
        'interview_bring',
        'quantity',
        'requirements',
        'benefits',
        'factory_id',
    ];

    protected $casts = [
        'posted_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_domestic' => 'boolean',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function factory()
    {
        return $this->belongsTo(Factory::class, 'factory_id');
    }

    public function salaries()
    {
        return $this->hasMany(JobPostingSalary::class);
    }

    public function applicants()
    {
        return $this->hasMany(Worker::class);
    }

    /**
     * Get the budgets associated with the job posting.
     */
    public function budgets(): BelongsToMany
    {
        return $this->belongsToMany(Budget::class, 'budget_job_posting')
            ->withPivot('allocated_budget', 'spent_budget')
            ->withTimestamps();
    }

    public function notificationConfigs()
    {
        return $this->hasMany(JobPostingNotificationConfig::class);
    }
}


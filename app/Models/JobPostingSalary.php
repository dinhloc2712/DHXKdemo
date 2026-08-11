<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPostingSalary extends Model
{
    protected $fillable = [
        'job_posting_id',
        'title',
        'amount',
        'is_bonus',
    ];

    protected $casts = [
        'is_bonus' => 'boolean',
    ];

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }
}

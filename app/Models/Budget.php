<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'source',
        'total_amount',
        'date',
    ];

    /**
     * Get the job postings associated with the budget.
     */
    public function jobPostings(): BelongsToMany
    {
        return $this->belongsToMany(JobPosting::class, 'budget_job_posting')
            ->withPivot('allocated_budget', 'spent_budget', 'message_count')
            ->withTimestamps();
    }
}

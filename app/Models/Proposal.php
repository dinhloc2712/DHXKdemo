<?php

namespace App\Models;

use App\Enums\ProposalPriority;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'content',
        'amount',
        'paid_amount',
        'user_id',
        'approver_id',
        'priority',
        'status',
        'rejection_reason',
        'reference_type',
        'reference_id',
        'metadata',
    ];

    protected $casts = [
        'priority' => ProposalPriority::class,
        'metadata' => 'array',
    ];

    /**
     * Delegate cho Enum
     * Trả về mảng [value => label] của enum ProposalPriority
     */
    public static function priorityOptions(): array
    {
        return ProposalPriority::options();
    }

    public function getPriorityLabelAttribute(): string
    {
        return ($this->priority instanceof ProposalPriority)
            ? $this->priority->label()
            : ProposalPriority::fromValueOrDefault((string) $this->priority)->label();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }



    public function leaveRequest()
    {
        return $this->hasOne(\App\Models\LeaveRequest::class);
    }

    public function steps()
    {
        return $this->hasMany(ProposalStep::class)->orderBy('step_level');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'image',
        'status',
        'manager_id',
        'manager_note',
        'approver_name',
        'next_approver_id',
        'proposal_id',
        'worked_date',
        'worked_from',
        'worked_to',
        'work_content',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function nextApprover()
    {
        return $this->belongsTo(User::class, 'next_approver_id');
    }

    public function proposal()
    {
        return $this->belongsTo(\App\Models\Proposal::class);
    }
}

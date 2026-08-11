<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    protected $fillable = [
        'name',
        'gender',
        'work_type',
        'id_card',
        'id_card_front',
        'id_card_back',
        'phone',
        'email',
        'position',
        'job_posting_id',
        'department_id',
        'input_department_id',
        'recruiter_id',
        'source',
        'status',
        'interview_time',
        'interview_result',
        'onboarding_date',
        'note',
        'cv_file',
        'contact_date',
        'user_id',
        'factory_id',
        'evaluation',
        'charge_time',
        'call_description',
        'address',
        'demand',
        'omicall_id',
        'omicall_synced_at',
        'parent_name',
        'parent_phone',
        'school',
        'class',
        'converted_to_student_id',
        'market',
        'password',
    ];

    protected $casts = [
        'interview_time' => 'datetime',
        'onboarding_date' => 'datetime',
        'contact_date' => 'datetime',
        'omicall_synced_at' => 'datetime',
        'department_id' => 'array',
    ];

    public function factory()
    {
        return $this->belongsTo(Factory::class);
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'input_department_id');
    }

    public function inputDepartment()
    {
        return $this->belongsTo(Department::class, 'input_department_id');
    }

    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function interactions()
    {
        return $this->hasMany(WorkerInteraction::class)->latest();
    }

    public function latestInteraction()
    {
        return $this->hasOne(WorkerInteraction::class)->latestOfMany();
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class, 'converted_to_student_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'reference_id')->where('reference_type', 'worker');
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'reference_id')->where('reference_type', 'worker');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'referrer_id',
        'order_code',
        'status',
        'amount',
        'education_admission_id',
        'name',
        'image',
        'quantity',
        'market',
        'order_type',
        'note',
        'work_location',
        'job_description',
        'salary_benefits',
        'exam_quantity',
        'gender',
        'age_requirement',
        'height_weight',
        'eyesight',
        'marital_status',
        'japanese_level',
        'education_level',
        'experience_requirement',
        'other_requirements',
        'exam_date',
        'entry_date',
        'exam_method',
        'images',
        'currency',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function candidates()
    {
        return $this->belongsToMany(StudentProfile::class, 'order_student_profile', 'order_id', 'student_profile_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id', 'id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class)->latest();
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()
            ->where('status', 'approved')
            ->sum('amount');
    }

    public function education_admissions()
    {
        return $this->belongsTo(EducationAdmission::class, 'education_admission_id', 'id');
    }
}

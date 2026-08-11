<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationPartner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_vi',
        'name_en',
        'name_official',
        'country',
        'city',
        'specific_address',
        'website',
        'facebook',
        'contact_person',
        'contact_email',
        'contact_zalo',
        'contact_fb',
        'contact_teams',
        'contact_phone',
        'has_dormitory',
        'dormitory_required',
        'transcript_score_min',
        'accepts_continuing_education',
        'age_min',
        'age_max',
        'language_requirement',
        'tuition_amount_min',
        'tuition_amount_max',
        'dormitory_fee_amount',
        'dormitory_required_months',
        'status',
        'notes',
        'student_submission_notes',
    ];

    protected $casts = [
        'has_dormitory'      => 'boolean',
        'dormitory_required' => 'boolean',
        'accepts_continuing_education' => 'boolean',
        'transcript_score_min' => 'decimal:2',
        'tuition_amount_min' => 'decimal:2',
        'tuition_amount_max' => 'decimal:2',
        'dormitory_fee_amount' => 'decimal:2',
    ];

    // Helper: nhãn trạng thái tiếng Việt
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active'  => 'Đang hợp tác',
            'paused'  => 'Tạm dừng hợp tác',
            'stopped' => 'Dừng hợp tác',
            default   => 'Không xác định',
        };
    }

    // Helper: class badge Bootstrap cho trạng thái
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active'  => 'badge-tech-success',
            'paused'  => 'badge-tech-warning',
            'stopped' => 'badge-tech-danger',
            default   => 'badge-tech-secondary',
        };
    }



    public function studentProfiles()
    {
        return $this->hasMany(StudentProfile::class, 'education_partner_id');
    }

    public function financialPolicies()
    {
        return $this->hasMany(EducationPartnerFinancialPolicy::class)->orderBy('sort_order')->orderBy('id');
    }
}

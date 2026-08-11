<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationAdmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'market',
        'program_type',
        'intake_month',
        'intake_year',
        'quota_status',
        'application_deadline',
        'coe_visa_timeline',
        'age_requirement',
        'education_level',
        'language_requirement',
        'gap_time_allowed',
        'financial_requirement',
        'priority_regions',
        'notes',
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'intake_month'         => 'integer',
        'intake_year'          => 'integer',
    ];



    // Helper: tên tháng nhập học
    public function getIntakeLabelAttribute(): string
    {
        if (!$this->intake_month && !$this->intake_year) return '—';
        $months = [
            1=>'Tháng 1',2=>'Tháng 2',3=>'Tháng 3',4=>'Tháng 4',
            5=>'Tháng 5',6=>'Tháng 6',7=>'Tháng 7',8=>'Tháng 8',
            9=>'Tháng 9',10=>'Tháng 10',11=>'Tháng 11',12=>'Tháng 12',
        ];
        $m = $months[$this->intake_month] ?? '';
        $y = $this->intake_year ?? '';
        return trim("$m/$y", '/');
    }

    // Helper: badge quota
    public function getQuotaBadgeClassAttribute(): string
    {
        return $this->quota_status === 'open'
            ? 'bg-success bg-opacity-10 text-success'
            : 'bg-danger bg-opacity-10 text-danger';
    }

    public function getQuotaLabelAttribute(): string
    {
        return $this->quota_status === 'open' ? 'Còn tuyển' : 'Đóng tuyển';
    }

    public function studentProfiles()
    {
        return $this->hasMany(StudentProfile::class, 'education_admission_id');
    }
}

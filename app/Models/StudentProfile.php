<?php

namespace App\Models;

use App\Enums\StudentProcessingStage;
use App\Models\EducationAdmission;
use App\Models\EducationPartner;
use App\Models\StudentChecklistItem;
use App\Models\StudentProcessingDeadline;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentProfile extends Model
{
    use HasFactory, SoftDeletes;

    public const PROFILE_TYPE_PROCESSING = 'processing';
    public const PROFILE_TYPE_EXPORT = 'export';
    public const PROFILE_TYPE_ENGINEER = 'engineer';
    public const PROFILE_TYPE_LANGUAGE = 'language';
    public const PROFILE_TYPE_TOKUTEI_NEW = 'tokutei_new';
    public const PROFILE_TYPE_TOKUTEI_RETURN = 'tokutei_return';
    public const PROFILE_TYPE_18B = '18b';

    public static function getProfileTypesMetadata(): array
    {
        return [
            self::PROFILE_TYPE_PROCESSING => [
                'label' => 'Du học',
                'icon' => 'fas fa-graduation-cap',
                'color' => 'info',
            ],
            self::PROFILE_TYPE_EXPORT => [
                'label' => 'Xuất khẩu',
                'icon' => 'fas fa-briefcase',
                'color' => 'danger',
            ],
            self::PROFILE_TYPE_ENGINEER => [
                'label' => 'Kỹ sư',
                'icon' => 'fas fa-user-cog',
                'color' => 'success',
            ],
            self::PROFILE_TYPE_LANGUAGE => [
                'label' => 'Ngoại ngữ',
                'icon' => 'fas fa-language',
                'color' => 'warning',
            ],
            self::PROFILE_TYPE_TOKUTEI_NEW => [
                'label' => 'Tokutei mới',
                'icon' => 'fas fa-user-plus',
                'color' => 'primary',
            ],
            self::PROFILE_TYPE_TOKUTEI_RETURN => [
                'label' => 'Tokutei quay lại',
                'icon' => 'fas fa-user-check',
                'color' => 'success',
            ],
            self::PROFILE_TYPE_18B => [
                'label' => '18B',
                'icon' => 'fas fa-file-alt',
                'color' => 'secondary',
            ],
        ];
    }


    protected $fillable = [
        'student_code',
        'profile_type',
        'full_name',
        'date_of_birth',
        'student_phone',
        'address',
        'marital_status',
        'cccd',
        'education',
        'work_history',
        'languages',
        'family',
        'guarantor',
        'ethnicity',
        'religion',
        'program_country',
        'education_partner_id',
        'education_admission_id',
        'consultant_id',
        'source',
        'consultant_point',
        'processor_id',
        'stage',
        'status',
        'risk_level',
        'result_summary',
        'issue_note',
        'full_dossier_files',
        'avatar',
        'foreign_name',
        'supplies',
        'registration_date',
        'study_status',
        'study_status_date',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'registration_date' => 'date',
        'study_status_date' => 'date',
        'full_dossier_files' => 'array',
        'stage' => StudentProcessingStage::class,
        'supplies' => 'array',
        'cccd' => 'array',
        'education' => 'array',
        'work_history' => 'array',
        'languages' => 'array',
        'family' => 'array',
        'guarantor' => 'array',
    ];

    protected $appends = [
        'checklist_completion_percent',
    ];

    public function partner()
    {
        return $this->belongsTo(EducationPartner::class, 'education_partner_id');
    }

    public function admission()
    {
        return $this->belongsTo(EducationAdmission::class, 'education_admission_id');
    }

    public function consultant()
    {
        return $this->belongsTo(User::class, 'consultant_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processor_id');
    }

    public function deadlines()
    {
        return $this->hasMany(StudentProcessingDeadline::class)->orderBy('due_date');
    }

    public function checklistItems()
    {
        return $this->hasMany(StudentChecklistItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_student_profile', 'student_profile_id', 'order_id');
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_student', 'student_profile_id', 'classroom_id')
            ->withPivot('enrolled_at', 'status')
            ->withTimestamps();
    }

    public function upcomingDeadline()
    {
        return $this->hasOne(StudentProcessingDeadline::class)
            ->whereNull('completed_at')
            ->whereDate('due_date', '>=', now()->toDateString())
            ->oldest('due_date');
    }

    public function getRiskBadgeClassAttribute(): string
    {
        return match ($this->risk_level) {
            'high' => 'risk-high',
            'medium' => 'risk-medium',
            default => 'risk-low',
        };
    }

    public function getRiskLabelAttribute(): string
    {
        return match ($this->risk_level) {
            'high' => 'Rủi ro cao',
            'medium' => 'Rủi ro trung bình',
            default => 'Rủi ro thấp',
        };
    }

    public function getChecklistCompletionPercentAttribute(): int
    {
        $items = $this->relationLoaded('checklistItems')
            ? $this->checklistItems
            : $this->checklistItems()->get();

        $total = $items->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $items->where('status', 'completed')->count();
        return (int) round(($completed / $total) * 100);
    }
    public function fees()
    {
        return $this->hasMany(StudentFee::class, 'student_id');
    }

    public function warehouseRecords()
    {
        return $this->hasMany(WarehouseRecord::class, 'student_profile_id');
    }

    public function dormitoryHistories()
    {
        return $this->hasMany(DormitoryStudentHistory::class, 'student_profile_id')->orderBy('check_in_date', 'desc');
    }

    public function currentDormitory()
    {
        return $this->belongsToMany(Dormitory::class, 'dormitory_student_histories', 'student_profile_id', 'dormitory_id')
            ->wherePivot('status', 'active')
            ->withPivot('check_in_date', 'check_out_date', 'status', 'note')
            ->withTimestamps();
    }

    public static function getUniqueMarkets(): array
    {
        $defaults = ['Nhật Bản', 'Hàn Quốc', 'Đài Loan'];
        
        $fromStudents = self::query()
            ->whereNotNull('program_country')
            ->where('program_country', '!=', '')
            ->distinct()
            ->pluck('program_country')
            ->toArray();

        $fromAdmissions = \App\Models\EducationAdmission::query()
            ->whereNotNull('market')
            ->where('market', '!=', '')
            ->distinct()
            ->pluck('market')
            ->toArray();

        return array_values(array_unique(array_merge($defaults, $fromStudents, $fromAdmissions)));
    }

    protected static function booted()
    {
        static::saving(function ($student) {
            // Tự động cập nhật ngày cập nhật trạng thái học tập nếu trạng thái thay đổi
            if ($student->isDirty('study_status') && !$student->isDirty('study_status_date')) {
                $student->study_status_date = now();
            }
        });

        static::saved(function ($student) {
            $targetStatuses = [
                'Đang bảo lưu',
                'Đã phát sinh, rút hồ sơ',
                'Đã xuất cảnh và lưu hồ sơ',
                'Hoàn tất và chờ xuất cảnh',
                'Hoàn tất, chờ xuất cảnh',
            ];
            if (in_array($student->status, $targetStatuses)) {
                $student->classrooms()->detach();
            }
        });
    }

    public function transactions()
    {
        return $this->hasManyThrough(
            Transaction::class,
            StudentFee::class,
            'student_id',
            'reference_id',
            'id',
            'id'
        )->where('transactions.reference_type', 'student_fee');
    }
}


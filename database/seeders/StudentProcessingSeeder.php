<?php

namespace Database\Seeders;

use App\Enums\StudentProcessingStage;
use App\Models\EducationAdmission;
use App\Models\StudentChecklistItem;
use App\Models\StudentProcessingDeadline;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentProcessingSeeder extends Seeder
{
    private const PROGRAM_COUNTRY_JAPAN = 'Nhật Bản';

    public function run(): void
    {
        $consultantId = User::query()->orderBy('id')->value('id');
        $processorId = User::query()->orderBy('id')->skip(1)->value('id') ?? $consultantId;

        $openAdmission = EducationAdmission::query()
            ->where('quota_status', 'open')
            ->orderByDesc('id')
            ->first();

        $profiles = [
            [
                'student_code' => 'JP-260101',
                'full_name' => 'Nguyen Van A',
                'date_of_birth' => '2003-03-20',
                'student_phone' => '0912345678',
                'address' => 'Ha Noi',
                'parent_name' => 'Nguyen Van B',
                'parent_phone' => '0987654321',
                'program_country' => self::PROGRAM_COUNTRY_JAPAN,
                'education_partner_id' => $openAdmission?->education_partner_id,
                'education_admission_id' => $openAdmission?->id,
                'consultant_id' => $consultantId,
                'processor_id' => $processorId,
                'stage' => StudentProcessingStage::School->value,
                'status' => 'Đang tiến cử trường',
                'risk_level' => 'low',
                'result_summary' => 'Đã hoàn tất hồ sơ đầu vào',
                'issue_note' => null,
            ],
            [
                'student_code' => 'JP-260102',
                'full_name' => 'Tran Thi C',
                'date_of_birth' => '2001-11-02',
                'student_phone' => '0901122334',
                'address' => 'Da Nang',
                'parent_name' => 'Tran Van D',
                'parent_phone' => '0909988776',
                'program_country' => self::PROGRAM_COUNTRY_JAPAN,
                'education_partner_id' => $openAdmission?->education_partner_id,
                'education_admission_id' => $openAdmission?->id,
                'consultant_id' => $consultantId,
                'processor_id' => $processorId,
                'stage' => StudentProcessingStage::Visa->value,
                'status' => 'Đang xử lý phát sinh',
                'risk_level' => 'high',
                'result_summary' => 'Đang xử lý phát sinh giấy tờ',
                'issue_note' => 'Thiếu xác nhận tài chính bản mới',
            ],
            [
                'student_code' => 'JP-260103',
                'full_name' => 'Le Thi E',
                'date_of_birth' => '2002-06-14',
                'student_phone' => '0933555777',
                'address' => 'Ho Chi Minh',
                'parent_name' => 'Le Van F',
                'parent_phone' => '0911222333',
                'program_country' => self::PROGRAM_COUNTRY_JAPAN,
                'education_partner_id' => $openAdmission?->education_partner_id,
                'education_admission_id' => $openAdmission?->id,
                'consultant_id' => $consultantId,
                'processor_id' => $processorId,
                'stage' => StudentProcessingStage::Visa->value,
                'status' => 'Đã phát sinh, rút hồ sơ',
                'risk_level' => 'high',
                'result_summary' => 'Đã rút do thay đổi kế hoạch',
                'issue_note' => 'Gia đình tạm dừng kế hoạch du học',
            ],
        ];

        foreach ($profiles as $data) {
            $student = StudentProfile::query()->updateOrCreate(
                ['student_code' => $data['student_code']],
                $data
            );

            $this->seedChecklist($student);
            $this->seedDeadlines($student, $consultantId);
        }
    }

    private function seedChecklist(StudentProfile $student): void
    {
        $items = [
            ['title' => 'Passport', 'status' => 'completed', 'sort_order' => 1],
            ['title' => 'Bang diem', 'status' => 'need_more', 'sort_order' => 2],
            ['title' => 'Giay chung minh tai chinh', 'status' => 'missing', 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            StudentChecklistItem::query()->updateOrCreate(
                [
                    'student_profile_id' => $student->id,
                    'title' => $item['title'],
                ],
                [
                    'status' => $item['status'],
                    'sort_order' => $item['sort_order'],
                    'note' => null,
                ]
            );
        }
    }

    private function seedDeadlines(StudentProfile $student, ?int $createdBy): void
    {
        $deadlines = [
            [
                'deadline_type' => 'interview',
                'title' => 'Lich phong van truong',
                'due_date' => now()->addDays(7)->toDateString(),
            ],
            [
                'deadline_type' => 'visa_apply',
                'title' => 'Han nop ho so xin visa',
                'due_date' => now()->addDays(21)->toDateString(),
            ],
        ];

        foreach ($deadlines as $deadline) {
            StudentProcessingDeadline::query()->updateOrCreate(
                [
                    'student_profile_id' => $student->id,
                    'title' => $deadline['title'],
                ],
                [
                    'deadline_type' => $deadline['deadline_type'],
                    'due_date' => $deadline['due_date'],
                    'created_by' => $createdBy,
                ]
            );
        }
    }
}

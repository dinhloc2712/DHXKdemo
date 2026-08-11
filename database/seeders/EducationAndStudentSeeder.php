<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EducationPartner;
use App\Models\EducationAdmission;
use App\Models\EducationPartnerFinancialPolicy;
use App\Models\StudentProfile;
use App\Models\StudentChecklistItem;
use App\Models\StudentProcessingDeadline;
use App\Models\StudentFee;
use App\Models\User;
use App\Models\Worker;
use App\Enums\StudentProcessingStage;

class EducationAndStudentSeeder extends Seeder
{
    public function run(): void
    {
        // Fetch users
        $consultant = User::where('email', 'sale2@kbtech.edu.vn')->first() ?? User::first();
        $processor = User::where('email', 'nhan@kbtech.edu.vn')->first() ?? $consultant;

        // 1. Education Partners
        $jpPartner = EducationPartner::firstOrCreate(
            ['name_vi' => 'Trường Nhật ngữ Tokyo World'],
            [
                'name_en' => 'Tokyo World Language Academy',
                'name_official' => 'Tokyo World Japanese Language School',
                'country' => 'Nhật Bản',
                'city' => 'Tokyo',
                'website' => 'https://tokyo-world.ac.jp',
                'contact_person' => 'Sato Tanaka',
                'contact_email' => 'admissions@tokyo-world.ac.jp',
                'contact_phone' => '+81 3 3360 9000',
                'has_dormitory' => true,
                'dormitory_required' => false,
                'status' => 'active',
                'notes' => 'Trường Nhật ngữ uy tín tại Shinjuku, Tokyo.',
            ]
        );

        $krPartner = EducationPartner::firstOrCreate(
            ['name_vi' => 'Đại học Korea (Korea University)'],
            [
                'name_en' => 'Korea University',
                'name_official' => 'Korea University (KU)',
                'country' => 'Hàn Quốc',
                'city' => 'Seoul',
                'website' => 'https://korea.ac.kr',
                'contact_person' => 'Park Ji Sung',
                'contact_email' => 'global@korea.ac.kr',
                'contact_phone' => '+82 2 3290 1114',
                'has_dormitory' => true,
                'dormitory_required' => true,
                'status' => 'active',
                'notes' => 'Trường trong TOP SKY nổi tiếng Hàn Quốc.',
            ]
        );

        // 2. Financial Policies
        EducationPartnerFinancialPolicy::updateOrCreate(
            ['education_partner_id' => $jpPartner->id, 'title' => 'Học phí 1 năm'],
            [
                'policy_group' => 'tuition',
                'amount' => 740000.00,
                'period_unit' => 'yearly',
                'mandatory_months' => 12,
                'currency' => 'JPY',
                'conditions' => 'Đóng trước khi xin Visa',
                'sort_order' => 1,
            ]
        );

        // 3. Education Admissions
        $admission1 = EducationAdmission::updateOrCreate(
            ['program_type' => 'Du học Tự túc Nhật Bản', 'market' => 'Nhật Bản', 'intake_year' => 2026, 'intake_month' => 10],
            [
                'quota_status' => 'open',
                'application_deadline' => now()->addMonths(2)->toDateString(),
                'notes' => 'Tuyển sinh học viên du học tự túc kỳ thu.',
            ]
        );

        $admission2 = EducationAdmission::updateOrCreate(
            ['program_type' => 'Du học Hệ tiếng D4-1 Hàn Quốc', 'market' => 'Hàn Quốc', 'intake_year' => 2027, 'intake_month' => 3],
            [
                'quota_status' => 'open',
                'application_deadline' => now()->addMonths(4)->toDateString(),
                'notes' => 'Tuyển sinh D4-1 hệ tiếng.',
            ]
        );

        // Fetch converted worker if any
        $worker = Worker::where('status', 'da_trung_tuyen')->first();

        // 4. Student Profiles
        $studentsData = [
            [
                'student_code' => 'DH-202601',
                'full_name' => 'Nguyễn Minh Tuấn',
                'foreign_name' => 'Nguyen Minh Tuan',
                'profile_type' => StudentProfile::PROFILE_TYPE_PROCESSING,
                'date_of_birth' => '2004-05-15',
                'student_phone' => '0912999111',
                'address' => 'Quận Cầu Giấy, Hà Nội',
                'program_country' => 'Nhật Bản',
                'education_partner_id' => $jpPartner->id,
                'education_admission_id' => $admission1->id,
                'consultant_id' => $consultant?->id,
                'processor_id' => $processor?->id,
                'stage' => StudentProcessingStage::School->value,
                'status' => 'Đang tiến cử trường',
                'study_status' => 'studying',
                'risk_level' => 'low',
                'result_summary' => 'Hồ sơ chuẩn bị đầy đủ, đang chờ thư mời học.',
                'registration_date' => now()->subMonths(2)->toDateString(),
            ],
            [
                'student_code' => 'DH-202602',
                'full_name' => 'Lê Khánh Linh',
                'foreign_name' => 'Lee Khanh Linh',
                'profile_type' => StudentProfile::PROFILE_TYPE_LANGUAGE,
                'date_of_birth' => '2005-08-20',
                'student_phone' => '0913888222',
                'address' => 'Quận Hai Bà Trưng, Hà Nội',
                'program_country' => 'Hàn Quốc',
                'education_partner_id' => $krPartner->id,
                'education_admission_id' => $admission2->id,
                'consultant_id' => $consultant?->id,
                'processor_id' => $processor?->id,
                'stage' => StudentProcessingStage::Visa->value,
                'status' => 'Đang nộp hồ sơ ĐSQ',
                'study_status' => 'studying',
                'risk_level' => 'low',
                'result_summary' => 'Đã có mã code visa, hẹn phỏng vấn Lãnh sự.',
                'registration_date' => now()->subMonths(3)->toDateString(),
            ],
            [
                'student_code' => 'XK-202601',
                'full_name' => $worker ? $worker->name : 'Trần Văn Mạnh',
                'foreign_name' => 'Tran Van Manh',
                'profile_type' => StudentProfile::PROFILE_TYPE_EXPORT,
                'date_of_birth' => '2002-11-10',
                'student_phone' => '0912111222',
                'address' => 'Huyện Ba Vì, Hà Nội',
                'program_country' => 'Nhật Bản',
                'education_partner_id' => null,
                'education_admission_id' => null,
                'consultant_id' => $consultant?->id,
                'processor_id' => $processor?->id,
                'stage' => StudentProcessingStage::Coe->value,
                'status' => 'Đã trúng tuyển, chờ COE',
                'study_status' => 'studying',
                'risk_level' => 'medium',
                'result_summary' => 'Đang học lớp định hướng xuất cảnh N5.',
                'registration_date' => now()->subMonths(1)->toDateString(),
            ],
        ];

        foreach ($studentsData as $sData) {
            $student = StudentProfile::updateOrCreate(
                ['student_code' => $sData['student_code']],
                $sData
            );

            if ($worker && $sData['student_code'] === 'XK-202601') {
                $worker->update(['converted_to_student_id' => $student->id]);
            }

            // Checklist
            $checklist = [
                ['title' => 'Bằng tốt nghiệp THPT/Đại học', 'status' => 'completed', 'sort_order' => 1],
                ['title' => 'Học bạ / Bảng điểm', 'status' => 'completed', 'sort_order' => 2],
                ['title' => 'Căn cước công dân & Hộ chiếu', 'status' => 'completed', 'sort_order' => 3],
                ['title' => 'Giấy xác nhận tài chính ngân hàng', 'status' => 'need_more', 'sort_order' => 4],
            ];
            foreach ($checklist as $cItem) {
                StudentChecklistItem::updateOrCreate(
                    ['student_profile_id' => $student->id, 'title' => $cItem['title']],
                    [
                        'status' => $cItem['status'],
                        'sort_order' => $cItem['sort_order'],
                    ]
                );
            }

            // Deadlines
            StudentProcessingDeadline::updateOrCreate(
                ['student_profile_id' => $student->id, 'title' => 'Nộp hồ sơ gốc sang Trường/ĐSQ'],
                [
                    'deadline_type' => 'document_submit',
                    'due_date' => now()->addDays(15)->toDateString(),
                    'created_by' => $processor?->id,
                ]
            );

            // Fees
            StudentFee::updateOrCreate(
                ['student_id' => $student->id, 'name' => 'Phí xử lý hồ sơ & Dịch thuật'],
                [
                    'type' => 'processing',
                    'amount' => 15000000,
                    'currency' => 'VND',
                    'status' => 'đã đóng',
                ]
            );

            StudentFee::updateOrCreate(
                ['student_id' => $student->id, 'name' => 'Học phí khóa đào tạo tiếng'],
                [
                    'type' => 'tuition',
                    'amount' => 12000000,
                    'currency' => 'VND',
                    'status' => 'chưa đóng',
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Factory;
use App\Models\JobPosting;
use App\Models\JobPostingSalary;
use App\Models\Worker;
use App\Models\WorkerInteraction;
use App\Models\User;
use App\Models\Department;
use App\Models\Budget;

class LaborAndFactorySeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::where('email', 'manager.hn@kbtech.edu.vn')->first() ?? User::first();
        $saleUser = User::where('email', 'sale1@kbtech.edu.vn')->first() ?? $manager;
        $ctvUser = User::where('email', 'ctv@kbtech.edu.vn')->first() ?? $manager;

        // 1. Factories
        $factoriesData = [
            [
                'name' => 'Nhà máy Điện tử Yamato (Nagoya)',
                'partner_code' => 'FAC-JP-001',
                'phone' => '+81 52 123 4567',
                'address' => 'Nagoya-shi, Aichi, Japan',
                'market' => 'Nhật Bản',
                'type' => 'xuất khẩu',
            ],
            [
                'name' => 'Xí nghiệp Chế biến Thực phẩm Osaka',
                'partner_code' => 'FAC-JP-002',
                'phone' => '+81 6 9876 5432',
                'address' => 'Osaka-fu, Japan',
                'market' => 'Nhật Bản',
                'type' => 'xuất khẩu',
            ],
            [
                'name' => 'Công ty Cơ khí Chính xác Hyundai (Busan)',
                'partner_code' => 'FAC-KR-001',
                'phone' => '+82 51 555 1234',
                'address' => 'Busan, South Korea',
                'market' => 'Hàn Quốc',
                'type' => 'xuất khẩu',
            ],
            [
                'name' => 'Xí nghiệp May Mặc Nishi-Nippon (Fukuoka)',
                'partner_code' => 'FAC-JP-003',
                'phone' => '+81 92 444 8888',
                'address' => 'Fukuoka-shi, Fukuoka, Japan',
                'market' => 'Nhật Bản',
                'type' => 'xuất khẩu',
            ],
        ];

        $createdFactories = [];
        foreach ($factoriesData as $fData) {
            $createdFactories[] = Factory::updateOrCreate(
                ['partner_code' => $fData['partner_code']],
                $fData
            );
        }

        // 2. Job Postings
        $jobsData = [
            [
                'name' => 'Đơn hàng Lắp ráp Linh kiện Điện tử Nagoya',
                'factory_id' => $createdFactories[0]->id,
                'is_domestic' => false,
                'age' => '18 - 30 tuổi',
                'ot_work_shift' => 'Có làm thêm 20-30h/tháng',
                'job_description' => 'Lắp ráp, kiểm tra bảng mạch điện tử gia dụng tại xưởng sạch.',
                'recruitment_period' => 'Kỳ bay Tháng 10/2026',
                'region' => 'Aichi, Nhật Bản',
                'manager_id' => $manager?->id,
                'posted_date' => now()->subDays(30),
                'status' => 'open',
                'work_type' => 'Thực tập sinh 3 năm',
                'work_shift' => 'Ca sáng (8:00 - 17:00)',
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(20),
                'interview_location' => 'Trụ sở KBTECH Hà Nội / Phỏng vấn Zoom',
                'quantity' => 15,
                'requirements' => 'Tốt nghiệp THPT trở lên, thị lực tốt, không hình xăm.',
                'benefits' => 'Lương cơ bản 180,000 Yên/tháng, hỗ trợ KTX & bảo hiểm.',
            ],
            [
                'name' => 'Đơn hàng Chế biến Thực phẩm Đóng gói Osaka',
                'factory_id' => $createdFactories[1]->id,
                'is_domestic' => false,
                'age' => '19 - 32 tuổi',
                'ot_work_shift' => 'Làm thêm ổn định 30h/tháng',
                'job_description' => 'Chế biến và đóng gói suất ăn sẵn, cơm hộp tại nhà máy Osaka.',
                'recruitment_period' => 'Kỳ bay Tháng 11/2026',
                'region' => 'Osaka, Nhật Bản',
                'manager_id' => $manager?->id,
                'posted_date' => now()->subDays(20),
                'status' => 'open',
                'work_type' => 'Tokutei Gino 1',
                'work_shift' => '2 Ca luân phiên',
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(30),
                'interview_location' => 'Trung tâm Đào tạo KBTECH',
                'quantity' => 20,
                'requirements' => 'Có chứng chỉ Tokutei Thực phẩm hoặc TTS 3 năm hoàn thành hợp đồng.',
                'benefits' => 'Lương cơ bản 200,000 Yên/tháng, thưởng 2 lần/năm.',
            ],
            [
                'name' => 'Đơn hàng Kỹ sư Cơ khí Hàn Busan',
                'factory_id' => $createdFactories[2]->id,
                'is_domestic' => false,
                'age' => '22 - 35 tuổi',
                'ot_work_shift' => 'Tăng ca theo tiến độ xưởng',
                'job_description' => 'Vận hành máy CNC, hàn CO2 chi tiết cơ khí tàu biển.',
                'recruitment_period' => 'Kỳ bay Tháng 12/2026',
                'region' => 'Busan, Hàn Quốc',
                'manager_id' => $manager?->id,
                'posted_date' => now()->subDays(15),
                'status' => 'open',
                'work_type' => 'Kỹ sư E7',
                'work_shift' => 'Giờ hành chính',
                'start_date' => now()->subDays(3),
                'end_date' => now()->addDays(40),
                'interview_location' => 'Phòng họp Chi nhánh Đà Nẵng',
                'quantity' => 8,
                'requirements' => 'Tốt nghiệp Đại học/Cao đẳng ngành Cơ khí, Hàn, Chế tạo máy.',
                'benefits' => 'Lương 2,800,000 KRW/tháng, cơ hội bảo lãnh gia đình.',
            ],
        ];

        $createdJobs = [];
        foreach ($jobsData as $jData) {
            $job = JobPosting::updateOrCreate(
                ['name' => $jData['name']],
                $jData
            );
            $createdJobs[] = $job;

            // Salary record
            JobPostingSalary::updateOrCreate(
                ['job_posting_id' => $job->id, 'title' => 'Lương cơ bản hàng tháng'],
                [
                    'amount' => $job->work_type === 'Kỹ sư E7' ? '2,800,000 KRW' : '180,000 - 200,000 JPY',
                    'is_bonus' => false,
                ]
            );

            JobPostingSalary::updateOrCreate(
                ['job_posting_id' => $job->id, 'title' => 'Phụ cấp làm thêm & chuyên cần'],
                [
                    'amount' => $job->work_type === 'Kỹ sư E7' ? '400,000 KRW' : '30,000 JPY',
                    'is_bonus' => true,
                ]
            );
        }

        // 3. Budgets & Pivot
        $budget = Budget::updateOrCreate(
            ['name' => 'Ngân sách Tuyển dụng XKLĐ Quý 3/2026'],
            [
                'source' => 'Phòng Marketing & Tuyển dụng',
                'total_amount' => 500000000,
                'date' => now()->startOfQuarter(),
            ]
        );

        foreach ($createdJobs as $job) {
            $budget->jobPostings()->syncWithoutDetaching([
                $job->id => [
                    'allocated_budget' => 50000000,
                    'spent_budget' => 15000000,
                    'message_count' => 120,
                ]
            ]);
        }

        // 4. Workers / Candidates
        $workersData = [
            [
                'name' => 'Trần Văn Mạnh',
                'gender' => 'nam',
                'work_type' => 'Thực tập sinh 3 năm',
                'id_card' => '001098001122',
                'phone' => '0912111222',
                'email' => 'manh.tran@gmail.com',
                'position' => 'Lao động phổ thông',
                'job_posting_id' => $createdJobs[0]->id,
                'recruiter_id' => $saleUser?->id,
                'user_id' => $saleUser?->id,
                'factory_id' => $createdFactories[0]->id,
                'source' => 'Facebook Ads',
                'status' => 'da_trung_tuyen',
                'interview_time' => now()->subDays(5),
                'interview_result' => 'Đạt',
                'onboarding_date' => now()->addDays(45),
                'note' => 'Đã nộp cọc thi tuyển 10.000.000 VNĐ, đang học tiếng N5.',
                'address' => 'Huyện Ba Vì, Hà Nội',
                'demand' => 'Đi Nhật xuất khẩu lao động 3 năm',
                'market' => 'Nhật Bản',
            ],
            [
                'name' => 'Nguyễn Thị Hải',
                'gender' => 'nu',
                'work_type' => 'Tokutei Gino 1',
                'id_card' => '036199003344',
                'phone' => '0913222333',
                'email' => 'hai.nguyen@gmail.com',
                'position' => 'Chế biến thực phẩm',
                'job_posting_id' => $createdJobs[1]->id,
                'recruiter_id' => $ctvUser?->id,
                'user_id' => $saleUser?->id,
                'factory_id' => $createdFactories[1]->id,
                'source' => 'Giới thiệu qua CTV',
                'status' => 'dang_phong_van',
                'interview_time' => now()->addDays(3),
                'interview_result' => 'Chờ phỏng vấn',
                'onboarding_date' => null,
                'note' => 'Đã có bằng Tokutei Thực phẩm, kinh nghiệm 3 năm Osaka.',
                'address' => 'TX. Sơn Tây, Hà Nội',
                'demand' => 'Sang lại Nhật theo diện Tokutei',
                'market' => 'Nhật Bản',
            ],
            [
                'name' => 'Lê Hoàng Nam',
                'gender' => 'nam',
                'work_type' => 'Kỹ sư E7',
                'id_card' => '040097005566',
                'phone' => '0914333444',
                'email' => 'nam.le@gmail.com',
                'position' => 'Kỹ sư Cơ khí CNC',
                'job_posting_id' => $createdJobs[2]->id,
                'recruiter_id' => $saleUser?->id,
                'user_id' => $saleUser?->id,
                'factory_id' => $createdFactories[2]->id,
                'source' => 'Website KBTECH',
                'status' => 'da_nop_ho_so',
                'interview_time' => now()->addDays(10),
                'interview_result' => 'Chờ sơ tuyển',
                'onboarding_date' => null,
                'note' => 'Tốt nghiệp Đại học Bách Khoa, có bằng Hàn TOPIK 2.',
                'address' => 'Quận Thanh Khê, Đà Nẵng',
                'demand' => 'Đi Hàn Quốc diện Kỹ sư E7',
                'market' => 'Hàn Quốc',
            ],
        ];

        foreach ($workersData as $wData) {
            $worker = Worker::updateOrCreate(
                ['id_card' => $wData['id_card']],
                $wData
            );

            // Interaction logs
            WorkerInteraction::updateOrCreate(
                [
                    'worker_id' => $worker->id,
                    'call_status' => 'Quan tâm',
                ],
                [
                    'user_id' => $saleUser?->id,
                    'note' => 'Tư vấn thông tin đơn hàng, quyền lợi và chi phí xuất cảnh.',
                    'scheduled_at' => now()->addDays(7),
                ]
            );
        }
    }
}

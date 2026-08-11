<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EducationPartner;

class EducationPartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            // === VIỆT NAM ===
            [
                'name_vi'            => 'Đại học Quốc gia Hà Nội',
                'name_en'            => 'Vietnam National University, Hanoi',
                'name_official'      => 'Đại học Quốc gia Hà Nội (VNU-HN)',
                'country'            => 'Việt Nam',
                'city'               => 'Hà Nội',
                'website'            => 'https://vnu.edu.vn',
                'facebook'           => 'https://www.facebook.com/vnu.edu.vn',
                'contact_person'     => 'Nguyễn Thị Lan',
                'contact_email'      => 'tuyensinh@vnu.edu.vn',
                'contact_zalo'       => '0912 345 678',
                'contact_fb'         => 'https://facebook.com/nguyen.thi.lan.vnu',
                'contact_teams'      => 'lan.nguyen@vnu.edu.vn',
                'contact_phone'      => '024 3754 7670',
                'has_dormitory'      => true,
                'dormitory_required' => false,
                'status'             => 'active',
                'notes'              => 'Đối tác chiến lược lâu năm. Nhận hồ sơ theo học kỳ.',
            ],
            [
                'name_vi'            => 'Đại học Bách khoa Hà Nội',
                'name_en'            => 'Hanoi University of Science and Technology',
                'name_official'      => 'Đại học Bách khoa Hà Nội (HUST)',
                'country'            => 'Việt Nam',
                'city'               => 'Hà Nội',
                'website'            => 'https://hust.edu.vn',
                'facebook'           => 'https://www.facebook.com/hust.edu.vn',
                'contact_person'     => 'Trần Văn Minh',
                'contact_email'      => 'htqt@hust.edu.vn',
                'contact_zalo'       => '0987 654 321',
                'contact_fb'         => null,
                'contact_teams'      => 'minh.tran@hust.edu.vn',
                'contact_phone'      => '024 3869 2470',
                'has_dormitory'      => true,
                'dormitory_required' => true,
                'status'             => 'active',
                'notes'              => 'Ưu tiên ngành kỹ thuật và công nghệ.',
            ],
            [
                'name_vi'            => 'Đại học Kinh tế TP. Hồ Chí Minh',
                'name_en'            => 'University of Economics Ho Chi Minh City',
                'name_official'      => 'Trường Đại học Kinh tế TP.HCM (UEH)',
                'country'            => 'Việt Nam',
                'city'               => 'TP. Hồ Chí Minh',
                'website'            => 'https://ueh.edu.vn',
                'facebook'           => 'https://www.facebook.com/tuyen.sinh.ueh',
                'contact_person'     => 'Lê Thị Hoa',
                'contact_email'      => 'hoptacquocte@ueh.edu.vn',
                'contact_zalo'       => '0908 123 456',
                'contact_fb'         => 'https://facebook.com/le.thi.hoa.ueh',
                'contact_teams'      => null,
                'contact_phone'      => '028 3829 3731',
                'has_dormitory'      => true,
                'dormitory_required' => false,
                'status'             => 'active',
                'notes'              => 'Hợp tác ngành kinh tế, quản trị kinh doanh, kế toán.',
            ],

            // === NHẬT BẢN ===
            [
                'name_vi'            => 'Đại học Waseda',
                'name_en'            => 'Waseda University',
                'name_official'      => 'Waseda Daigaku',
                'country'            => 'Nhật Bản',
                'city'               => 'Tokyo',
                'website'            => 'https://www.waseda.jp',
                'facebook'           => 'https://www.facebook.com/wasedauniversity',
                'contact_person'     => 'Yamamoto Kenji',
                'contact_email'      => 'intl-admission@waseda.jp',
                'contact_zalo'       => null,
                'contact_fb'         => null,
                'contact_teams'      => 'k.yamamoto@waseda.jp',
                'contact_phone'      => '+81-3-3203-4141',
                'has_dormitory'      => true,
                'dormitory_required' => false,
                'status'             => 'active',
                'notes'              => 'Hoc bong MEXT kha dung. Can N2 hoac IELTS 6.0+.',
            ],
            [
                'name_vi'            => 'Học viện Nhật ngữ Akamonkai',
                'name_en'            => 'Akamonkai Japanese Language School',
                'name_official'      => 'Akamonkai Nihongo Gakko',
                'country'            => 'Nhật Bản',
                'city'               => 'Tokyo',
                'website'            => 'https://www.akamonkai.ac.jp',
                'facebook'           => null,
                'contact_person'     => 'Tanaka Yuki',
                'contact_email'      => 'info@akamonkai.ac.jp',
                'contact_zalo'       => null,
                'contact_fb'         => null,
                'contact_teams'      => null,
                'contact_phone'      => '+81-3-3805-7777',
                'has_dormitory'      => true,
                'dormitory_required' => true,
                'status'             => 'paused',
                'notes'              => 'Tam dung nhan ho so moi. Du kien mo lai thang 9/2026.',
            ],

            // === HÀN QUỐC ===
            [
                'name_vi'            => 'Đại học Quốc gia Seoul',
                'name_en'            => 'Seoul National University',
                'name_official'      => 'Seoul Daehakgyo (SNU)',
                'country'            => 'Hàn Quốc',
                'city'               => 'Seoul',
                'website'            => 'https://www.snu.ac.kr',
                'facebook'           => 'https://www.facebook.com/snupage',
                'contact_person'     => 'Kim Jiyeon',
                'contact_email'      => 'intladmission@snu.ac.kr',
                'contact_zalo'       => null,
                'contact_fb'         => 'https://facebook.com/kim.jiyeon.snu',
                'contact_teams'      => 'jiyeon.kim@snu.ac.kr',
                'contact_phone'      => '+82-2-880-5114',
                'has_dormitory'      => true,
                'dormitory_required' => false,
                'status'             => 'active',
                'notes'              => 'Hoc bong GKS (Global Korea Scholarship) hang nam.',
            ],

            // === ÚC ===
            [
                'name_vi'            => 'Đại học Melbourne',
                'name_en'            => 'The University of Melbourne',
                'name_official'      => 'The University of Melbourne',
                'country'            => 'Úc',
                'city'               => 'Melbourne',
                'website'            => 'https://www.unimelb.edu.au',
                'facebook'           => 'https://www.facebook.com/unimelb',
                'contact_person'     => 'Sarah Thompson',
                'contact_email'      => 'int-admissions@unimelb.edu.au',
                'contact_zalo'       => null,
                'contact_fb'         => null,
                'contact_teams'      => 's.thompson@unimelb.edu.au',
                'contact_phone'      => '+61-3-9035-5511',
                'has_dormitory'      => true,
                'dormitory_required' => false,
                'status'             => 'stopped',
                'notes'              => 'Da ket thuc MOU. Co the tai ky vao 2027 neu co nhu cau.',
            ],
        ];

        foreach ($partners as $data) {
            EducationPartner::create($data);
        }

        $this->command->info('Seeded ' . count($partners) . ' education partners successfully.');
    }
}

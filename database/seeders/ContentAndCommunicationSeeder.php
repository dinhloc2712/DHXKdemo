<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostCategory;
use App\Models\Post;
use App\Models\PostBlock;
use App\Models\News;
use App\Models\NewsRead;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\SiteSetting;
use App\Models\User;

class ContentAndCommunicationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kbtech.edu.vn')->first() ?? User::first();
        $staff = User::where('email', 'nhan@kbtech.edu.vn')->first() ?? User::first();
        $manager = User::where('email', 'quan@kbtech.edu.vn')->first() ?? User::first();

        // 1. Post Categories
        $cat1 = PostCategory::updateOrCreate(
            ['slug' => 'du-hoc-nhat-ban'],
            [
                'name' => 'Du học Nhật Bản',
                'description' => 'Cẩm nang, kinh nghiệm và thông tin các trường Nhật ngữ.',
            ]
        );

        $cat2 = PostCategory::updateOrCreate(
            ['slug' => 'xuat-khau-lao-dong'],
            [
                'name' => 'Xuất khẩu lao động',
                'description' => 'Các đơn hàng tuyển dụng TTS, Tokutei, Kỹ sư.',
            ]
        );

        // 2. Posts
        $post1 = Post::updateOrCreate(
            ['slug' => 'cam-nang-du-hoc-nhat-ban-2026'],
            [
                'category_id' => $cat1->id,
                'title' => 'Cẩm nang Du học Nhật Bản 2026: Điều kiện, Chi phí và Quy trình từ A-Z',
                'summary' => 'Hướng dẫn chi tiết toàn bộ quy trình chuẩn bị hồ sơ du học Nhật Bản kỳ thu 2026.',
                'status' => 'published',
                'hide_in_list' => false,
            ]
        );

        PostBlock::updateOrCreate(
            ['post_id' => $post1->id, 'order' => 1],
            [
                'type' => 'text',
                'content' => ['body' => 'Du học Nhật Bản tiếp tục là sự lựa chọn hàng đầu của học sinh Việt Nam nhờ môi trường giáo dục tiên tiến và cơ hội việc làm hấp dẫn.'],
            ]
        );

        // 3. News
        $news1 = News::updateOrCreate(
            ['title' => 'Thông báo Lịch nghỉ lễ Quốc khánh 2/9/2026'],
            [
                'content' => 'Ban Giám đốc xin thông báo lịch nghỉ lễ Quốc khánh áp dụng cho toàn thể cán bộ nhân viên từ ngày 01/09/2026 đến hết ngày 03/09/2026.',
                'recipient_type' => 'all',
                'created_by' => $admin?->id,
                'is_pinned' => true,
            ]
        );

        NewsRead::updateOrCreate(
            ['news_id' => $news1->id, 'user_id' => $staff?->id],
            ['read_at' => now()]
        );

        // 4. Internal Chat Conversations
        $conv = Conversation::firstOrCreate(
            ['name' => 'Trao đổi hồ sơ du học sinh DH-202601'],
            ['is_group' => true]
        );

        $conv->users()->syncWithoutDetaching([$staff->id, $manager->id]);

        Message::updateOrCreate(
            ['conversation_id' => $conv->id, 'user_id' => $staff->id, 'body' => 'Dạ anh Quản ơi, hồ sơ của em Tuấn đã hoàn tất dịch thuật và nộp trường Tokyo World rồi ạ.'],
            ['created_at' => now()->subHours(2)]
        );

        Message::updateOrCreate(
            ['conversation_id' => $conv->id, 'user_id' => $manager->id, 'body' => 'Tốt lắm em. Khi nào có giấy xác nhận từ phía trường thì báo anh ký nộp ĐSQ nhé.'],
            ['created_at' => now()->subHour()]
        );

        // 5. Site Settings
        $settings = [
            'site_name' => 'Công ty Cổ phần Intersect KBTECH',
            'hotline' => '090 123 4567',
            'email' => 'contact@kbtech.edu.vn',
            'address' => '123 Đường Lê Lợi, Quận 1, TP. Hồ Chí Minh',
            'facebook_url' => 'https://facebook.com/KBTECH.edu',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $val]
            );
        }
    }
}

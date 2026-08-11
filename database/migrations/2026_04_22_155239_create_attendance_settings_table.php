<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->comment('Tên cài đặt');
            $table->string('value')->nullable()->comment('Giá trị');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Seed dữ liệu mặc định
        DB::table('attendance_settings')->insert([
            ['key' => 'morning_start_time',       'value' => '08:00', 'description' => 'Giờ bắt đầu ca sáng',                   'created_at' => now(), 'updated_at' => now()],
            ['key' => 'morning_late_tolerance',   'value' => '15',    'description' => 'Phút nới rộng ca sáng (đi muộn)',        'created_at' => now(), 'updated_at' => now()],
            ['key' => 'afternoon_start_time',     'value' => '13:30', 'description' => 'Giờ bắt đầu ca chiều',                  'created_at' => now(), 'updated_at' => now()],
            ['key' => 'afternoon_late_tolerance', 'value' => '15',    'description' => 'Phút nới rộng ca chiều (đi muộn)',       'created_at' => now(), 'updated_at' => now()],
            ['key' => 'morning_end_time',         'value' => '12:00', 'description' => 'Thời điểm kết thúc buổi sáng (để phân biệt sáng/chiều)', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};

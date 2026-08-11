<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_partners', function (Blueprint $table) {
            $table->id();

            // Tên trường / đối tác
            $table->string('name_vi')->comment('Tên tiếng Việt');
            $table->string('name_en')->nullable()->comment('Tên tiếng Anh');
            $table->string('name_official')->nullable()->comment('Tên chính thức');

            // Địa chỉ
            $table->string('country')->nullable()->comment('Quốc gia');
            $table->string('city')->nullable()->comment('Tỉnh / Thành phố');

            // Trực tuyến
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();

            // Thông tin liên hệ / gửi hồ sơ
            $table->string('contact_person')->nullable()->comment('Người phụ trách');
            $table->string('contact_email')->nullable();
            $table->string('contact_zalo')->nullable();
            $table->string('contact_fb')->nullable()->comment('Facebook cá nhân');
            $table->string('contact_teams')->nullable()->comment('Microsoft Teams');
            $table->string('contact_phone')->nullable()->comment('Số điện thoại');

            // Ký túc xá
            $table->boolean('has_dormitory')->default(false)->comment('Có ký túc xá');
            $table->boolean('dormitory_required')->default(false)->comment('Bắt buộc ở KTX');

            // Trạng thái hợp tác
            $table->enum('status', ['active', 'paused', 'stopped'])->default('active')
                  ->comment('active=Đang hợp tác, paused=Tạm dừng, stopped=Dừng hợp tác');

            $table->text('notes')->nullable()->comment('Ghi chú');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_partners');
    }
};

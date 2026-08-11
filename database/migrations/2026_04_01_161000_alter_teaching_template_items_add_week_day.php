<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn('offset_days');
            // Thứ mấy của tuần nào
            $table->unsignedSmallInteger('week_number')->default(1)->after('template_id');
            $table->unsignedTinyInteger('day_of_week')->default(1)->after('week_number');
            // 1=Thứ 2 (Mon) ... 6=Thứ 7 (Sat), 7=Chủ nhật (Sun)
            $table->json('attachments')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn(['week_number', 'day_of_week', 'attachments']);
            $table->unsignedInteger('offset_days')->default(0);
        });
    }
};

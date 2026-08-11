<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Thêm vào bảng hạng mục của mẫu quy trình
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->text('materials')->nullable()->after('content');
        });

        // Thêm vào bảng hạng mục của buổi dạy thực tế
        Schema::table('teaching_session_items', function (Blueprint $table) {
            $table->text('materials')->nullable()->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('teaching_template_items', function (Blueprint $table) {
            $table->dropColumn('materials');
        });
        Schema::table('teaching_session_items', function (Blueprint $table) {
            $table->dropColumn('materials');
        });
    }
};

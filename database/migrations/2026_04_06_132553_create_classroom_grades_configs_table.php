<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('classroom_grades_configs', function (Blueprint $table) {
            $table->id();
            $table->string('group_name')->comment('Tên nhóm điểm (VD: Thi Giữa Kỳ, Thi Tháng 1)');
            $table->json('columns')->comment('Danh sách cột điểm dạng JSON. VD: [{"name":"Đọc","max_score":100},{"name":"Nghe","max_score":4}]');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classroom_grades_configs');
    }
};

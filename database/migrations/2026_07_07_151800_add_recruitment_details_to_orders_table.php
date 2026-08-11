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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('work_location')->nullable()->after('market')->comment('Địa điểm làm việc');
            $table->text('job_description')->nullable()->after('work_location')->comment('Nội dung công việc cụ thể');
            $table->text('salary_benefits')->nullable()->after('job_description')->comment('Chế độ đãi ngộ / Lương');
            
            $table->integer('exam_quantity')->nullable()->after('quantity')->comment('Số lượng thi tuyển');
            $table->string('gender')->nullable()->after('exam_quantity')->comment('Yêu cầu giới tính');
            $table->string('age_requirement')->nullable()->after('gender')->comment('Yêu cầu độ tuổi');
            $table->string('height_weight')->nullable()->after('age_requirement')->comment('Yêu cầu chiều cao cân nặng');
            $table->string('eyesight')->nullable()->after('height_weight')->comment('Yêu cầu thị lực');
            $table->string('marital_status')->nullable()->after('eyesight')->comment('Yêu cầu tình trạng hôn nhân');
            
            $table->text('japanese_level')->nullable()->after('marital_status')->comment('Yêu cầu tiếng Nhật');
            $table->text('education_level')->nullable()->after('japanese_level')->comment('Yêu cầu trình độ học vấn');
            $table->text('experience_requirement')->nullable()->after('education_level')->comment('Yêu cầu kinh nghiệm');
            $table->text('other_requirements')->nullable()->after('experience_requirement')->comment('Các yêu cầu khác');
            
            $table->string('exam_date')->nullable()->after('other_requirements')->comment('Thời gian thi tuyển dự kiến');
            $table->string('entry_date')->nullable()->after('exam_date')->comment('Dự kiến nhập cảnh');
            $table->string('exam_method')->nullable()->after('entry_date')->comment('Hình thức thi tuyển');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'work_location',
                'job_description',
                'salary_benefits',
                'exam_quantity',
                'gender',
                'age_requirement',
                'height_weight',
                'eyesight',
                'marital_status',
                'japanese_level',
                'education_level',
                'experience_requirement',
                'other_requirements',
                'exam_date',
                'entry_date',
                'exam_method',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('education_partners', function (Blueprint $table) {
            $table->string('specific_address')->nullable()->after('city')->comment('Dia chi cu the cua truong');
            $table->decimal('transcript_score_min', 4, 2)->nullable()->after('dormitory_required')->comment('Diem hoc ba toi thieu');
            $table->boolean('accepts_continuing_education')->default(true)->after('transcript_score_min')->comment('Nhan ho so GDTX');
            $table->unsignedTinyInteger('age_min')->nullable()->after('accepts_continuing_education')->comment('Do tuoi toi thieu');
            $table->unsignedTinyInteger('age_max')->nullable()->after('age_min')->comment('Do tuoi toi da');
            $table->string('language_requirement')->nullable()->after('age_max')->comment('Trinh do tieng yeu cau tong quan');
            $table->decimal('tuition_amount_min', 12, 2)->nullable()->after('language_requirement');
            $table->decimal('tuition_amount_max', 12, 2)->nullable()->after('tuition_amount_min');
            $table->decimal('dormitory_fee_amount', 12, 2)->nullable()->after('tuition_amount_max');
            $table->unsignedSmallInteger('dormitory_required_months')->nullable()->after('dormitory_fee_amount');
            $table->text('student_submission_notes')->nullable()->after('notes')->comment('Luu y khi gui hoc sinh cho doi tac');

            $table->index(['country', 'city'], 'education_partners_country_city_idx');
        });
    }

    public function down(): void
    {
        Schema::table('education_partners', function (Blueprint $table) {
            $table->dropIndex('education_partners_country_city_idx');
            $table->dropColumn([
                'specific_address',
                'transcript_score_min',
                'accepts_continuing_education',
                'age_min',
                'age_max',
                'language_requirement',
                'tuition_amount_min',
                'tuition_amount_max',
                'dormitory_fee_amount',
                'dormitory_required_months',
                'student_submission_notes',
            ]);
        });
    }
};

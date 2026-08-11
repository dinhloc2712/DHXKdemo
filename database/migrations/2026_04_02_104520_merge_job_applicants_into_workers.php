<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
            $table->string('position')->nullable()->after('email');
            $table->dateTime('interview_time')->nullable()->after('phone');
            $table->text('interview_result')->nullable()->after('interview_time');
            $table->date('onboarding_date')->nullable()->after('interview_result');
            $table->text('note')->nullable()->after('onboarding_date');
            $table->string('cv_file')->nullable()->after('note');
        });

        // Migrate data
        if (Schema::hasTable('job_applicants')) {
            $applicants = DB::table('job_applicants')->get();
            foreach ($applicants as $applicant) {
                DB::table('workers')->insert([
                    'name' => $applicant->name,
                    'email' => $applicant->email,
                    'phone' => $applicant->phone,
                    // If job_postings row might have been deleted but cascade wasn't hit, ensure the fk exists or bypass
                    // Assuming job_posting_id relates securely or we null it if it doesn't match
                    'job_posting_id' => $applicant->job_posting_id,
                    'position' => $applicant->position,
                    'interview_time' => $applicant->interview_time,
                    'status' => $applicant->status ?: 'Đang chờ xử lý',
                    'interview_result' => $applicant->interview_result,
                    'source' => $applicant->cv_source,
                    'onboarding_date' => $applicant->onboarding_date,
                    'note' => $applicant->note,
                    'cv_file' => $applicant->cv_file ?? null,
                    'created_at' => $applicant->created_at,
                    'updated_at' => $applicant->updated_at,
                ]);
            }
            Schema::dropIfExists('job_applicants');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('job_applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained('job_postings')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('position')->nullable();
            $table->dateTime('interview_time')->nullable();
            $table->string('status')->nullable();
            $table->text('interview_result')->nullable();
            $table->string('cv_source')->nullable();
            $table->date('onboarding_date')->nullable();
            $table->text('note')->nullable();
            $table->string('cv_file')->nullable();
            $table->timestamps();
        });

        Schema::table('workers', function (Blueprint $table) {
            $table->dropColumn(['email', 'position', 'interview_time', 'interview_result', 'onboarding_date', 'note', 'cv_file']);
        });
    }
};

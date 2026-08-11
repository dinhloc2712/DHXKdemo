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
        Schema::table('job_postings', function (Blueprint $table) {
            $table->string('interview_location')->nullable()->after('end_date');
            $table->string('interview_time')->nullable()->after('interview_location');
            $table->text('interview_bring')->nullable()->after('interview_time');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['interview_location', 'interview_time', 'interview_bring']);
        });
    }
};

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
        // 1. Configs table
        Schema::create('job_posting_notification_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')
                ->constrained('job_postings')
                ->onDelete('cascade');
            $table->decimal('required_days', 8, 2); // mốc ngày công
            $table->text('content'); // nội dung thông báo
            $table->timestamps();
        });

        // 2. Pivot table linking to departments (many-to-many)
        Schema::create('job_posting_notification_config_departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('config_id')
                ->constrained('job_posting_notification_configs', 'id', 'jp_notif_cfg_dept_cfg_fk')
                ->onDelete('cascade');
            $table->foreignId('department_id')
                ->constrained('departments', 'id', 'jp_notif_cfg_dept_dept_fk')
                ->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Sent history log
        Schema::create('worker_attendance_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')
                ->constrained('workers', 'id', 'wkr_att_notif_wkr_fk')
                ->onDelete('cascade');
            $table->foreignId('config_id')
                ->constrained('job_posting_notification_configs', 'id', 'wkr_att_notif_cfg_fk')
                ->onDelete('cascade');
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worker_attendance_notifications');
        Schema::dropIfExists('job_posting_notification_config_departments');
        Schema::dropIfExists('job_posting_notification_configs');
    }
};

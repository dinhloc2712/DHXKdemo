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
        Schema::table('potential_customers', function (Blueprint $table) {
            $table->string('type')->default('ticketing')->after('name')->comment('ticketing, tour');
            $table->string('email')->nullable()->after('phone');
            $table->string('gender')->nullable()->after('email');
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->comment('Assigned staff');
            $table->string('source')->nullable();
            $table->string('status')->default('Đang chờ xử lý');
            $table->dateTime('interview_time')->nullable();
            $table->text('interview_result')->nullable();
            $table->text('note')->nullable();
            $table->text('evaluation')->nullable();
            $table->string('address')->nullable();
            $table->text('call_description')->nullable();
            $table->dateTime('contact_date')->nullable();
            $table->foreignId('tour_id')->nullable()->constrained('tours')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('potential_customers', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['tour_id']);
            $table->dropColumn([
                'type', 'email', 'gender', 'department_id', 'user_id', 
                'source', 'status', 'interview_time', 'interview_result', 
                'note', 'evaluation', 'address', 'call_description', 
                'contact_date', 'tour_id'
            ]);
        });
    }
};

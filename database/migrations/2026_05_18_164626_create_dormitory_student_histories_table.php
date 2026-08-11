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
        Schema::create('dormitory_student_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dormitory_id')->constrained('dormitories')->onDelete('cascade');
            $table->foreignId('student_profile_id')->constrained('student_profiles')->onDelete('cascade');
            $table->date('check_in_date')->nullable();
            $table->date('check_out_date')->nullable();
            $table->string('status', 50)->default('active')->comment('active, completed, transferred');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // Migrate existing data
        $dormitories = DB::table('dormitories')->get();
        foreach ($dormitories as $dorm) {
            $studentIds = json_decode($dorm->student_profile_ids, true) ?? [];
            foreach ($studentIds as $studentId) {
                DB::table('dormitory_student_histories')->insert([
                    'dormitory_id' => $dorm->id,
                    'student_profile_id' => $studentId,
                    'check_in_date' => now()->toDateString(),
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Drop column
        Schema::table('dormitories', function (Blueprint $table) {
            $table->dropColumn('student_profile_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dormitories', function (Blueprint $table) {
            $table->json('student_profile_ids')->nullable();
        });

        // Try to restore some data
        $activeHistories = DB::table('dormitory_student_histories')->where('status', 'active')->get();
        $grouped = [];
        foreach ($activeHistories as $history) {
            $grouped[$history->dormitory_id][] = $history->student_profile_id;
        }

        foreach ($grouped as $dormId => $studentIds) {
            DB::table('dormitories')->where('id', $dormId)->update([
                'student_profile_ids' => json_encode($studentIds)
            ]);
        }

        Schema::dropIfExists('dormitory_student_histories');
    }
};

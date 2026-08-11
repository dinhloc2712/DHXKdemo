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
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->enum('marital_status', ['đã kết hôn', 'độc thân', 'ly hôn', 'góa'])->nullable()->after('address');
            $table->json('cccd')->nullable()->after('marital_status');
            $table->json('education')->nullable()->after('cccd');
            $table->json('work_history')->nullable()->after('education');
            $table->json('languages')->nullable()->after('work_history');
            $table->json('family')->nullable()->after('languages');
            $table->json('guarantor')->nullable()->after('family');
            $table->string('ethnicity')->nullable()->after('guarantor');
            $table->string('religion')->nullable()->after('ethnicity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'marital_status',
                'cccd',
                'education',
                'work_history',
                'languages',
                'family',
                'guarantor',
                'ethnicity',
                'religion',
            ]);
        });
    }
};

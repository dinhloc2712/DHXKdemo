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
        Schema::table('classroom_grades', function (Blueprint $table) {
            $table->foreignId('classroom_grades_config_id')->nullable()->after('student_id')->constrained('classroom_grades_configs')->nullOnDelete();
            
            // Add scores column to store JSON
            $table->json('scores')->nullable()->after('grade_type');
            
            // We will drop single score/max_score columns as they are no longer used.
            $table->dropColumn(['score', 'max_score']);
            
            // Re-purpose grade_type to be the human-readable config name (since we nullable config_id, it might be handy) or keep it if needed. 
        });
    }

    public function down(): void
    {
        Schema::table('classroom_grades', function (Blueprint $table) {
            $table->dropForeign(['classroom_grades_config_id']);
            $table->dropColumn('classroom_grades_config_id');
            
            $table->dropColumn('scores');
            
            $table->decimal('score', 5, 2)->default(0);
            $table->decimal('max_score', 5, 2)->default(10);
        });
    }
};

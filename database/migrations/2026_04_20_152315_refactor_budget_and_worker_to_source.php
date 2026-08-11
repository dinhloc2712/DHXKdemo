<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Disable FK checks for the whole operation
        Schema::disableForeignKeyConstraints();

        // Truncate budgets data as requested
        DB::table('budget_job_posting')->truncate();
        DB::table('budgets')->truncate();

        // Drop input_department_id from budgets and add source
        if (! Schema::hasColumn('budgets', 'source')) {
            DB::statement('ALTER TABLE budgets ADD COLUMN source VARCHAR(255) NULL AFTER name');
        }

        // Drop input_department_id from workers
        if (Schema::hasColumn('workers', 'input_department_id')) {
            DB::statement('ALTER TABLE workers DROP COLUMN input_department_id');
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::table('budgets', function (Blueprint $table) {
            $table->dropColumn('source');
        });

        Schema::table('workers', function (Blueprint $table) {
            $table->unsignedBigInteger('input_department_id')->nullable();
        });

        Schema::enableForeignKeyConstraints();
    }
};

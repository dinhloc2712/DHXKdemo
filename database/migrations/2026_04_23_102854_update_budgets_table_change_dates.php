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
        Schema::table('budgets', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['start_date', 'end_date']);
            $blueprint->date('date')->nullable()->after('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budgets', function (Blueprint $blueprint) {
            $blueprint->dropColumn('date');
            $blueprint->date('start_date')->nullable()->after('source');
            $blueprint->date('end_date')->nullable()->after('start_date');
        });
    }
};

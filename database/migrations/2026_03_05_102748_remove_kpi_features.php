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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'commission_rate')) {
                $table->dropColumn('commission_rate');
            }
        });

        // Also remove KPI permissions
        DB::table('permissions')->whereIn('name', [
            'view_kpi', 'create_kpi', 'update_kpi', 'delete_kpi'
        ])->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'commission_rate')) {
                $table->decimal('commission_rate', 5, 2)->default(5.00)->after('bank_name');
            }
        });
    }
};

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
        Schema::table('tours', function (Blueprint $table) {
            if (!Schema::hasColumn('tours', 'consultant_id')) {
                $table->foreignId('consultant_id')->nullable()->after('in_charge_id')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('tours', 'commission_percent')) {
                $table->decimal('commission_percent', 5, 2)->nullable()->default(0)->after('consultant_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            if (Schema::hasColumn('tours', 'consultant_id')) {
                $table->dropForeign(['consultant_id']);
                $table->dropColumn('consultant_id');
            }
            if (Schema::hasColumn('tours', 'commission_percent')) {
                $table->dropColumn('commission_percent');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouse_records', function (Blueprint $table) {
            $table->string('batch_id', 36)->nullable()->after('student_profile_id')
                ->comment('UUID nhóm các phiếu xuất trong cùng một lần phát vật tư');
            $table->index('batch_id');
        });
    }

    public function down(): void
    {
        Schema::table('warehouse_records', function (Blueprint $table) {
            $table->dropIndex(['batch_id']);
            $table->dropColumn('batch_id');
        });
    }
};

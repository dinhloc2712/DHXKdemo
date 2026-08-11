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
        Schema::table('factories', function (Blueprint $table) {
            $table->string('partner_code')->nullable()->after('name')->comment('Mã đối tác');
            $table->string('market')->nullable()->after('phone')->comment('Thị trường');
            $table->enum('type', ['trong nước', 'xuất khẩu'])->default('trong nước')->after('market')->comment('Loại');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factories', function (Blueprint $table) {
            $table->dropColumn(['partner_code', 'market', 'type']);
        });
    }
};

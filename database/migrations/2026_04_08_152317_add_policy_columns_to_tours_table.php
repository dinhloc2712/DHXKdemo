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
            $table->text('price_includes')->nullable()->comment('Điều khoản bao gồm trong giá');
            $table->text('price_excludes')->nullable()->comment('Các khoản chi phí tự túc');
            $table->text('child_policy')->nullable()->comment('Quy định giá vé cho trẻ em');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['price_includes', 'price_excludes', 'child_policy']);
        });
    }
};

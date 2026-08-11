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
        Schema::table('workers', function (Blueprint $table) {
            if (!Schema::hasColumn('workers', 'parent_name')) {
                $table->string('parent_name')->nullable()->after('phone')->comment('Phụ huynh');
            }
            if (!Schema::hasColumn('workers', 'parent_phone')) {
                $table->string('parent_phone')->nullable()->after('parent_name')->comment('SĐT phụ huynh');
            }
            
            if (Schema::hasColumn('workers', 'school_name')) {
                $table->renameColumn('school_name', 'school');
            } elseif (!Schema::hasColumn('workers', 'school')) {
                $table->string('school')->nullable()->after('parent_phone')->comment('Trường học');
            }

            if (Schema::hasColumn('workers', 'class_name')) {
                $table->renameColumn('class_name', 'class');
            } elseif (!Schema::hasColumn('workers', 'class')) {
                $table->string('class')->nullable()->after('school')->comment('Lớp học');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->dropColumn(['parent_name', 'parent_phone', 'school', 'class']);
        });
    }
};

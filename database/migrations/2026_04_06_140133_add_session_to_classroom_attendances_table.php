<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classroom_attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('classroom_attendances', 'session')) {
                $table->string('session', 50)->nullable()->after('date'); // Sáng, Chiều, Tối
            }

            // Add the new unique constraint first so MySQL doesn't complain about dropping the index used by the foreign key
            $table->unique(['classroom_id', 'date', 'session'], 'class_att_unique');

            // Now drop the old one
            $table->dropUnique('classroom_attendances_classroom_id_date_unique');
        });
    }

    public function down(): void
    {
        Schema::table('classroom_attendances', function (Blueprint $table) {
            $table->unique(['classroom_id', 'date']);
            $table->dropUnique('class_att_unique');
            if (Schema::hasColumn('classroom_attendances', 'session')) {
                $table->dropColumn('session');
            }
        });
    }
};

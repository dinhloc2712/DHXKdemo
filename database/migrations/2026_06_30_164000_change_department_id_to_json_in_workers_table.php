<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        try {
            Schema::table('workers', function (Blueprint $table) {
                $table->dropForeign(['department_id']);
            });
        } catch (\Exception $e) {
            // Already dropped
        }

        try {
            Schema::table('workers', function (Blueprint $table) {
                $table->dropIndex('workers_department_id_foreign');
            });
        } catch (\Exception $e) {
            // Already dropped
        }

        Schema::table('workers', function (Blueprint $table) {
            // Change column type to text to store JSON array
            $table->text('department_id')->nullable()->change();
        });

        // Convert old integer values to JSON arrays (e.g., 5 -> [5])
        \DB::table('workers')
            ->whereNotNull('department_id')
            ->where('department_id', 'not like', '[%')
            ->get()
            ->each(function ($worker) {
                if (is_numeric($worker->department_id)) {
                    \DB::table('workers')
                        ->where('id', $worker->id)
                        ->update([
                            'department_id' => json_encode([(int) $worker->department_id])
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->nullable()->change();
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });
    }
};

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
        Illuminate\Support\Facades\DB::statement("ALTER TABLE tours MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'open'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Illuminate\Support\Facades\DB::statement("ALTER TABLE tours MODIFY COLUMN status ENUM('open', 'operating', 'closed') NOT NULL DEFAULT 'open'");
    }
};

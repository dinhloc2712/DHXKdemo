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
        Schema::table('orders', function (Blueprint $table) {
            // Change status column from enum to string
            $table->string('status')->default('recruiting')->change();
            
            // Add new columns
            $table->string('name')->after('order_code')->nullable();
            $table->string('image')->after('name')->nullable();
            $table->integer('quantity')->after('image')->default(0);
            $table->string('market')->after('quantity')->nullable(); // Hàn, Đài, Nhật, Đức
            $table->string('order_type')->after('market')->nullable(); // Kỹ sư, XKLD, tokutei...
        });

        // Create pivot table for candidates
        Schema::create('order_student_profile', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('student_profile_id')->constrained('student_profiles')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['order_id', 'student_profile_id'], 'order_student_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_student_profile');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['name', 'image', 'quantity', 'market', 'order_type']);
        });
    }
};

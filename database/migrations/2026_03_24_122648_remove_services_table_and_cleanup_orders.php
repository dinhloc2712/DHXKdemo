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
            //Remove foreignkey and drop column
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });

        //Removes Services table
        Schema::dropIfExists('services');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //recreate service table
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['studyAbroad', 'job', 'language', 'tourism']);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('commission', 15, 2)->default(0);
            $table->string('duration')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        //add foreign
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('service_id')
                ->constrained('services', 'id')
                ->onDelete('cascade');
        });
    }
};

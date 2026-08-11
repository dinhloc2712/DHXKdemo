<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_worldfonepbxmanager', function (Blueprint $table) {
            $table->id('worldfonepbxmanagerid');
            $table->string('direction', 10)->nullable();
            $table->string('callstatus', 20)->nullable();
            $table->string('workstatus', 20)->nullable();
            $table->dateTime('starttime')->nullable();
            $table->dateTime('answertime')->nullable();
            $table->dateTime('endtime')->nullable();
            $table->integer('totalduration')->nullable();
            $table->integer('billduration')->nullable();
            $table->string('calluuid', 100)->nullable()->index();
            $table->string('calluuid2', 100)->nullable();
            $table->string('user', 100)->nullable();
            $table->string('userextension', 100)->nullable();
            $table->string('customername', 100)->nullable();
            $table->string('customernumber', 100)->nullable();
            $table->string('customertype', 100)->nullable();
            $table->string('customercode', 100)->nullable();
            $table->string('calltype', 100)->nullable();
            $table->string('disposition', 255)->nullable();
            $table->string('activitydisposition', 255)->nullable();
            $table->text('callnote')->nullable();
            $table->string('causetxt', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_worldfonepbxmanager');
    }
};

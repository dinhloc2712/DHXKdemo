<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained('workers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // người gọi
            $table->string('call_status');  // Mới, Đã gọi, Quan tâm, K.Nhu Cầu, Hẹn PV, Đã PV, Đang cần nhắc
            $table->text('note')->nullable();
            $table->timestamp('scheduled_at')->nullable(); // Hẹn giờ gọi lại
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_interactions');
    }
};

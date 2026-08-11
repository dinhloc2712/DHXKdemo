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
        Schema::create('fund_edit_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('edited_by')->constrained('users')->onDelete('cascade');
            $table->string('currency', 50);
            $table->bigInteger('old_balance');
            $table->bigInteger('new_balance');
            $table->timestamps();
        });

        // Đăng ký quyền chỉnh sửa quỹ
        $permission = \App\Models\Permission::firstOrCreate(
            ['name' => 'update_fund', 'guard_name' => 'web'],
            ['display_name' => 'Chỉnh sửa Quỹ (Tiền mặt)']
        );

        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permission);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fund_edit_histories');
        
        \App\Models\Permission::where('name', 'update_fund')->delete();
    }
};

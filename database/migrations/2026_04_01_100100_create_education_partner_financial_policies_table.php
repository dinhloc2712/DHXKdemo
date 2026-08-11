<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_partner_financial_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('education_partner_id')
                ->constrained('education_partners', 'id', 'epfp_partner_fk')
                ->cascadeOnDelete();
            $table->enum('policy_group', ['tuition', 'dormitory', 'scholarship', 'fee_rule']);
            $table->string('title')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->enum('period_unit', ['yearly', 'semiannual', 'semester', 'monthly', 'one_time'])->nullable();
            $table->unsignedSmallInteger('mandatory_months')->nullable();
            $table->enum('action_type', ['refund', 'penalty'])->nullable();
            $table->string('currency', 10)->default('VND');
            $table->text('conditions')->nullable();
            $table->text('reason')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['education_partner_id', 'policy_group'], 'partner_policy_group_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_partner_financial_policies');
    }
};

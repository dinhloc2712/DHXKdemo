<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Thông tin cá nhân
            $table->date('date_of_birth')->nullable()->after('major');
            $table->string('cccd_number', 20)->nullable()->after('date_of_birth');
            $table->date('cccd_issued_date')->nullable()->after('cccd_number');

            // Thông tin tuyển dụng / trạng thái
            $table->date('joined_date')->nullable()->after('cccd_issued_date');          // Ngày vào công ty
            $table->string('employment_status', 50)->nullable()->after('joined_date');  // Tình trạng (học việc/thử việc/chính thức...)
            $table->string('contract_type', 100)->nullable()->after('employment_status'); // Loại hợp đồng

            // Học việc
            $table->date('intern_from')->nullable()->after('contract_type');
            $table->date('intern_to')->nullable()->after('intern_from');

            // Thử việc
            $table->date('probation_from')->nullable()->after('intern_to');
            $table->date('probation_to')->nullable()->after('probation_from');

            // Hợp đồng lần 1
            $table->date('contract1_from')->nullable()->after('probation_to');
            $table->date('contract1_to')->nullable()->after('contract1_from');

            // Hợp đồng lần 2
            $table->date('contract2_from')->nullable()->after('contract1_to');
            $table->date('contract2_to')->nullable()->after('contract2_from');

            // Hợp đồng không xác định thời hạn
            $table->date('contract_indefinite_from')->nullable()->after('contract2_to');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'cccd_number',
                'cccd_issued_date',
                'joined_date',
                'employment_status',
                'contract_type',
                'intern_from',
                'intern_to',
                'probation_from',
                'probation_to',
                'contract1_from',
                'contract1_to',
                'contract2_from',
                'contract2_to',
                'contract_indefinite_from',
            ]);
        });
    }
};

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bank;
use App\Models\Fund;
use App\Models\TicketFund;
use App\Models\Proposal;
use App\Models\ProposalStep;
use App\Models\Transaction;
use App\Models\PaymentReceipt;
use App\Models\Order;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\Worker;
use App\Enums\ProposalPriority;

class FinanceAndProposalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kbtech.edu.vn')->first() ?? User::first();
        $manager = User::where('email', 'quan@kbtech.edu.vn')->first() ?? $admin;
        $staff = User::where('email', 'nhan@kbtech.edu.vn')->first() ?? $admin;
        $student = StudentProfile::first();
        $worker = Worker::first();

        // 1. Banks
        $bank1 = Bank::updateOrCreate(
            ['account_number' => '1903888999001'],
            [
                'name' => 'Ngân hàng TMCP Quân đội (MB Bank) - Chi nhánh Hà Nội',
                'account_holder' => 'CONG TY CP INTERSECT KBTECH',
                'balance' => 1250000000.00,
            ]
        );

        $bank2 = Bank::updateOrCreate(
            ['account_number' => '0011004455667'],
            [
                'name' => 'Ngân hàng TMCP Ngoại Thương (Vietcombank) - Sở Giao Dịch',
                'account_holder' => 'CONG TY CP INTERSECT KBTECH',
                'balance' => 850000000.00,
            ]
        );

        // 2. Funds
        Fund::updateOrCreate(
            ['currency' => 'VND'],
            [
                'user_id' => $admin?->id,
                'total' => 2100000000.00,
            ]
        );

        // 3. Ticket Fund
        TicketFund::updateOrCreate(
            ['name' => 'Quỹ Vé máy bay Vietnam Airlines & Vietjet 2026'],
            [
                'imported_amount' => 500000000,
                'exported_amount' => 180000000,
                'balance' => 320000000,
                'note' => 'Quỹ xuất vé máy bay cho du học sinh và lao động bay Nhật/Hàn.',
            ]
        );

        // 4. Proposals
        $proposal1 = Proposal::updateOrCreate(
            ['title' => 'Đề xuất mua sắm 5 máy chiếu phòng học tiếng Nhật & Hàn'],
            [
                'category' => 'Trang thiết bị đào tạo',
                'content' => 'Trang bị máy chiếu Sony 4K cho 5 phòng học mới tại Trung tâm Đào tạo Hoài Đức.',
                'amount' => 45000000,
                'paid_amount' => 45000000,
                'user_id' => $staff?->id,
                'approver_id' => $manager?->id,
                'priority' => ProposalPriority::High->value,
                'status' => 'approved',
                'reference_type' => 'general',
            ]
        );

        ProposalStep::updateOrCreate(
            ['proposal_id' => $proposal1->id, 'step_level' => 1],
            [
                'name' => 'Duyệt Trưởng phòng Nhân sự & Đào tạo',
                'approval_type' => 'or',
                'status' => 'approved',
            ]
        );

        $proposal2 = Proposal::updateOrCreate(
            ['title' => 'Đề xuất tạm ứng chi phí làm Visa đoàn xuất cảnh tháng 9'],
            [
                'category' => 'Hồ sơ xuất cảnh',
                'content' => 'Tạm ứng lệ phí nộp ĐSQ cho đoàn 15 học viên xuất cảnh Nhật Bản.',
                'amount' => 22500000,
                'paid_amount' => 0,
                'user_id' => $staff?->id,
                'approver_id' => $manager?->id,
                'priority' => ProposalPriority::Normal->value,
                'status' => 'pending',
                'reference_type' => 'student',
                'reference_id' => $student?->id,
            ]
        );

        // 5. Transactions
        $tx1 = Transaction::updateOrCreate(
            ['code' => 'THU-202607-001'],
            [
                'customer_name' => $student ? $student->full_name : 'Nguyễn Minh Tuấn',
                'address' => 'Hà Nội',
                'type' => 'income',
                'amount' => 15000000,
                'currency' => 'VND',
                'payment_method' => 'transfer',
                'status' => 'approved',
                'description' => 'Thu phí dịch thuật và nộp hồ sơ xin Visa du học Nhật',
                'reference_id' => $student?->id,
                'reference_type' => 'student',
                'user_id' => $staff?->id,
                'approved_by' => $manager?->id,
                'transaction_date' => now()->subDays(10),
                'bank_id' => $bank1->id,
            ]
        );

        $order = Order::firstOrCreate(
            ['order_code' => 'ORD-2026-001'],
            ['status' => 'completed']
        );

        PaymentReceipt::updateOrCreate(
            ['order_id' => $order->id, 'amount' => 15000000],
            [
                'payment_date' => now()->subDays(10)->toDateString(),
                'payment_method' => 'bank_transfer',
                'note' => 'Thu tiền cọc đơn hàng và phí dịch vụ',
                'created_by' => $staff?->id,
                'status' => 'approved',
            ]
        );

        if ($worker) {
            Transaction::updateOrCreate(
                ['code' => 'THU-202607-002'],
                [
                    'customer_name' => $worker->name,
                    'address' => 'Hà Nội',
                    'type' => 'income',
                    'amount' => 10000000,
                    'currency' => 'VND',
                    'payment_method' => 'transfer',
                    'status' => 'approved',
                    'description' => 'Thu tiền cọc thi tuyển Đơn hàng Lắp ráp điện tử Nagoya',
                    'reference_id' => $worker->id,
                    'reference_type' => 'worker',
                    'worker_id' => $worker->id,
                    'user_id' => $staff?->id,
                    'approved_by' => $manager?->id,
                    'transaction_date' => now()->subDays(5),
                    'bank_id' => $bank2->id,
                ]
            );
        }

        // Expense transaction for Proposal 1
        Transaction::updateOrCreate(
            ['code' => 'CHI-202607-001'],
            [
                'customer_name' => 'Công ty Máy tính & Thiết bị Số Hà Nội',
                'address' => 'Hà Nội',
                'type' => 'expense',
                'amount' => 45000000,
                'currency' => 'VND',
                'payment_method' => 'transfer',
                'status' => 'approved',
                'description' => 'Chi thanh toán tiền mua 5 máy chiếu Sony theo Tờ trình duyệt ngày ' . now()->subDays(12)->format('d/m/Y'),
                'proposal_id' => $proposal1->id,
                'user_id' => $staff?->id,
                'approved_by' => $manager?->id,
                'transaction_date' => now()->subDays(12),
                'bank_id' => $bank1->id,
            ]
        );
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PayrollTransaction;
use Carbon\Carbon;

class AutoApprovePayrollTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:auto-approve-payroll-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically approve pending bonus and penalty transactions after 3 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = Carbon::now()->subDays(3);

        $this->info("Starting auto-approval for transactions created before " . $cutoffDate->toDateTimeString());

        $transactions = PayrollTransaction::where('status', 'pending')
            ->whereIn('type', ['bonus', 'penalty'])
            ->where('created_at', '<=', $cutoffDate)
            ->get();

        $count = $transactions->count();

        if ($count === 0) {
            $this->info("No pending transactions found to approve.");
            return;
        }

        foreach ($transactions as $transaction) {
            $transaction->update(['status' => 'approved']);
            $this->line("Approved transaction ID: {$transaction->id} - Type: {$transaction->type} - Amount: {$transaction->amount}");
        }

        $this->info("Successfully approved {$count} transactions.");
    }
}

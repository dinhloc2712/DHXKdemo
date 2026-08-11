<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Transaction;

class RecalcFunds extends Command
{
    protected $signature = 'app:recalc-funds';
    protected $description = 'Recalculate funds for all users based on cash transactions';

    public function handle()
    {
        $this->info("Recalculating funds for all users...");
        User::all()->each(function ($u) {
            Transaction::recalculateFundForUser($u->id);
            $this->line("Recalculated for user ID {$u->id}");
        });
        $this->info("Done!");
    }
}

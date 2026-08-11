<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketFund extends Model
{
    protected $fillable = [
        'name',
        'imported_amount',
        'exported_amount',
        'balance',
        'note',
        'transaction_ids'
    ];

    protected $casts = [
        'transaction_ids' => 'array'
    ];

    /**
     * Process a finance transaction (Approved)
     */
    public function processTransaction(Transaction $transaction)
    {
        // Add to transaction_ids if not already there
        $ids = $this->transaction_ids ?: [];
        if (!in_array($transaction->id, $ids)) {
            $ids[] = $transaction->id;
            $this->transaction_ids = $ids;
        }

        $amount = $transaction->amount;

        // Nhập Quỹ (Phiếu Chi - Expense)
        if ($transaction->type === 'expense') {
            $this->imported_amount += $amount;
            $this->balance += $amount;
        } 
        // Xuất Quỹ (Phiếu Thu - Income)
        else if ($transaction->type === 'income') {
            $this->exported_amount += $amount;
            $this->balance -= $amount;
        }

        $this->save();
    }

    /**
     * Revert a finance transaction (Rejected/Deleted/Pending from Approved)
     */
    public function revertTransaction(Transaction $transaction)
    {
        $amount = $transaction->amount;

        // Revert Nhập Quỹ
        if ($transaction->type === 'expense') {
            $this->imported_amount -= $amount;
            $this->balance -= $amount;
        } 
        // Revert Xuất Quỹ
        else if ($transaction->type === 'income') {
            $this->exported_amount -= $amount;
            $this->balance += $amount;
        }

        $this->save();
    }

    /**
     * Get all transactions related to this fund
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'reference_id')->where('reference_type', 'ticket_fund');
    }

    public function getImportTransactionsAttribute()
    {
        $ids = $this->transaction_ids ?: [];
        return Transaction::query()
            ->where(function($query) {
                $query->where('reference_type', 'ticket_fund')
                      ->where('reference_id', $this->id)
                      ->where('type', 'expense');
            })
            ->orWhere(function($query) use ($ids) {
                $query->whereIn('id', $ids)
                      ->where('type', 'expense');
            })
            ->orderBy('transaction_date', 'desc')
            ->get();
    }

    public function getExportListAttribute()
    {
        $list = [];

        // 1. Add bookings (original exports) - exclude cancelled bookings
        $bookings = $this->bookings()->with('customerTransaction')
            ->where('fund_status', 'da_xuat')
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($bookings as $booking) {
            $txDate = null;
            if ($booking->customerTransaction) {
                $txDate = $booking->customerTransaction->transaction_date ?: $booking->customerTransaction->updated_at;
            }
            $list[] = [
                'code' => $booking->pnr_code ?: '---',
                'customer' => (string) $booking->primary_customer_name,
                'amount' => (float) ($booking->net_price ?? 0),
                'date' => $txDate ?: $booking->created_at,
                'type' => 'original',
            ];
        }

        // 2. Add approved ticket change transactions - exclude cancelled bookings
        $ids = $this->transaction_ids ?: [];
        $changeTransactions = Transaction::query()
            ->whereIn('id', $ids)
            ->where('reference_type', 'booking_change_customer_income')
            ->where('status', 'approved')
            ->get();

        foreach ($changeTransactions as $tx) {
            $booking = \App\Models\Booking::find($tx->reference_id);
            if ($booking && $booking->status !== 'cancelled') {
                $fundFee = 0;
                if (preg_match('/Phí quỹ:\s*([\d,]+)/', $tx->description, $matches)) {
                    $fundFee = (float) str_replace(',', '', $matches[1]);
                }
                $list[] = [
                    'code' => $booking->pnr_code ?: '---',
                    'customer' => $booking->primary_customer_name . ' (Đổi vé)',
                    'amount' => $fundFee,
                    'date' => $tx->transaction_date ?: $tx->updated_at,
                    'type' => 'change',
                ];
            }
        }

        // Sort by date desc
        usort($list, function($a, $b) {
            return $b['date'] <=> $a['date'];
        });

        return collect($list);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}

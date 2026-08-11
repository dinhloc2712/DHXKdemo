<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'customer_name',
        'address',
        'type',
        'amount',
        'currency',
        'payment_method',
        'status',
        'description',
        'reference_id',
        'reference_type',
        'proposal_id',
        'user_id',
        'approved_by',
        'worker_id',
        'person_type',
        'transaction_date',
        'bank_id',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'income' => 'Thu',
            'expense' => 'Chi',
            default => $this->type,
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cash' => 'Tiền mặt',
            'transfer' => 'Chuyển khoản',
            'bank_card' => 'Thẻ ngân hàng',
            'check' => 'Séc',
            default => $this->payment_method ?? '-',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'Đã duyệt',
            'pending' => 'Chờ xử lý',
            'rejected' => 'Từ chối',
            default => $this->status,
        };
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'bg-success',
            'pending' => 'bg-warning',
            'rejected' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public static function recalculateFundForUser($userId)
    {
        if (!$userId) return;

        $transactions = self::where('approved_by', $userId)
            ->where('status', 'approved')
            ->where('payment_method', 'cash')
            ->get();

        $totalsByCurrency = [];
        foreach ($transactions as $tx) {
            $currency = $tx->currency ?: 'VND';
            if (!isset($totalsByCurrency[$currency])) {
                $totalsByCurrency[$currency] = 0;
            }
            if ($tx->type === 'income') {
                $totalsByCurrency[$currency] += $tx->amount;
            } else {
                $totalsByCurrency[$currency] -= $tx->amount;
            }
        }

        if (empty($totalsByCurrency)) {
            $totalsByCurrency['VND'] = 0;
        }

        foreach ($totalsByCurrency as $currency => $total) {
            \App\Models\Fund::updateOrCreate(
                ['user_id' => $userId, 'currency' => $currency],
                ['total' => $total]
            );
        }
    }

    protected static function booted()
    {
        static::saving(function ($transaction) {
            if (in_array($transaction->status, ['approved', 'rejected'])) {
                if ($transaction->isDirty('status') || !$transaction->approved_by) {
                    $transaction->approved_by = auth()->id();
                }
            } else {
                $transaction->approved_by = null;
            }
        });

        static::created(function ($transaction) {
            if ($transaction->type === 'income' && $transaction->reference_type === 'student_fee') {
                $fee = \App\Models\StudentFee::find($transaction->reference_id);
                if ($fee && $fee->student) {
                    $student = $fee->student;
                    if (!$student->registration_date) {
                        $student->update([
                            'registration_date' => $transaction->transaction_date ?: now(),
                        ]);
                    }
                }
            }

            self::recalculateFundForUser($transaction->approved_by);
        });

        static::updated(function ($transaction) {
            self::recalculateFundForUser($transaction->approved_by);
            if ($transaction->isDirty('approved_by')) {
                self::recalculateFundForUser($transaction->getOriginal('approved_by'));
            }
        });

        static::deleted(function ($transaction) {
            self::recalculateFundForUser($transaction->approved_by);
        });
    }
}

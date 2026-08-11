<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'pnr_code',
        'airline_code',
        'customer_name',
        'quantity',
        'phone',
        'itinerary',
        'flight_date',
        'net_price',
        'selling_price',
        'status',
        'customer_payment_status',
        'seller_id',
        'trip_type',
        'note',
        'ticket_type',
        'ticket_fund_id',
        'fund_status',
        'refund_amount',
        'change_fee',
        'fund_fee',
        'services',
    ];

    protected $casts = [
        'customer_name' => 'array',
        'services'      => 'array',
    ];

    public function getServicesTotalAmount(): float
    {
        $services = $this->services ?: [];
        $total = 0;
        if (is_array($services)) {
            foreach ($services as $svc) {
                if (is_array($svc)) {
                    $qty = max(1, (int) ($svc['quantity'] ?? 1));
                    $price = (float) ($svc['price'] ?? 0);
                    $total += isset($svc['total']) ? (float) $svc['total'] : ($qty * $price);
                }
            }
        }
        return $total;
    }

    public function getPrimaryCustomerNameAttribute()
    {
        $names = $this->customer_name;
        if (is_array($names)) {
            $first = $names[0] ?? null;
            if (is_array($first)) {
                return $first['name'] ?? '';
            }
            return (string) $first;
        }
        return (string) $names;
    }

    public function getPrimaryCustomerCccdAttribute()
    {
        $names = $this->customer_name;
        if (is_array($names)) {
            $first = $names[0] ?? null;
            if (is_array($first)) {
                return $first['cccd'] ?? '';
            }
        }
        return '';
    }

    public function getFormattedCustomerNameAttribute()
    {
        $names = $this->customer_name;
        if (is_array($names)) {
            $list = [];
            foreach ($names as $item) {
                if (is_array($item)) {
                    $str = $item['name'] ?? '';
                    if (!empty($item['cccd'])) {
                        $str .= ' (CCCD: ' . $item['cccd'] . ')';
                    }
                    if ($str !== '') {
                        $list[] = $str;
                    }
                } else {
                    $list[] = (string) $item;
                }
            }
            return implode(', ', $list);
        }
        return (string) $names;
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function ticketFund()
    {
        return $this->belongsTo(TicketFund::class);
    }

    public function customerTransaction()
    {
        return $this->hasOne(Transaction::class, 'reference_id')
            ->where('reference_type', 'booking_customer_paid');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'reference_id');
    }

    public static function airlineNames()
    {
        return [
            'VN' => 'Vietnam Airlines',
            'VJ' => 'Vietjet Air',
            'QH' => 'Bamboo Airways',
            'VU' => 'Vietravel Airlines',
        ];
    }

    public function getAirlineNameAttribute()
    {
        return self::airlineNames()[$this->airline_code] ?? 'Không xác định';
    }

    public function getCustomerPaymentLabelAttribute()
    {
        if ($this->customer_payment_status === 'pending_approval') return 'Khách: Chờ duyệt';
        if ($this->customer_payment_status === 'pending_refund') return 'Khách: Chờ hoàn';
        if ($this->customer_payment_status === 'refunded') return 'Khách: Đã hoàn tiền';
        return $this->customer_payment_status === 'paid' ? 'Khách: Đã thu' : 'Khách: Chưa thu';
    }

    public function normalizeServicesPaidStatus(): void
    {
        $services = $this->services ?: [];
        if (empty($services) || !is_array($services)) {
            return;
        }

        $changed = false;

        if ($this->customer_payment_status !== 'paid') {
            foreach ($services as &$svc) {
                if (is_array($svc) && !empty($svc['is_paid'])) {
                    $svc['is_paid'] = false;
                    $changed = true;
                }
            }
        } else {
            $unapprovedTxs = Transaction::query()
                ->whereIn('reference_type', ['booking_service_income', 'booking_supplement_income'])
                ->where('reference_id', (string) $this->id)
                ->whereIn('status', ['pending', 'rejected'])
                ->get();

            if ($unapprovedTxs->isNotEmpty()) {
                foreach ($unapprovedTxs as $unapprovedTx) {
                    foreach ($services as &$svc) {
                        if (is_array($svc) && isset($svc['name']) && str_contains($unapprovedTx->description, $svc['name'])) {
                            if (!empty($svc['is_paid'])) {
                                $svc['is_paid'] = false;
                                $changed = true;
                            }
                        }
                    }
                }
            }
        }

        if ($changed) {
            $this->services = $services;
            $this->save();
        }
    }
}

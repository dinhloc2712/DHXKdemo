<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasFactory;
    protected $fillable = [
        'tour_code',
        'name',
        'type',
        'departure_date',
        'duration',
        'price',
        'max_participants',
        'status',
        'deposit_amount',
        'refund_amount',
        'web_price',
        'web_promotional_price',
        'destination',
        'price_includes',
        'price_excludes',
        'child_policy',
        'children_price',
        'baby_price',
        'in_charge_id',
        'consultant_id',
        'commission_percent',
        'deposit_payments',
        'payment_payments',
    ];

    const TYPE_DOMESTIC = 'DOMESTIC';
    const TYPE_OUTBOUND = 'OUTBOUND';

    const STATUS_OPEN = 'open';
    const STATUS_OPERATING = 'operating';
    const STATUS_LOCKED = 'locked';
    const STATUS_END = 'end';
    const STATUS_CLOSED = 'closed';
    const STATUS_DEPOSITED = 'đã cọc';
    const STATUS_PARTIALLY_DEPOSITED = 'cọc chưa đủ';
    const STATUS_PAID = 'đã thanh toán';
    const STATUS_PARTIALLY_PAID = 'thanh toán chưa đủ';
    const STATUS_CANCELED = 'hủy';

    /**
     * Helper để lấy danh sách loại tour (dùng cho select box ở view)
     */
    public static function getTypes()
    {
        return [
            self::TYPE_DOMESTIC => 'Trong nước',
            self::TYPE_OUTBOUND => 'Nước ngoài',
        ];
    }

    /**
     * Helper để lấy danh sách trạng thái
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_OPEN => 'Đang nhận khách',
            self::STATUS_OPERATING => 'Đang khởi hành',
            self::STATUS_LOCKED => 'Đã chốt',
            self::STATUS_DEPOSITED => 'Đã cọc',
            self::STATUS_PARTIALLY_DEPOSITED => 'Cọc chưa đủ',
            self::STATUS_PAID => 'Đã thanh toán',
            self::STATUS_PARTIALLY_PAID => 'Thanh toán chưa đủ',
            self::STATUS_END => 'Kết thúc',
            self::STATUS_CLOSED => 'Đã đóng',
            self::STATUS_CANCELED => 'Đã hủy',
        ];
    }

    protected $casts = [
        'departure_date' => 'date',
        'price' => 'decimal:2',
        'children_price' => 'integer',
        'baby_price' => 'integer',
        'commission_percent' => 'float',
        'deposit_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'deposit_payments' => 'array',
        'payment_payments' => 'array',
    ];

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function tourCustomers(): HasMany
    {
        return $this->hasMany(TourCustomer::class, 'tour_id');
    }

    public function serviceCosts(): HasMany
    {
        return $this->hasMany(TourServiceCost::class);
    }

    public function managementCosts(): HasMany
    {
        return $this->hasMany(TourManagementCost::class);
    }

    public function materialCosts(): HasMany
    {
        return $this->hasMany(TourMaterialCost::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'reference_id')
            ->whereIn('reference_type', ['tour_deposit_part', 'tour_payment_part']);
    }

    public function inCharge()
    {
        return $this->belongsTo(User::class, 'in_charge_id');
    }

    public function consultant()
    {
        return $this->belongsTo(User::class, 'consultant_id');
    }

    public function getTotalParticipantsAttribute()
    {
        return $this->tourCustomers->sum(function ($customer) {
            return (int)$customer->adult_count + (int)$customer->child_count + (int)$customer->infant_count;
        });
    }

    public function getProgressPercentageAttribute()
    {
        $max = (int)($this->max_participants ?? 0);
        if ($max <= 0) return 0;

        $total = $this->total_participants;
        $percent = ($total / $max) * 100;

        return $percent > 100 ? 100 : $percent;
    }

    public function getRevenueAttribute()
    {
        $revenue = 0;
        $tourPrice = (float)($this->price ?? 0);
        foreach ($this->tourCustomers as $customer) {
            $adultCost = $tourPrice * ($customer->adult_count ?? 0);
            $childCost = $tourPrice * ($customer->child_count ?? 0) * ($this->children_price ?? 0) / 100;
            $infantCost = $tourPrice * ($customer->infant_count ?? 0) * ($this->baby_price ?? 0) / 100;
            $revenue += $adultCost + $childCost + $infantCost;
        }
        return $revenue;
    }
}

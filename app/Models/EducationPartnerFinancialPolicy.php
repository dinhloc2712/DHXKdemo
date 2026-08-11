<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationPartnerFinancialPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'education_partner_id',
        'policy_group',
        'title',
        'amount',
        'period_unit',
        'mandatory_months',
        'action_type',
        'currency',
        'conditions',
        'reason',
        'sort_order',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'mandatory_months' => 'integer',
        'sort_order' => 'integer',
    ];

    public function partner()
    {
        return $this->belongsTo(EducationPartner::class, 'education_partner_id');
    }
}

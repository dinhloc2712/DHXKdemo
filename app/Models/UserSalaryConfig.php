<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSalaryConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'official_salary',
        'base_salary',
        'kpi_salary',
        'default_bonus',
        'position_allowance',
        'responsibility_allowance',
        'probation_allowance',
        'paid_leave_days',
        'overtime_normal_hours',
        'overtime_holiday_hours',
        'health_insurance_percent',
        'insurance_amount',
    ];

    protected $casts = [
        'official_salary' => 'float',
        'base_salary' => 'float',
        'kpi_salary' => 'float',
        'default_bonus' => 'float',
        'position_allowance' => 'float',
        'responsibility_allowance' => 'float',
        'probation_allowance' => 'float',
        'insurance_amount' => 'float',
        'paid_leave_days' => 'float',
        'overtime_normal_hours' => 'float',
        'overtime_holiday_hours' => 'float',
        'health_insurance_percent' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

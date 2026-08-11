<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'user_id',
        'month',
        'year',
        'base_salary',
        'official_salary',
        'kpi_salary',
        'default_bonus_config',
        'position_allowance',
        'responsibility_allowance',
        'probation_allowance',
        'standard_days',
        'actual_working_days',
        'salary_earned',
        'position_earned',
        'responsibility_earned',
        'probation_earned',
        'support_earned',
        'base_day_earned',
        'overtime_normal_earned',
        'overtime_holiday_earned',
        'paid_leave_earned',
        'total_bonus',
        'total_penalty',
        'total_advance',
        'net_salary',
        'status',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'official_salary' => 'decimal:2',
        'kpi_salary' => 'decimal:2',
        'default_bonus_config' => 'decimal:2',
        'position_allowance' => 'decimal:2',
        'responsibility_allowance' => 'decimal:2',
        'probation_allowance' => 'decimal:2',
        'standard_days' => 'decimal:2',
        'actual_working_days' => 'decimal:2',
        'salary_earned' => 'decimal:2',
        'position_earned' => 'decimal:2',
        'responsibility_earned' => 'decimal:2',
        'probation_earned' => 'decimal:2',
        'support_earned' => 'decimal:2',
        'base_day_earned' => 'decimal:2',
        'overtime_normal_earned' => 'decimal:2',
        'overtime_holiday_earned' => 'decimal:2',
        'paid_leave_earned' => 'decimal:2',
        'total_bonus' => 'decimal:2',
        'total_penalty' => 'decimal:2',
        'total_advance' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(PayrollTransaction::class);
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'extension',
        'province_id',
        'ward_id',
        'street_address',
        'avatar',
        'is_active',
        'code',
        'position',
        'start_date',
        'department_id',
        'branch_id',
        'company_name',
        'tax_code',
        'bank_account',
        'bank_name',
        'matbao_taxcode',
        'matbao_username',
        'matbao_password',
        'matbao_signature_image',
        'mysign_client_id',
        'mysign_client_secret',
        'mysign_profile_id',
        'mysign_user_id',
        'mysign_credential_id',
        'mysign_signature_image',
        'degree',
        'major',
        // HR Fields
        'date_of_birth',
        'cccd_number',
        'cccd_issued_date',
        'joined_date',
        'resignation_date',
        'employment_status',
        'contract_type',
        'intern_from',
        'intern_to',
        'probation_from',
        'probation_to',
        'contract1_from',
        'contract1_to',
        'contract2_from',
        'contract2_to',
        'contract_indefinite_from',
        'user_id',
    ];

    /**
     * Check if user has a specific permission via their role
     */
    public function hasPermission($permissionName)
    {
        if (! $this->role) {
            return false;
        }

        // Admin role has all permissions (optional override - mimicking GiaBao)
        if (strtolower($this->role->name) === 'admin') {
            return true;
        }

        return $this->role->permissions()->where('name', $permissionName)->exists();
    }

    /**
     * Check if user has a specific role by name
     */
    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }

    /**
     * Check if user is an administrator.
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is a department head.
     */
    public function isDeptHead()
    {
        if (!$this->role) return false;
        return in_array($this->role->display_name, ['Trưởng phòng', 'Trưởng Phòng', 'trưởng phòng']);
    }

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the manager (supervisor) of this user.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the subordinates of this user.
     */
    public function subordinates()
    {
        return $this->hasMany(User::class, 'user_id');
    }

    /**
     * Get all subordinate IDs recursively.
     */
    public function getAllSubordinateIds(): array
    {
        $allSubordinateIds = [];
        foreach ($this->subordinates as $subordinate) {
            $allSubordinateIds[] = $subordinate->id;
            $allSubordinateIds = array_merge($allSubordinateIds, $subordinate->getAllSubordinateIds());
        }
        return array_unique($allSubordinateIds);
    }

    /**
     * Get the proposals created by the user
     */
    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'user_id');
    }

    /**
     * News created by this user
     */
    public function createdNews()
    {
        return $this->hasMany(News::class, 'created_by');
    }

    /**
     * News that this user has read
     */
    public function readNews()
    {
        return $this->hasMany(NewsRead::class, 'user_id');
    }

    /**
     * Get unread news count for this user
     */
    public function unreadNewsCount()
    {
        // We will define this logic either here or in a View Composer / Service.
        // For now we can fetch the count of available news minus read news.
        $readNewsIds = $this->readNews()->pluck('news_id')->toArray();

        return News::where(function ($query) {
            $query->where('recipient_type', 'all')
                ->orWhere(function ($q) {
                    $q->where('recipient_type', 'role')
                        ->whereJsonContains('recipient_ids', (string) $this->role_id);
                })
                ->orWhere(function ($q) {
                    $q->where('recipient_type', 'user')
                        ->whereJsonContains('recipient_ids', (string) $this->id);
                });
        })->whereNotIn('id', $readNewsIds)->count();
    }

    /**
     * Get unread news list for this user
     */
    public function unreadNews($limit = 5)
    {
        $readNewsIds = $this->readNews()->pluck('news_id')->toArray();

        return News::where(function ($query) {
            $query->where('recipient_type', 'all')
                ->orWhere(function ($q) {
                    $q->where('recipient_type', 'role')
                        ->whereJsonContains('recipient_ids', (string) $this->role_id);
                })
                ->orWhere(function ($q) {
                    $q->where('recipient_type', 'user')
                        ->whereJsonContains('recipient_ids', (string) $this->id);
                });
        })->whereNotIn('id', $readNewsIds)->latest()->take($limit)->get();
    }

    /**
     * Get the number of proposals pending approval by this user
     */
    public function pendingProposalsCount()
    {
        $userId = $this->id;
        return \App\Models\Proposal::where('status', 'pending')
            ->whereHas('steps', function ($q) use ($userId) {
                $q->where('status', 'pending')
                  ->whereRaw('step_level = (SELECT MIN(step_level) FROM proposal_steps AS ps WHERE ps.proposal_id = proposal_steps.proposal_id AND ps.status = "pending")')
                  ->whereHas('approvals', function ($sq) use ($userId) {
                      $sq->where('user_id', $userId)->where('status', 'pending');
                  });
            })->count();
    }

    /**
     * Get the work shifts for the user.
     */
    public function workShifts()
    {
        return $this->belongsToMany(WorkShift::class, 'work_shift_user')
            ->withPivot('day_of_week', 'is_online')
            ->withTimestamps();
    }

    /**
     * Chat conversations this user participates in
     */
    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user')
            ->withPivot('read_at')
            ->withTimestamps();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'          => 'datetime',
        'commission_rate'            => 'decimal:2',
        'start_date'                 => 'date',
        // HR Fields
        'date_of_birth'              => 'date',
        'cccd_issued_date'           => 'date',
        'joined_date'                => 'date',
        'resignation_date'           => 'date',
        'intern_from'                => 'date',
        'intern_to'                  => 'date',
        'probation_from'             => 'date',
        'probation_to'               => 'date',
        'contract1_from'             => 'date',
        'contract1_to'               => 'date',
        'contract2_from'             => 'date',
        'contract2_to'               => 'date',
        'contract_indefinite_from'   => 'date',
    ];

    public function customerOrders()
    {
        return $this->hasMany(Order::class, 'customer_id', 'id');
    }

    public function referralOrders()
    {
        return $this->hasMany(Order::class, 'referrer_id', 'id');
    }

    public function createdPayments(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class, 'created_by');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function payrollTransactions()
    {
        return $this->hasMany(PayrollTransaction::class);
    }

    public function salaryConfig()
    {
        return $this->hasOne(UserSalaryConfig::class);
    }
}

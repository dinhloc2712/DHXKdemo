<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\StudentProfile;

class Dormitory extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'bed_count',
        'available_beds',
        'room_type',
        'last_electricity_index',
        'electricity_price',
        'water_price',
    ];

    /**
     * Get all stay histories in this room.
     */
    public function histories()
    {
        return $this->hasMany(DormitoryStudentHistory::class, 'dormitory_id');
    }

    /**
     * Get the student profiles currently active in the room.
     */
    public function studentProfiles()
    {
        return $this->belongsToMany(StudentProfile::class, 'dormitory_student_histories', 'dormitory_id', 'student_profile_id')
            ->wherePivot('status', 'active')
            ->withPivot('check_in_date', 'check_out_date', 'status', 'note')
            ->withTimestamps();
    }

    /**
     * Get the active history records for this room.
     */
    public function activeHistories()
    {
        return $this->hasMany(DormitoryStudentHistory::class, 'dormitory_id')->where('status', 'active');
    }

    /**
     * Get monthly utility bills of this room.
     */
    public function utilityBills()
    {
        return $this->hasMany(DormitoryUtilityBill::class, 'dormitory_id')->orderByDesc('billing_month');
    }

    /**
     * Accessor for student_profile_ids to maintain backward compatibility with views and controllers.
     */
    public function getStudentProfileIdsAttribute()
    {
        return $this->studentProfiles()->pluck('student_profiles.id')->toArray();
    }
}

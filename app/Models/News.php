<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'content',
        'attachment',
        'recipient_type',
        'recipient_ids',
        'created_by',
        'is_pinned'
    ];

    protected $casts = [
        'recipient_ids' => 'array',
        'attachment' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reads()
    {
        return $this->hasMany(NewsRead::class);
    }

    public function isReadBy(User $user)
    {
        return $this->reads()->where('user_id', $user->id)->exists();
    }

    /**
     * Gửi thông báo cho giáo viên chủ nhiệm khi có học viên mới vào lớp.
     */
    public static function notifyTeacherNewStudent(Classroom $classroom, StudentProfile $student)
    {
        if (!$classroom->teacher_id) {
            return;
        }

        $link = '<br><br><a href="' . route('admin.classrooms.show', $classroom) . '" class="btn btn-sm btn-primary">Xem chi tiết lớp học</a>';
        
        self::create([
            'title' => 'Học viên mới được xếp vào lớp ' . $classroom->name,
            'content' => "Học viên <strong>{$student->full_name}</strong> (Mã HV: " . ($student->student_code ?: '—') . ") đã được xếp vào lớp <strong>{$classroom->name}</strong> do bạn làm giáo viên chủ nhiệm." . $link,
            'recipient_type' => 'user',
            'recipient_ids' => [(string) $classroom->teacher_id],
            'created_by' => auth()->id() ?? 1,
            'is_pinned' => false,
        ]);
    }

    /**
     * Gửi thông báo cho giáo viên khi được phân công làm giáo viên chủ nhiệm lớp học.
     */
    public static function notifyTeacherAssignedClassroom(Classroom $classroom)
    {
        if (!$classroom->teacher_id) {
            return;
        }

        $link = '<br><br><a href="' . route('admin.classrooms.show', $classroom) . '" class="btn btn-sm btn-primary">Xem chi tiết lớp học</a>';
        
        self::create([
            'title' => 'Phân công giáo viên chủ nhiệm lớp ' . $classroom->name,
            'content' => "Bạn đã được phân công làm giáo viên chủ nhiệm cho lớp học <strong>{$classroom->name}</strong> (Mã lớp: " . ($classroom->code ?: '—') . ")." . $link,
            'recipient_type' => 'user',
            'recipient_ids' => [(string) $classroom->teacher_id],
            'created_by' => auth()->id() ?? 1,
            'is_pinned' => false,
        ]);
    }

    /**
     * Gửi thông báo cho tất cả mọi người khi có lịch khai giảng mới được công bố.
     */
    public static function notifyClassSchedulePublished(ClassSchedule $schedule)
    {
        $link = '<br><br><a href="' . route('admin.class-schedules.show', $schedule) . '" class="btn btn-sm btn-primary">Xem chi tiết lịch khai giảng</a>';

        self::create([
            'title' => 'Lịch khai giảng mới: ' . $schedule->title,
            'content' => "Lịch khai giảng <strong>{$schedule->title}</strong>" . ($schedule->week_label ? " ({$schedule->week_label})" : '') . " đã được công bố." . $link,
            'recipient_type' => 'all',
            'recipient_ids' => null,
            'created_by' => auth()->id() ?? 1,
            'is_pinned' => false,
        ]);
    }
}

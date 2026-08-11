<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeachingTemplate;
use App\Models\TeachingTemplateSession;
use App\Models\Classroom;
use App\Models\ClassroomAttendance;
use App\Models\ClassroomAttendanceStudent;
use App\Models\ClassroomGrade;
use App\Models\ClassroomFinalGrade;
use App\Models\StudentProfile;
use App\Models\User;

class ClassroomAndTeachingSeeder extends Seeder
{
    public function run(): void
    {
        $teacherJp = User::where('email', 'teacher1@kbtech.edu.vn')->first() ?? User::first();
        $teacherKr = User::where('email', 'teacher2@kbtech.edu.vn')->first() ?? User::first();
        $students = StudentProfile::all();

        // 1. Teaching Template
        $templateJp = TeachingTemplate::updateOrCreate(
            ['name' => 'Chương trình Tiếng Nhật Sơ cấp N5 (Minna no Nihongo)'],
            [
                'created_by' => $teacherJp?->id,
                'description' => 'Khóa học 50 bài Minna no Nihongo dành cho du học sinh và TTS đi Nhật.',
            ]
        );

        for ($i = 1; $i <= 5; $i++) {
            TeachingTemplateSession::updateOrCreate(
                ['template_id' => $templateJp->id, 'title' => "Bài $i: Bảng chữ cái & Chào hỏi cơ bản"],
                [
                    'sort_order' => $i,
                ]
            );
        }

        // 2. Classrooms
        $class1 = Classroom::updateOrCreate(
            ['code' => 'LOPHOC-JP-N5-01'],
            [
                'name' => 'Lớp Tiếng Nhật N5 - Khóa K15',
                'subject' => 'Tiếng Nhật N5',
                'teacher_id' => $teacherJp?->id,
                'room' => 'Phòng 201 - Tầng 2',
                'shift' => 'Ca sáng (08:00 - 11:30)',
                'start_date' => now()->subMonths(1)->toDateString(),
                'end_date' => now()->addMonths(2)->toDateString(),
                'max_students' => 20,
                'status' => 'active',
                'actual_progress' => 'Đã hoàn thành Bài 12/25',
                'notes' => 'Lớp học nghiêm túc, tỉ lệ chuyên cần cao.',
            ]
        );

        $class2 = Classroom::updateOrCreate(
            ['code' => 'LOPHOC-KR-SC-01'],
            [
                'name' => 'Lớp Tiếng Hàn Sơ cấp 1 - Khóa H05',
                'subject' => 'Tiếng Hàn TOPIK 1',
                'teacher_id' => $teacherKr?->id,
                'room' => 'Phòng 302 - Tầng 3',
                'shift' => 'Ca chiều (13:30 - 17:00)',
                'start_date' => now()->subMonths(2)->toDateString(),
                'end_date' => now()->addMonths(1)->toDateString(),
                'max_students' => 15,
                'status' => 'active',
                'actual_progress' => 'Đã hoàn thành Bài 8/15',
                'notes' => 'Lớp chuẩn bị thi TOPIK cấp 1.',
            ]
        );

        // 3. Attach students to classrooms
        foreach ($students as $index => $student) {
            $targetClass = ($index % 2 === 0) ? $class1 : $class2;
            $targetClass->students()->syncWithoutDetaching([
                $student->id => [
                    'enrolled_at' => now()->subMonths(1),
                    'status' => 'active',
                    'attitude' => 5,
                ]
            ]);

            // 4. Attendance
            $att = ClassroomAttendance::updateOrCreate(
                ['classroom_id' => $targetClass->id, 'date' => now()->subDays(2)->toDateString()],
                [
                    'session' => 'Morning',
                    'note' => 'Điểm danh buổi học định kỳ',
                    'recorded_by' => $targetClass->teacher_id,
                ]
            );

            ClassroomAttendanceStudent::updateOrCreate(
                ['attendance_id' => $att->id, 'student_id' => $student->id],
                [
                    'status' => 'present',
                    'note' => 'Đến đúng giờ',
                ]
            );

            // 5. Grades
            ClassroomGrade::updateOrCreate(
                ['classroom_id' => $targetClass->id, 'student_id' => $student->id, 'grade_type' => 'Kiểm tra giữa kỳ'],
                [
                    'scores' => ['Nghe' => 8.5, 'Đọc' => 9.0, 'Từ vựng' => 8.0],
                    'graded_at' => now()->subDays(5)->toDateString(),
                    'note' => 'Kết quả làm bài rất tốt',
                    'recorded_by' => $targetClass->teacher_id,
                ]
            );

            ClassroomFinalGrade::updateOrCreate(
                ['classroom_id' => $targetClass->id, 'student_id' => $student->id],
                [
                    'score_30' => 8.5,
                    'score_50' => 9.0,
                    'score_20' => 8.0,
                    'total_score' => 8.6,
                    'details' => ['Chuyên cần' => 10, 'Giữa kỳ' => 8.5, 'Thái độ' => 9],
                    'note' => 'Đủ điều kiện xuất cảnh / tiến cử trường',
                ]
            );
        }
    }
}

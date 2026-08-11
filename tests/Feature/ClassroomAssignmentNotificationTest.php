<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Role;
use App\Models\News;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ClassroomAssignmentNotificationTest extends TestCase
{
    use DatabaseTransactions;

    protected $admin;
    protected $teacher;
    protected $student;
    protected $classroom;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Admin role & user
        $adminRole = Role::firstOrCreate([
            'name' => 'admin'
        ], [
            'display_name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
        ]);

        // Create Teacher role & user
        $teacherRole = Role::firstOrCreate([
            'name' => 'teacher'
        ], [
            'display_name' => 'Teacher',
            'guard_name' => 'web',
        ]);

        $this->teacher = User::factory()->create([
            'role_id' => $teacherRole->id,
            'name' => 'Cô Giáo Thảo',
        ]);

        // Create student
        $this->student = StudentProfile::create([
            'full_name' => 'Nguyễn Văn A',
            'student_code' => 'SV001',
            'date_of_birth' => '2000-01-01',
            'student_phone' => '0987654321',
            'address' => 'Hà Nội',
        ]);

        // Create classroom assigned to teacher
        $this->classroom = Classroom::create([
            'code' => 'CLASS-01',
            'name' => 'Lớp Tiếng Hàn K1',
            'subject' => 'kr',
            'status' => 'active',
            'teacher_id' => $this->teacher->id,
        ]);
    }

    public function test_notification_sent_when_assigning_via_education_student_controller()
    {
        $this->actingAs($this->admin);

        // Ensure no notifications exist initially
        $this->assertEquals(0, News::count());

        // Call updateClassrooms to assign student to classroom
        $response = $this->postJson(route('admin.education-students.update-classrooms', $this->student), [
            'classroom_ids' => [$this->classroom->id],
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        // Verify notification is created for teacher
        $this->assertEquals(1, News::count());
        $news = News::first();
        $this->assertEquals('user', $news->recipient_type);
        $this->assertContains((string)$this->teacher->id, $news->recipient_ids);
        $this->assertStringContainsString($this->student->full_name, $news->content);
        $this->assertStringContainsString($this->classroom->name, $news->content);

        // Call again with same classroom, no duplicate notification should be sent
        $response = $this->postJson(route('admin.education-students.update-classrooms', $this->student), [
            'classroom_ids' => [$this->classroom->id],
        ]);
        $response->assertOk();
        $this->assertEquals(1, News::count());
    }

    public function test_notification_sent_when_assigning_via_classroom_store()
    {
        $this->actingAs($this->admin);

        // Ensure no notifications exist initially
        $this->assertEquals(0, News::count());

        // Call store to create a new classroom with student attached
        $response = $this->post(route('admin.classrooms.store'), [
            'code' => 'CLASS-NEW',
            'name' => 'Lớp Tiếng Nhật N3',
            'teacher_id' => $this->teacher->id,
            'status' => 'active',
            'student_ids' => [$this->student->id],
        ]);

        $response->assertRedirect();

        // Verify notifications are created for teacher (1 for new student, 1 for assignment)
        $this->assertEquals(2, News::count());

        $newStudentNews = News::where('title', 'like', '%Học viên mới được xếp vào lớp%')->first();
        $this->assertNotNull($newStudentNews);
        $this->assertEquals('user', $newStudentNews->recipient_type);
        $this->assertContains((string)$this->teacher->id, $newStudentNews->recipient_ids);
        $this->assertStringContainsString($this->student->full_name, $newStudentNews->content);
        $this->assertStringContainsString('Lớp Tiếng Nhật N3', $newStudentNews->content);

        $assignedNews = News::where('title', 'like', '%Phân công giáo viên chủ nhiệm lớp%')->first();
        $this->assertNotNull($assignedNews);
        $this->assertEquals('user', $assignedNews->recipient_type);
        $this->assertContains((string)$this->teacher->id, $assignedNews->recipient_ids);
    }

    public function test_notification_sent_when_assigning_via_classroom_update()
    {
        $this->actingAs($this->admin);

        // First student is already in the class
        $this->classroom->students()->attach($this->student->id, [
            'enrolled_at' => '2026-06-18',
            'status' => 'active',
        ]);

        // Second student is not in the class
        $student2 = StudentProfile::create([
            'full_name' => 'Trần Thị B',
            'student_code' => 'SV002',
            'date_of_birth' => '2001-02-02',
            'student_phone' => '0987654322',
            'address' => 'Hải Phòng',
        ]);

        // Ensure no notifications exist initially
        $this->assertEquals(0, News::count());

        // Update classroom to contain both students (student2 is new)
        $response = $this->put(route('admin.classrooms.update', $this->classroom), [
            'code' => $this->classroom->code,
            'name' => $this->classroom->name,
            'teacher_id' => $this->teacher->id,
            'status' => $this->classroom->status,
            'student_ids' => [$this->student->id, $student2->id],
        ]);

        $response->assertRedirect();

        // Verify only ONE notification is created (specifically for student2 since teacher didn't change)
        $this->assertEquals(1, News::count());
        $news = News::first();
        $this->assertEquals('user', $news->recipient_type);
        $this->assertContains((string)$this->teacher->id, $news->recipient_ids);
        $this->assertStringContainsString($student2->full_name, $news->content);
        $this->assertStringNotContainsString($this->student->full_name, $news->content);
    }

    public function test_notification_sent_when_teacher_assigned_on_classroom_creation()
    {
        $this->actingAs($this->admin);

        // Ensure no notifications exist initially
        $this->assertEquals(0, News::count());

        // Create a classroom with teacher, no students
        $response = $this->post(route('admin.classrooms.store'), [
            'code' => 'CLASS-TEST-1',
            'name' => 'Lớp Tiếng Hàn Sơ Cấp',
            'teacher_id' => $this->teacher->id,
            'status' => 'active',
        ]);

        $response->assertRedirect();

        // Verify notification is created for teacher
        $this->assertEquals(1, News::count());
        $news = News::first();
        $this->assertEquals('user', $news->recipient_type);
        $this->assertContains((string)$this->teacher->id, $news->recipient_ids);
        $this->assertStringContainsString('Phân công giáo viên chủ nhiệm lớp Lớp Tiếng Hàn Sơ Cấp', $news->title);
    }

    public function test_notification_sent_when_teacher_assigned_on_classroom_update()
    {
        $this->actingAs($this->admin);

        // Create a classroom with NO teacher
        $classroom = Classroom::create([
            'code' => 'CLASS-NO-TEACHER',
            'name' => 'Lớp Chờ GV',
            'status' => 'active',
        ]);

        // Ensure no notifications exist initially
        $this->assertEquals(0, News::count());

        // Update classroom to assign the teacher
        $response = $this->put(route('admin.classrooms.update', $classroom), [
            'code' => $classroom->code,
            'name' => $classroom->name,
            'teacher_id' => $this->teacher->id,
            'status' => $classroom->status,
        ]);

        $response->assertRedirect();

        // Verify teacher assignment notification is created
        $this->assertEquals(1, News::count());
        $news = News::first();
        $this->assertEquals('user', $news->recipient_type);
        $this->assertContains((string)$this->teacher->id, $news->recipient_ids);
        $this->assertStringContainsString('Phân công giáo viên chủ nhiệm lớp Lớp Chờ GV', $news->title);
    }

    public function test_notification_sent_when_teacher_assigned_via_class_schedule()
    {
        $this->actingAs($this->admin);

        // Classroom 1: Existing, has NO teacher
        $classroom = Classroom::create([
            'code' => 'SCHEDULE-TEACHER-01',
            'name' => 'Lớp Phân Công Qua Lịch',
            'status' => 'active',
        ]);

        // Ensure no notifications exist initially
        $this->assertEquals(0, News::count());

        $payload = [
            'title' => 'Lịch Tuần Mới',
            'items' => [
                [
                    'schedule_date' => '2026-06-22',
                    'classroom_id' => (string) $classroom->id,
                    'teacher_id' => (string) $this->teacher->id,
                ],
            ]
        ];

        $response = $this->post(route('admin.class-schedules.store'), $payload);
        $response->assertRedirect();

        // Verify notification is created for teacher
        $this->assertEquals(1, News::count());
        $news = News::first();
        $this->assertEquals('user', $news->recipient_type);
        $this->assertContains((string)$this->teacher->id, $news->recipient_ids);
        $this->assertStringContainsString('Phân công giáo viên chủ nhiệm lớp Lớp Phân Công Qua Lịch', $news->title);
    }

    public function test_classroom_auto_transitions_to_finished_when_end_date_in_past()
    {
        $this->actingAs($this->admin);

        // 1. Create a classroom with active status but end_date in the past
        $classroom = Classroom::create([
            'code' => 'AUTO-CLOSE-01',
            'name' => 'Lớp Hết Hạn',
            'status' => 'active',
            'end_date' => '2026-06-01', // well in the past relative to current time 2026-06-24
        ]);

        // It should be saved as 'finished' automatically via the model event
        $this->assertEquals('finished', $classroom->status);

        // 2. Create another classroom with status 'active' and end_date in the future (saving doesn't transition it)
        $classroomFuture = Classroom::create([
            'code' => 'AUTO-CLOSE-02',
            'name' => 'Lớp Chưa Hết Hạn',
            'status' => 'active',
            'end_date' => '2026-07-01', // future relative to current time 2026-06-24
        ]);
        $this->assertEquals('active', $classroomFuture->status);

        // Manually update its end_date to the past in database bypassing model saving event to simulate time passage
        \DB::table('classrooms')->where('id', $classroomFuture->id)->update([
            'end_date' => '2026-06-01',
        ]);

        // Call the ClassroomController index action which runs the middleware
        $response = $this->get(route('admin.classrooms.index'));
        $response->assertOk();

        // Verify the classroom's status has now been updated to 'finished'
        $classroomFuture->refresh();
        $this->assertEquals('finished', $classroomFuture->status);
    }
}

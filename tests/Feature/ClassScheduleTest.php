<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\ClassSchedule;
use App\Models\ClassScheduleItem;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ClassScheduleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_can_store_schedule_with_existing_and_new_classrooms()
    {
        // Create an admin role and user
        $role = \App\Models\Role::firstOrCreate([
            'name' => 'admin'
        ], [
            'display_name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create([
            'role_id' => $role->id,
        ]);
        $this->actingAs($admin);

        // Create an existing classroom
        $existingClassroom = Classroom::create([
            'code' => 'TEST-01',
            'name' => 'Lớp Tiếng Nhật N5',
            'subject' => 'jp',
            'status' => 'active',
        ]);

        $payload = [
            'title' => 'Lịch Tuần Mới',
            'week_label' => 'Tuần 1',
            'week_start' => '2026-06-22',
            'week_end' => '2026-06-28',
            'is_published' => '1',
            'notes' => 'Ghi chú tuần',
            'items' => [
                // 1. Existing classroom
                [
                    'schedule_date' => '2026-06-22',
                    'classroom_id' => (string) $existingClassroom->id,
                    'start_time' => '08:00',
                    'end_time' => '10:00',
                    'note' => 'Học bài 1',
                ],
                // 2. New classroom (will be auto-created with subject jp)
                [
                    'schedule_date' => '2026-06-23',
                    'classroom_id' => 'Lớp N4 Tiếng Nhật Khai Giảng',
                    'start_time' => '10:00',
                    'end_time' => '12:00',
                    'note' => 'Khai giảng',
                ],
                // 3. New classroom (will be auto-created with subject en)
                [
                    'schedule_date' => '2026-06-24',
                    'classroom_id' => 'Lớp IELTS Target 6.5',
                    'start_time' => '14:00',
                    'end_time' => '16:00',
                    'note' => 'Test đầu vào',
                ],
                // 4. Empty classroom
                [
                    'schedule_date' => '2026-06-25',
                    'classroom_id' => '',
                    'start_time' => '08:00',
                    'end_time' => '10:00',
                    'note' => 'Nghỉ lễ',
                ],
            ]
        ];

        $response = $this->post(route('admin.class-schedules.store'), $payload);

        $response->assertRedirect();
        
        // Assert Schedule is created
        $schedule = ClassSchedule::first();
        $this->assertNotNull($schedule);
        $this->assertEquals('Lịch Tuần Mới', $schedule->title);
        $this->assertEquals(1, $schedule->is_published);

        // Assert Classrooms are created correctly
        $this->assertTrue(Classroom::where('name', 'Lớp N4 Tiếng Nhật Khai Giảng')->exists());
        $this->assertTrue(Classroom::where('name', 'Lớp IELTS Target 6.5')->exists());

        $newJpClass = Classroom::where('name', 'Lớp N4 Tiếng Nhật Khai Giảng')->first();
        $newEnClass = Classroom::where('name', 'Lớp IELTS Target 6.5')->first();

        // Check auto-guessed subjects
        $this->assertEquals('jp', $newJpClass->subject);
        $this->assertEquals('en', $newEnClass->subject);

        // Assert ClassScheduleItems are created and linked correctly
        $items = ClassScheduleItem::orderBy('sort_order')->get();
        $this->assertCount(4, $items);

        // First item (Existing Classroom)
        $this->assertEquals($existingClassroom->id, $items[0]->classroom_id);
        $this->assertEquals('T2', $items[0]->day_of_week);

        // Second item (New JP Classroom)
        $this->assertEquals($newJpClass->id, $items[1]->classroom_id);
        $this->assertEquals('T3', $items[1]->day_of_week);

        // Third item (New EN Classroom)
        $this->assertEquals($newEnClass->id, $items[2]->classroom_id);
        $this->assertEquals('T4', $items[2]->day_of_week);

        // Fourth item (Empty Classroom)
        $this->assertNull($items[3]->classroom_id);
        $this->assertEquals('T5', $items[3]->day_of_week);
    }

    public function test_teacher_assignment_during_schedule_storage()
    {
        $role = \App\Models\Role::firstOrCreate([
            'name' => 'admin'
        ], [
            'display_name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create([
            'role_id' => $role->id,
        ]);
        $this->actingAs($admin);

        // Create a teacher
        $teacher = User::factory()->create();

        // Classroom 1: Existing, has NO teacher
        $classroomNoTeacher = Classroom::create([
            'code' => 'TEACHER-01',
            'name' => 'Lớp Không Giáo Viên',
            'status' => 'active',
        ]);

        // Classroom 2: Existing, ALREADY has a teacher
        $existingTeacher = User::factory()->create();
        $classroomWithTeacher = Classroom::create([
            'code' => 'TEACHER-02',
            'name' => 'Lớp Đã Có Giáo Viên',
            'status' => 'active',
            'teacher_id' => $existingTeacher->id,
        ]);

        $payload = [
            'title' => 'Lịch Phân Công GV',
            'items' => [
                // 1. Existing classroom with no teacher -> should assign teacher & subject
                [
                    'schedule_date' => '2026-06-22',
                    'classroom_id' => (string) $classroomNoTeacher->id,
                    'teacher_id' => (string) $teacher->id,
                    'subject' => 'kr',
                ],
                // 2. Existing classroom with teacher -> should NOT change teacher
                [
                    'schedule_date' => '2026-06-23',
                    'classroom_id' => (string) $classroomWithTeacher->id,
                    'teacher_id' => (string) $teacher->id, // Attempt to assign different teacher
                ],
                // 3. New classroom -> should assign teacher
                [
                    'schedule_date' => '2026-06-24',
                    'classroom_id' => 'Lớp Mới Tạo Kèm GV',
                    'teacher_id' => (string) $teacher->id,
                ],
            ]
        ];

        $response = $this->post(route('admin.class-schedules.store'), $payload);
        $response->assertRedirect();

        // Assert Classroom 1 now has the teacher and subject
        $classroomNoTeacher->refresh();
        $this->assertEquals($teacher->id, $classroomNoTeacher->teacher_id);
        $this->assertEquals('kr', $classroomNoTeacher->subject);

        // Assert Classroom 2 still has its original teacher
        $classroomWithTeacher->refresh();
        $this->assertEquals($existingTeacher->id, $classroomWithTeacher->teacher_id);

        // Assert New Classroom is created and has the teacher
        $newClassroom = Classroom::where('name', 'Lớp Mới Tạo Kèm GV')->first();
        $this->assertNotNull($newClassroom);
        $this->assertEquals($teacher->id, $newClassroom->teacher_id);
    }

    public function test_anyone_can_view_published_schedule_without_view_class_schedule_permission()
    {
        $role = \App\Models\Role::firstOrCreate([
            'name' => 'employee'
        ], [
            'display_name' => 'Employee',
            'guard_name' => 'web',
        ]);
        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);
        $this->actingAs($user);

        $publishedSchedule = ClassSchedule::create([
            'title' => 'Lịch Đã Công Bố',
            'is_published' => true,
        ]);

        $unpublishedSchedule = ClassSchedule::create([
            'title' => 'Lịch Chưa Công Bố',
            'is_published' => false,
        ]);

        // Assert user can access index and see only the published schedule
        $response = $this->get(route('admin.class-schedules.index'));
        $response->assertOk();
        $response->assertSee('Lịch Đã Công Bố');
        $response->assertDontSee('Lịch Chưa Công Bố');

        // Assert user can view details of published schedule
        $response = $this->get(route('admin.class-schedules.show', $publishedSchedule));
        $response->assertOk();

        // Assert user is forbidden from viewing detail of unpublished schedule
        $response = $this->get(route('admin.class-schedules.show', $unpublishedSchedule));
        $response->assertStatus(403);
    }

    public function test_publishing_schedule_sends_notification_to_everyone()
    {
        $role = \App\Models\Role::firstOrCreate([
            'name' => 'admin'
        ], [
            'display_name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create([
            'role_id' => $role->id,
        ]);
        $this->actingAs($admin);

        // 1. Create a draft schedule
        $schedule = ClassSchedule::create([
            'title' => 'Lịch Nháp',
            'is_published' => false,
        ]);

        // Assert no notification was sent
        $this->assertDatabaseMissing('news', [
            'recipient_type' => 'all',
        ]);

        // 2. Publish the schedule (via toggle-publish)
        $response = $this->patch(route('admin.class-schedules.toggle-publish', $schedule));
        $response->assertRedirect();

        // Assert notification was created
        $this->assertDatabaseHas('news', [
            'title' => 'Lịch khai giảng mới: Lịch Nháp',
            'recipient_type' => 'all',
            'recipient_ids' => null,
        ]);

        // Clear news table for the next assertion
        \App\Models\News::truncate();

        // 3. Update the schedule without changing is_published (remains true)
        $response = $this->put(route('admin.class-schedules.update', $schedule), [
            'title' => 'Lịch Nháp Đã Sửa',
            'is_published' => '1',
        ]);
        $response->assertRedirect();

        // Assert NO duplicate notification was created because is_published didn't change status
        $this->assertDatabaseMissing('news', [
            'recipient_type' => 'all',
        ]);

        // 4. Create a schedule directly as published
        $response = $this->post(route('admin.class-schedules.store'), [
            'title' => 'Lịch Mới Công Bố Trực Tiếp',
            'is_published' => '1',
        ]);
        $response->assertRedirect();

        // Assert notification was created
        $this->assertDatabaseHas('news', [
            'title' => 'Lịch khai giảng mới: Lịch Mới Công Bố Trực Tiếp',
            'recipient_type' => 'all',
            'recipient_ids' => null,
        ]);
    }
}

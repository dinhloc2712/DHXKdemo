<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ClassroomAttitudeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_can_update_student_learning_attitude()
    {
        // Create an admin role and user
        $role = Role::firstOrCreate([
            'name' => 'admin'
        ], [
            'display_name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create([
            'role_id' => $role->id,
        ]);
        $this->actingAs($admin);

        // Create a classroom and a student
        $classroom = Classroom::create([
            'code' => 'CLASS-01',
            'name' => 'Lớp Tiếng Hàn K1',
            'subject' => 'kr',
            'status' => 'active',
        ]);

        $student = StudentProfile::create([
            'full_name' => 'Nguyễn Văn A',
            'student_code' => 'SV001',
            'date_of_birth' => '2000-01-01',
            'student_phone' => '0987654321',
            'address' => 'Hà Nội',
        ]);

        // Attach student to classroom
        $classroom->students()->attach($student->id, [
            'enrolled_at' => '2026-06-18',
            'status' => 'active',
        ]);

        // Verify initial state
        $this->assertNull($classroom->students()->first()->pivot->attitude);

        // Send AJAX request to update attitude to 4 (Tốt)
        $response = $this->postJson(route('admin.classrooms.update-attitude', $classroom), [
            'student_id' => $student->id,
            'attitude' => 4,
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        // Assert pivot is updated in database
        $this->assertEquals(4, $classroom->students()->first()->pivot->attitude);

        // Test updating to null (Chưa đánh giá)
        $response = $this->postJson(route('admin.classrooms.update-attitude', $classroom), [
            'student_id' => $student->id,
            'attitude' => null,
        ]);

        $response->assertOk();
        $this->assertNull($classroom->students()->first()->pivot->attitude);

        // Test out of range value (should fail validation)
        $response = $this->postJson(route('admin.classrooms.update-attitude', $classroom), [
            'student_id' => $student->id,
            'attitude' => 6,
        ]);

        $response->assertStatus(422);
    }
}

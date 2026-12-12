<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_be_created_and_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('students.store'), [
            'name' => 'Aarav Shrestha',
            'email' => 'aarav@example.test',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2004-02-20',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['email' => 'aarav@example.test']);
        $this->actingAs($user)->get(route('students.index'))->assertOk()->assertSee('student-table-body');
        $this->actingAs($user)->getJson(route('students.data'))->assertOk()->assertJsonPath('students.0.email', 'aarav@example.test');
    }

    public function test_course_can_be_created_and_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Web Development',
            'description' => 'A practical web development course.',
            'duration' => 12,
            'fee' => 25000,
            'difficulty' => 'Beginner',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['name' => 'Web Development']);
        $this->actingAs($user)->get(route('courses.index'))->assertOk()->assertSee('Web Development');
    }
}

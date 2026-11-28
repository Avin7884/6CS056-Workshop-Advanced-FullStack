<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_be_created_and_displayed(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Aarav Shrestha',
            'email' => 'aarav@example.test',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2004-02-20',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['email' => 'aarav@example.test']);
        $this->get(route('students.index'))->assertOk()->assertSee('Aarav Shrestha');
    }

    public function test_course_can_be_created_and_displayed(): void
    {
        $response = $this->post(route('courses.store'), [
            'name' => 'Web Development',
            'description' => 'A practical web development course.',
            'duration' => 12,
            'fee' => 25000,
            'difficulty' => 'Beginner',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['name' => 'Web Development']);
        $this->get(route('courses.index'))->assertOk()->assertSee('Web Development');
    }
}

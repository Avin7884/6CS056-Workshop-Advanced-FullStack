<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiStudentCourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_creates_and_returns_json(): void
    {
        $response = $this->postJson('/api/students', [
            'name' => 'AAvin Maharjan',
            'email' => 'aavin.api@example.test',
            'phone' => '9851234567',
            'address' => 'Kirtipur, Nepal',
            'date_of_birth' => '2003-06-15',
        ]);

        $response->assertCreated()->assertJsonPath('data.name', 'AAvin Maharjan');
        $this->assertDatabaseHas('students', ['email' => 'aavin.api@example.test']);
    }

    public function test_course_api_returns_a_collection(): void
    {
        $this->getJson('/api/courses')->assertOk()->assertJsonStructure(['data']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_data_searches_and_paginates_on_the_server(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 12) as $number) {
            Student::create([
                'name' => "Student {$number}",
                'email' => "student{$number}@example.test",
                'phone' => "98000000{$number}",
                'address' => 'Kathmandu',
                'date_of_birth' => '2004-02-20',
            ]);
        }

        $this->actingAs($user)->getJson(route('students.data', ['page' => 1]))
            ->assertOk()->assertJsonCount(10, 'students')->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 2);

        $this->actingAs($user)->getJson(route('students.data', ['search' => 'Student 12', 'page' => 1]))
            ->assertOk()->assertJsonCount(1, 'students')->assertJsonPath('students.0.name', 'Student 12');
    }
}

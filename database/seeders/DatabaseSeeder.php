<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([AdminSeeder::class]);

        $testUser = User::updateOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        foreach ([
            ['name' => 'AAvin Maharjan', 'email' => 'aavin.maharjan@example.com', 'phone' => '9851234567', 'address' => 'Kirtipur, Nepal', 'date_of_birth' => '2003-06-15'],
            ['name' => 'Aarav Shrestha', 'email' => 'aarav.shrestha@example.com', 'phone' => '9841234567', 'address' => 'Lalitpur, Nepal', 'date_of_birth' => '2003-04-18'],
            ['name' => 'Saanvi Karki', 'email' => 'saanvi.karki@example.com', 'phone' => '9812345678', 'address' => 'Kathmandu, Nepal', 'date_of_birth' => '2004-09-02'],
            ['name' => 'Prabin Gurung', 'email' => 'prabin.gurung@example.com', 'phone' => '9860123456', 'address' => 'Pokhara, Nepal', 'date_of_birth' => '2002-12-11'],
            ['name' => 'Nisha Rai', 'email' => 'nisha.rai@example.com', 'phone' => '9801234567', 'address' => 'Dharan, Nepal', 'date_of_birth' => '2005-01-27'],
        ] as $student) {
            Student::updateOrCreate(['email' => $student['email']], $student);
        }

        foreach (range(1, 12) as $number) {
            Student::updateOrCreate(['email' => "demo{$number}@example.com"], [
                'name' => "Demo Student {$number}",
                'phone' => "981000{$number}",
                'address' => 'Kathmandu, Nepal',
                'date_of_birth' => '2003-01-01',
            ]);
        }

        foreach ([
            ['name' => 'Web Development Fundamentals', 'description' => 'Build responsive websites with HTML, CSS, and Laravel basics.', 'duration' => 12, 'fee' => 18000, 'difficulty' => 'Beginner'],
            ['name' => 'Laravel Application Development', 'description' => 'Create practical database-driven web applications with Laravel.', 'duration' => 10, 'fee' => 24000, 'difficulty' => 'Intermediate'],
            ['name' => 'Advanced PHP and APIs', 'description' => 'Design secure REST APIs and maintainable PHP application architecture.', 'duration' => 8, 'fee' => 28000, 'difficulty' => 'Advanced'],
        ] as $course) {
            $testUser->courses()->updateOrCreate(['name' => $course['name']], $course);
        }
    }
}

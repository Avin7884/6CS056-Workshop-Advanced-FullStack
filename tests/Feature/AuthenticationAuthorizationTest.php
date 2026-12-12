<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_the_default_role_and_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Aarav Shrestha',
            'email' => 'aarav@example.test',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('users', ['email' => 'aarav@example.test', 'role' => 'user']);
        $this->assertTrue(Hash::check('SecurePass123', User::firstOrFail()->password));
        $this->assertAuthenticated();
    }

    public function test_login_regenerates_the_session_and_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create(['password' => Hash::make('SecurePass123')]);

        $this->get(route('login'))->assertOk();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'SecurePass123',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('courses.index'))->assertOk();

        $this->followingRedirects()
            ->post(route('logout'))
            ->assertOk()
            ->assertSee('You have been logged out successfully.')
            ->assertSee('Register')
            ->assertSee('Login');
        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_guest_is_redirected_from_protected_courses_and_students(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_manage_only_their_courses_while_admin_can_manage_all_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData('Owner course'));

        $this->actingAs($otherUser)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($otherUser)->put(route('courses.update', $course), $this->courseData('Changed course'))->assertForbidden();
        $this->actingAs($otherUser)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
        $this->actingAs($admin)->put(route('courses.update', $course), $this->courseData('Admin changed course'))->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Admin changed course']);
    }

    public function test_course_creation_assigns_the_authenticated_user_as_owner(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), $this->courseData('Owned course'))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', ['name' => 'Owned course', 'user_id' => $user->id]);
    }

    public function test_course_search_is_scoped_for_users_and_global_for_admins(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner->courses()->create($this->courseData('Laravel for owners'));
        $other->courses()->create($this->courseData('Laravel for others'));

        $this->actingAs($owner)->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.name', 'Laravel for owners');

        $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()->assertJsonCount(2);
    }

    /**
     * @return array<string, int|string>
     */
    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'A practical course description.',
            'duration' => 12,
            'fee' => 25000,
            'difficulty' => 'Beginner',
        ];
    }
}

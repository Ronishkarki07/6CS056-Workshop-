<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_courses_and_students(): void
    {
        $this->get(route('courses.index'))
            ->assertRedirect(route('login'));

        $this->get(route('students.index'))
            ->assertRedirect(route('login'));
    }

    public function test_navigation_shows_links_for_the_current_authentication_state(): void
    {
        $this->get(route('login'))
            ->assertSee('Register')
            ->assertSee('Login')
            ->assertDontSee('Courses')
            ->assertDontSee('Students');

        $user = User::factory()->create(['name' => 'Test User']);

        $this->actingAs($user)
            ->get(route('courses.index'))
            ->assertSee('Courses')
            ->assertDontSee('Students')
            ->assertSee('Test User')
            ->assertSee('Log Out')
            ->assertSee('method="POST"', false)
            ->assertSee('action="'.route('logout').'"', false);
    }

    public function test_only_the_named_admin_can_access_students(): void
    {
        $user = User::factory()->create(['email' => 'ram@gmail.com']);

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertForbidden();

        $this->get(route('courses.index'))
            ->assertDontSee('Students');

        $admin = User::factory()->create([
            'email' => 'np02cs4a240026@bicnepal.edu.np',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Students')
            ->assertSee($admin->name);
    }

    public function test_ram_can_create_and_view_courses_but_cannot_edit_or_delete_them(): void
    {
        $ram = User::factory()->create([
            'email' => 'ram@gmail.com',
            'name' => 'Ram Karki',
        ]);

        $this->actingAs($ram)
            ->post(route('courses.store'), [
                'name' => 'Ram Course',
                'description' => 'Created by Ram',
                'duration' => 8,
                'fee' => '100.00',
                'difficulty' => 'Easy',
            ])
            ->assertRedirect(route('courses.index'));

        $course = Course::query()->where('name', 'Ram Course')->firstOrFail();

        $this->assertSame($ram->id, $course->user_id);

        $this->get(route('courses.index'))
            ->assertSee('Ram Course')
            ->assertDontSee('Edit')
            ->assertDontSee('Delete');

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Ram Course')
            ->assertDontSee('Edit');

        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), [
            'name' => 'Changed Course',
            'description' => 'Changed',
            'duration' => 8,
            'fee' => '100.00',
            'difficulty' => 'Easy',
        ])->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Ram Course',
        ]);
    }

    public function test_user_can_register_and_cannot_choose_an_admin_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'New User',
            'email' => 'new-user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $user = User::query()->where('email', 'new-user@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Invalid Email',
                'email' => 'not-an-email',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Duplicate User',
                'email' => 'existing@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'New User',
                'email' => 'new-user@example.com',
                'password' => 'password123',
                'password_confirmation' => 'different123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('password');
    }

    public function test_user_can_login_and_invalid_credentials_use_a_generic_error(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'missing@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_regenerates_the_session_id(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password123',
        ]);
        $session = $this->app['session']->driver();
        $session->start();
        $originalSessionId = $session->getId();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('courses.index'));

        $this->assertNotSame($originalSessionId, $session->getId());
    }

    public function test_logout_invalidates_authentication(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('courses.index'))
            ->assertRedirect(route('login'));
    }

    public function test_users_cannot_access_another_users_course(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create([
            'name' => 'Private Course',
            'description' => 'Owner only',
            'duration' => 8,
            'fee' => '100.00',
            'difficulty' => 'Easy',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('courses.index'))
            ->assertDontSee('Private Course');

        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), [
            'name' => 'Changed Course',
            'description' => 'Changed',
            'duration' => 8,
            'fee' => '100.00',
            'difficulty' => 'Easy',
        ])->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();
    }

    public function test_admin_can_manage_another_users_course(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create([
            'name' => 'Shared Course',
            'description' => 'Admin managed',
            'duration' => 8,
            'fee' => '100.00',
            'difficulty' => 'Easy',
        ]);
        $admin = User::factory()->create()->forceFill(['role' => 'admin']);
        $admin->save();

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertSee('Shared Course');

        $this->get(route('courses.show', $course))->assertOk();
        $this->put(route('courses.update', $course), [
            'name' => 'Admin Updated Course',
            'description' => 'Admin managed',
            'duration' => 8,
            'fee' => '100.00',
            'difficulty' => 'Easy',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Admin Updated Course',
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));
    }
}

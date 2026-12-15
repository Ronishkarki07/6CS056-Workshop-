<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_courses_index_displays_saved_courses(): void
    {
        $course = Course::factory()->for($this->user)->create([
            'name' => 'Web Development',
            'difficulty' => 'Medium',
        ]);

        $this->get(route('courses.index'))
            ->assertSee('Web Development')
            ->assertSee('Medium')
            ->assertSee(route('courses.show', $course));
    }

    public function test_course_forms_render_for_create_and_edit(): void
    {
        $course = Course::factory()->for($this->user)->create();

        $this->get(route('courses.create'))
            ->assertSee('Create Course');

        $this->get(route('courses.edit', $course))
            ->assertSee('Edit Course')
            ->assertSee('name="is_active"', false);
    }

    public function test_course_details_are_displayed(): void
    {
        $course = Course::factory()->for($this->user)->create([
            'name' => 'Database Design',
            'duration' => 12,
            'fee' => '1500.00',
        ]);

        $this->get(route('courses.show', $course))
            ->assertSee('Database Design')
            ->assertSee('12 weeks')
            ->assertSee('1,500.00');
    }

    public function test_valid_course_details_are_saved(): void
    {
        $response = $this->post(route('courses.store'), [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 8,
            'fee' => '1250.50',
            'difficulty' => 'Easy',
            'is_active' => '1',
            'user_id' => User::factory()->create()->id,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 8,
            'fee' => '1250.50',
            'difficulty' => 'Easy',
            'is_active' => true,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_course_creation_rejects_invalid_values(): void
    {
        $this->from(route('courses.create'))
            ->followingRedirects()
            ->post(route('courses.store'), [
                'name' => 'Invalid Course',
                'duration' => 0,
                'fee' => '-1.00',
                'difficulty' => 'Expert',
            ])
            ->assertOk()
            ->assertSee('Create Course')
            ->assertSee('The selected difficulty is invalid.');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_update_saves_changes_and_unchecks_active(): void
    {
        $course = Course::factory()->for($this->user)->create([
            'name' => 'Old Course Name',
            'is_active' => true,
        ]);

        $this->put(route('courses.update', $course), [
            'name' => 'Updated Course Name',
            'description' => 'Updated description.',
            'duration' => 16,
            'fee' => '2000.00',
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course Name',
            'duration' => 16,
            'fee' => '2000.00',
            'difficulty' => 'Hard',
            'is_active' => false,
        ]);
    }

    public function test_course_can_be_deleted(): void
    {
        $course = Course::factory()->for($this->user)->create();

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $this->get('/courses/9999')->assertNotFound();
    }

    public function test_course_search_returns_matching_courses_empty_results_and_all_when_cleared(): void
    {
        $laravel = Course::factory()->for($this->user)->create([
            'name' => 'Laravel Basics',
            'fee' => '1500.00',
        ]);
        $react = Course::factory()->for($this->user)->create([
            'name' => 'React Fundamentals',
            'fee' => '1200.00',
        ]);

        $this->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.id', $laravel->id)
            ->assertJsonPath('courses.0.fee', '1,500.00');

        $this->getJson(route('courses.search', ['search' => 'NonExistentCourse']))
            ->assertOk()
            ->assertJsonCount(0, 'courses');

        $this->getJson(route('courses.search', ['search' => '']))
            ->assertOk()
            ->assertJsonCount(2, 'courses')
            ->assertJsonFragment(['id' => $laravel->id])
            ->assertJsonFragment(['id' => $react->id]);
    }

    public function test_normal_users_cannot_search_another_users_courses_and_admin_can_search_all(): void
    {
        $otherUser = User::factory()->create();
        $myCourse = Course::factory()->for($this->user)->create(['name' => 'My Course']);
        $otherCourse = Course::factory()->for($otherUser)->create(['name' => 'Private Other Course']);

        $this->getJson(route('courses.search', ['search' => 'Course']))
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.id', $myCourse->id);

        $this->getJson(route('courses.search', ['search' => 'Private Other']))
            ->assertOk()
            ->assertJsonCount(0, 'courses');

        $admin = User::factory()->create(['email' => 'admin-search@example.com']);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Course']))
            ->assertOk()
            ->assertJsonCount(2, 'courses')
            ->assertJsonFragment(['id' => $myCourse->id, 'edit_url' => route('courses.edit', $myCourse)])
            ->assertJsonFragment(['id' => $otherCourse->id, 'edit_url' => route('courses.edit', $otherCourse)]);
    }

    public function test_ram_cannot_search_other_users_courses_or_manage_searched_courses_and_guest_is_redirected(): void
    {
        $otherUser = User::factory()->create();
        Course::factory()->for($otherUser)->create(['name' => 'Other User Course']);

        $ram = User::factory()->create(['email' => 'ram@gmail.com']);
        $ramCourse = Course::factory()->for($ram)->create(['name' => 'Ram Search Course']);

        $this->actingAs($ram)
            ->getJson(route('courses.search', ['search' => 'Course']))
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.id', $ramCourse->id)
            ->assertJsonPath('courses.0.edit_url', null)
            ->assertJsonPath('courses.0.delete_url', null);

        $this->app['auth']->forgetGuards();

        $this->get(route('courses.search', ['search' => 'Course']))
            ->assertRedirect(route('login'));
    }
}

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
}

<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_index_displays_saved_courses(): void
    {
        $course = Course::factory()->create([
            'name' => 'Web Development',
            'difficulty' => 'Medium',
        ]);

        $this->get(route('courses.index'))
            ->assertSee('Web Development')
            ->assertSee('Medium')
            ->assertSee(route('courses.show', $course));
    }

    public function test_course_details_are_displayed(): void
    {
        $course = Course::factory()->create([
            'name' => 'Database Design',
            'duration' => 12,
            'fee' => '1500.00',
        ]);

        $this->get(route('courses.show', $course))
            ->assertSee('Database Design')
            ->assertSee('12 weeks')
            ->assertSee('1500.00');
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
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 8,
            'fee' => '1250.50',
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    public function test_course_creation_rejects_invalid_values(): void
    {
        $this->from(route('courses.create'))
            ->post(route('courses.store'), [
                'name' => 'Invalid Course',
                'duration' => 0,
                'fee' => '-1.00',
                'difficulty' => 'Expert',
            ])
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['duration', 'fee', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_update_saves_changes_and_unchecks_active(): void
    {
        $course = Course::factory()->create([
            'name' => 'Old Course Name',
            'is_active' => true,
        ]);

        $this->put(route('courses.update', $course), [
            'name' => 'Updated Course Name',
            'description' => 'Updated description.',
            'duration' => 16,
            'fee' => '2000.00',
            'difficulty' => 'Hard',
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
        $course = Course::factory()->create();

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}

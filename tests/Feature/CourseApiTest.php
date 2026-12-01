<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_course_resources(): void
    {
        $course = Course::factory()->create([
            'name' => 'Web Development',
            'difficulty' => 'Medium',
            'fee' => '1500.00',
        ]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'description',
                    'duration',
                    'fee',
                    'difficulty',
                    'is_active',
                ]],
            ])
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.name', 'Web Development')
            ->assertJsonPath('data.0.fee', '1500.00')
            ->assertJsonPath('data.0.is_active', true);
    }

    public function test_store_creates_a_course_and_returns_created(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 8,
            'fee' => '1250.50',
            'difficulty' => 'Easy',
            'is_active' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Laravel Basics')
            ->assertJsonPath('data.fee', '1250.50');

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 8,
            'fee' => '1250.50',
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    public function test_show_returns_the_requested_course_resource(): void
    {
        $course = Course::factory()->create([
            'name' => 'Database Design',
        ]);

        $this->getJson("/api/courses/{$course->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Database Design');
    }

    public function test_update_changes_a_course_and_returns_the_resource(): void
    {
        $course = Course::factory()->create([
            'name' => 'Old Course',
        ]);

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Updated Course',
            'description' => 'Updated description.',
            'duration' => 16,
            'fee' => '2000.00',
            'difficulty' => 'Hard',
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Course')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'duration' => 16,
            'fee' => '2000.00',
            'difficulty' => 'Hard',
            'is_active' => false,
        ]);
    }

    public function test_destroy_deletes_a_course_and_returns_no_content(): void
    {
        $course = Course::factory()->create();

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_store_returns_json_validation_errors_for_invalid_data(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Invalid Course',
            'duration' => 0,
            'fee' => '-1.00',
            'difficulty' => 'Expert',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['duration', 'fee', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_show_returns_not_found_for_a_missing_course(): void
    {
        $this->getJson('/api/courses/9999')->assertNotFound();
    }
}

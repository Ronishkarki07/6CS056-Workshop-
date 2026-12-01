<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_student_resources(): void
    {
        $student = Student::factory()->create([
            'name' => 'Asha Sharma',
            'email' => 'asha@example.com',
            'date_of_birth' => '2000-01-15',
        ]);

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'date_of_birth',
                    'age',
                ]],
            ])
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.name', 'Asha Sharma')
            ->assertJsonPath('data.0.date_of_birth', '2000-01-15');
    }

    public function test_store_creates_a_student_and_returns_created(): void
    {
        $this->postJson('/api/students', [
            'name' => 'Hari Thapa',
            'email' => 'hari@example.com',
            'phone' => '9812345678',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Hari Thapa')
            ->assertJsonPath('data.date_of_birth', '2000-01-15');

        $this->assertDatabaseHas('students', [
            'name' => 'Hari Thapa',
            'email' => 'hari@example.com',
            'phone' => '9812345678',
            'address' => 'Kathmandu',
        ]);
    }

    public function test_show_returns_the_requested_student_resource(): void
    {
        $student = Student::factory()->create([
            'name' => 'Bikash Rai',
        ]);

        $this->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.name', 'Bikash Rai');
    }

    public function test_update_changes_a_student_and_returns_the_resource(): void
    {
        $student = Student::factory()->create([
            'email' => 'same@example.com',
        ]);

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Updated Student',
            'email' => 'same@example.com',
            'phone' => '9800000000',
            'address' => 'Pokhara',
            'date_of_birth' => '2001-02-03',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Student')
            ->assertJsonPath('data.date_of_birth', '2001-02-03');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Student',
            'email' => 'same@example.com',
            'address' => 'Pokhara',
        ]);
    }

    public function test_destroy_deletes_a_student_and_returns_no_content(): void
    {
        $student = Student::factory()->create();

        $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_store_returns_json_validation_errors_for_invalid_data(): void
    {
        $this->postJson('/api/students', [
            'name' => 'Invalid Student',
            'email' => 'not-an-email',
            'phone' => '9800000000',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_show_returns_not_found_for_a_missing_student(): void
    {
        $this->getJson('/api/students/9999')->assertNotFound();
    }
}

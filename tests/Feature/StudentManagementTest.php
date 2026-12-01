<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_index_displays_saved_students(): void
    {
        $student = Student::factory()->create([
            'name' => 'Asha Sharma',
            'email' => 'asha@example.com',
        ]);

        $this->get(route('students.index'))
            ->assertSee('Asha Sharma')
            ->assertSee('asha@example.com')
            ->assertSee(route('students.show', $student));
    }

    public function test_student_details_are_displayed(): void
    {
        $student = Student::factory()->create([
            'name' => 'Bikash Rai',
            'phone' => '9800000000',
        ]);

        $this->get(route('students.show', $student))
            ->assertSee('Bikash Rai')
            ->assertSee('9800000000');
    }

    public function test_valid_student_details_are_saved(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Hari Thapa',
            'email' => 'hari@example.com',
            'phone' => '9812345678',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', [
            'name' => 'Hari Thapa',
            'email' => 'hari@example.com',
            'phone' => '9812345678',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ]);
    }

    public function test_student_creation_rejects_missing_required_fields(): void
    {
        $this->from(route('students.create'))
            ->post(route('students.store'))
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_student_creation_rejects_an_existing_email(): void
    {
        Student::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Another Student',
                'email' => 'existing@example.com',
                'phone' => '9800000000',
            ])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors([
                'email' => 'The email has already been taken.',
            ]);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_email_can_remain_unchanged_during_update(): void
    {
        $student = Student::factory()->create([
            'email' => 'same@example.com',
        ]);

        $this->put(route('students.update', $student), [
            'name' => 'Updated Name',
            'email' => 'same@example.com',
            'phone' => $student->phone,
            'address' => $student->address,
            'date_of_birth' => $student->date_of_birth,
        ])->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Name',
            'email' => 'same@example.com',
        ]);
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::factory()->create();

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}

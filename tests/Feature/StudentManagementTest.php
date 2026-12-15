<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create([
            'email' => 'np02cs4a240026@bicnepal.edu.np',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin);
    }

    public function test_students_index_loads_without_retrieving_students_and_uses_fetch_endpoint(): void
    {
        $student = Student::factory()->create([
            'name' => 'Asha Sharma',
            'email' => 'asha@example.com',
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->get(route('students.index'));

        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        $response->assertOk()
            ->assertDontSee('Asha Sharma')
            ->assertDontSee('asha@example.com')
            ->assertSee(json_encode(route('students.data', [], false)), false)
            ->assertSee('Previous')
            ->assertSee('Next')
            ->assertSee('Page 1')
            ->assertSee('No students found.');

        $this->assertFalse(
            $queries->contains(fn (string $sql): bool => str_contains(strtolower($sql), 'from "students"') || str_contains(strtolower($sql), 'from `students`')),
            'StudentController::index() should not query the students table.'
        );
    }

    public function test_students_data_returns_paginated_students(): void
    {
        Student::factory()->count(12)->create();

        $this->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['page' => 99]))
            ->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);
    }

    public function test_students_data_searches_by_name_email_or_phone_and_handles_empty_results(): void
    {
        $zara = Student::factory()->create([
            'name' => 'Zara Khan',
            'email' => 'zara@example.com',
            'phone' => '9841000001',
        ]);
        $bikash = Student::factory()->create([
            'name' => 'Bikash Rai',
            'email' => 'bikash@example.com',
            'phone' => '9841000002',
        ]);

        $this->getJson(route('students.data', ['search' => 'Zara', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $zara->id)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);

        $this->getJson(route('students.data', ['search' => 'bikash@example.com', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $bikash->id);

        $this->getJson(route('students.data', ['search' => '9841000001', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $zara->id);

        $this->getJson(route('students.data', ['search' => 'Missing Student', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    public function test_unauthorized_users_cannot_fetch_student_data(): void
    {
        $regularUser = User::factory()->create(['email' => 'user@example.com']);

        $this->actingAs($regularUser)
            ->getJson(route('students.data'))
            ->assertForbidden();

        $this->app['auth']->forgetGuards();

        $this->get(route('students.data'))
            ->assertRedirect(route('login'));
    }

    public function test_student_forms_render_for_create_and_edit(): void
    {
        $student = Student::factory()->create();

        $this->get(route('students.create'))
            ->assertSee('Create Student');

        $this->get(route('students.edit', $student))
            ->assertSee('Edit Student');
    }

    public function test_student_details_are_displayed(): void
    {
        $dateOfBirth = today()->subYears(20);
        $student = Student::factory()->create([
            'name' => 'Bikash Rai',
            'phone' => '9800000000',
            'date_of_birth' => $dateOfBirth->toDateString(),
        ]);

        $this->get(route('students.show', $student))
            ->assertSee('Bikash Rai')
            ->assertSee('9800000000')
            ->assertSee($dateOfBirth->format('d M Y'))
            ->assertSee('Age:')
            ->assertSee('20');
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

        $student = Student::query()->where('email', 'hari@example.com')->firstOrFail();

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', [
            'name' => 'Hari Thapa',
            'email' => 'hari@example.com',
            'phone' => '9812345678',
            'address' => 'Kathmandu',
        ]);
        $this->assertSame('2000-01-15', $student->date_of_birth->toDateString());
    }

    public function test_student_creation_rejects_missing_required_fields(): void
    {
        $this->from(route('students.create'))
            ->followingRedirects()
            ->post(route('students.store'))
            ->assertOk()
            ->assertSee('Create Student')
            ->assertSee('The name field is required.');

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
            'date_of_birth' => $student->date_of_birth?->format('Y-m-d'),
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

    public function test_missing_student_returns_not_found(): void
    {
        $this->get('/students/9999')->assertNotFound();
    }
}

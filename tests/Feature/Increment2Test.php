<?php

namespace Tests\Feature;

use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Increment2Test extends TestCase
{
    use RefreshDatabase;

        // Cipta akaun ujian sendiri supaya tidak bergantung pada DatabaseSeeder
    protected function setUp(): void
    {
        parent::setUp();

        User::updateOrCreate(['username' => 'student1'], [
            'name' => 'Demo Student One',
            'email' => 'student1@example.com',
            'password' => Hash::make('Student@123'),
            'role' => 'student',
        ]);

        User::updateOrCreate(['username' => 'admin1'], [
            'name' => 'Event Administrator',
            'email' => 'admin1@example.com',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
        ]);
    }

    private function student(): User
    {
        return User::where('username', 'student1')->first();
    }

    private function otherStudent(): User
    {
        return User::create([
            'name' => 'Other Student', 'username' => 'test_other_student',
            'email' => 'test_other_student@example.com', 'password' => Hash::make('Student@123'),
            'role' => 'student',
        ]);
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'event_name'        => 'Drama Competition',
            'registration_date' => '2026-12-20',
            'student_id'        => 'D20231106437',
            'participant_info'  => 'Vegetarian meal please.',
        ], $overrides);
    }

    private function makeRegistration(User $user, array $overrides = []): EventRegistration
    {
        return EventRegistration::create(array_merge($this->validData(), [
            'user_id' => $user->id,
            'participant_name' => $user->name,
            'participant_email' => $user->email,
            'status' => 'Pending',
        ], $overrides));
    }

    // ---------- FR2: Add registration ----------

    public function test_TC_I2_01_guest_cannot_open_registration_pages(): void
    {
        $this->get('/student/registrations')->assertRedirect('/login');
        $this->get('/student/registrations/create')->assertRedirect('/login');
    }

    public function test_TC_I2_02_student_sees_registration_form(): void
    {
        $this->actingAs($this->student())
            ->get('/student/registrations/create')
            ->assertOk()
            ->assertSee('name="event_name"', false)
            ->assertSee('name="registration_date"', false)
            ->assertSee('name="student_id"', false)
            ->assertSee('name="participant_info"', false);
    }

    public function test_TC_I2_03_student_adds_registration_with_pending_status(): void
    {
        $student = $this->student();

        $this->actingAs($student)
            ->post('/student/registrations', $this->validData())
            ->assertRedirect('/student/registrations')
            ->assertSessionHas('status', 'Registration submitted successfully.');

        $this->assertDatabaseHas('event_registrations', [
            'user_id' => $student->id,
            'event_name' => 'Drama Competition',
            'student_id' => 'D20231106437',
            'participant_name' => $student->name,
            'participant_email' => $student->email,
            'status' => 'Pending',
        ]);
    }

    public function test_TC_I2_04_empty_form_is_rejected(): void
    {
        $this->actingAs($this->student())
            ->post('/student/registrations', [])
            ->assertSessionHasErrors(['event_name', 'registration_date', 'student_id', 'participant_info']);

        $this->assertDatabaseCount('event_registrations', 0);
    }

    public function test_TC_I2_05_invalid_date_is_rejected(): void
    {
        $this->actingAs($this->student())
            ->post('/student/registrations', $this->validData(['registration_date' => 'not-a-date']))
            ->assertSessionHasErrors('registration_date');

        $this->assertDatabaseCount('event_registrations', 0);
    }

    public function test_TC_I2_06_duplicate_event_is_rejected(): void
    {
        $student = $this->student();
        $this->makeRegistration($student);

        $this->actingAs($student)
            ->post('/student/registrations', $this->validData())
            ->assertSessionHasErrors(['event_name' => 'You have already registered for this event.']);

        $this->assertDatabaseCount('event_registrations', 1);
    }

    public function test_TC_I2_07_user_id_cannot_be_forged_from_form(): void
    {
        $student = $this->student();
        $other = $this->otherStudent();

        $this->actingAs($student)
            ->post('/student/registrations', $this->validData(['user_id' => $other->id]));

        $this->assertDatabaseHas('event_registrations', ['user_id' => $student->id]);
        $this->assertDatabaseMissing('event_registrations', ['user_id' => $other->id]);
    }

    // ---------- Listing & dashboard ----------

    public function test_TC_I2_08_student_sees_only_own_registrations(): void
    {
        $student = $this->student();
        $this->makeRegistration($student, ['event_name' => 'My Event']);
        $this->makeRegistration($this->otherStudent(), ['event_name' => 'Someone Else Event']);

        $this->actingAs($student)
            ->get('/student/registrations')
            ->assertOk()
            ->assertSee('My Event')
            ->assertDontSee('Someone Else Event');
    }

    public function test_TC_I2_16_dashboard_shows_registration_summary(): void
    {
        $student = $this->student();
        $this->makeRegistration($student, ['event_name' => 'Event A']);
        $this->makeRegistration($student, ['event_name' => 'Event B', 'status' => 'Approved']);

        $this->actingAs($student)
            ->get('/student/dashboard')
            ->assertOk()
            ->assertViewHas('stats', fn ($stats) => $stats['total'] === 2
                && $stats['pending'] === 1
                && $stats['approved'] === 1
                && $stats['rejected'] === 0)
            ->assertSee('Event A');
    }

    // ---------- FR4: Update Pending ----------

    public function test_TC_I2_09_student_updates_pending_registration(): void
    {
        $student = $this->student();
        $registration = $this->makeRegistration($student);

        $this->actingAs($student)
            ->put("/student/registrations/{$registration->id}", $this->validData(['participant_info' => 'Updated info']))
            ->assertRedirect('/student/registrations');

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'participant_info' => 'Updated info',
        ]);
    }

    public function test_TC_I2_10_approved_registration_cannot_be_updated(): void
    {
        $student = $this->student();
        $registration = $this->makeRegistration($student, ['status' => 'Approved']);

        $this->actingAs($student)
            ->put("/student/registrations/{$registration->id}", $this->validData(['participant_info' => 'Hacked']))
            ->assertRedirect('/student/registrations')
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'participant_info' => 'Vegetarian meal please.',
        ]);
    }

    public function test_TC_I2_11_student_cannot_edit_another_students_registration(): void
    {
        $registration = $this->makeRegistration($this->otherStudent());

        $this->actingAs($this->student())
            ->get("/student/registrations/{$registration->id}/edit")
            ->assertForbidden();
    }

    // ---------- FR3: Delete Pending ----------

    public function test_TC_I2_12_student_deletes_pending_registration(): void
    {
        $student = $this->student();
        $registration = $this->makeRegistration($student);

        $this->actingAs($student)
            ->delete("/student/registrations/{$registration->id}")
            ->assertRedirect('/student/registrations')
            ->assertSessionHas('status', 'Registration deleted successfully.');

        $this->assertDatabaseMissing('event_registrations', ['id' => $registration->id]);
    }

    public function test_TC_I2_13_rejected_registration_cannot_be_deleted(): void
    {
        $student = $this->student();
        $registration = $this->makeRegistration($student, ['status' => 'Rejected']);

        $this->actingAs($student)
            ->delete("/student/registrations/{$registration->id}")
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id]);
    }

    public function test_TC_I2_14_student_cannot_delete_another_students_registration(): void
    {
        $registration = $this->makeRegistration($this->otherStudent());

        $this->actingAs($this->student())
            ->delete("/student/registrations/{$registration->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id]);
    }

    // ---------- Akses peranan ----------

    public function test_TC_I2_15_admin_cannot_open_student_registration_pages(): void
    {
        $admin = User::where('username', 'admin1')->first();

        $this->actingAs($admin)
            ->get('/student/registrations/create')
            ->assertForbidden();
    }
}

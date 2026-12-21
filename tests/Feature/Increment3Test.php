<?php

namespace Tests\Feature;

use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Increment3Test extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'username' => 'admin_test_i3',
            'role' => 'admin',
        ]);
    }

    private function createStudent(string $username = 'student_test_i3'): User
    {
        return User::factory()->create([
            'username' => $username,
            'role' => 'student',
        ]);
    }

    private function pendingRegistration(): EventRegistration
    {
        $student = $this->createStudent();

        return EventRegistration::create([
            'user_id' => $student->id,
            'student_id' => $student->username,
            'participant_name' => $student->name,
            'participant_email' => $student->email,
            'event_name' => 'Campus Run',
            'registration_date' => today(),
            'status' => 'Pending',
        ]);
    }

    public function test_tc_i3_01_guest_cannot_access_admin_registration_pages(): void
    {
        $this->get('/admin/registrations')->assertRedirect('/login');
        $this->get('/admin/history')->assertRedirect('/login');
    }

    public function test_tc_i3_02_student_cannot_access_admin_registration_pages(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)->get('/admin/registrations')->assertForbidden();
        $this->actingAs($student)->get('/admin/history')->assertForbidden();
    }

    public function test_tc_i3_03_admin_can_view_registrations_list(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/registrations');
        $response->assertStatus(200);
    }

    public function test_tc_i3_04_admin_can_view_registration_details(): void
    {
        $registration = $this->pendingRegistration();

        $this->actingAs($this->createAdmin())
            ->get("/admin/registrations/{$registration->id}")
            ->assertOk()
            ->assertSee($registration->event_name);
    }

    public function test_tc_i3_05_admin_can_approve_registration(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->pendingRegistration();

        $this->actingAs($admin)
            ->patch("/admin/registrations/{$registration->id}/approve")
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/registrations');

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Approved',
            'processed_by' => $admin->id,
        ]);
    }

    public function test_tc_i3_06_admin_can_reject_registration(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->pendingRegistration();
        $reason = 'Event is full.';

        $this->actingAs($admin)
            ->patch("/admin/registrations/{$registration->id}/reject", [
                'admin_remarks' => $reason,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/registrations');

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Rejected',
            'processed_by' => $admin->id,
            'admin_remarks' => $reason,
        ]);
    }

    public function test_tc_i3_07_admin_can_view_registration_history(): void
    {
        
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/history');
        $response->assertStatus(200);
    }
}

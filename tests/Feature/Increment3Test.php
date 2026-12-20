<?php

namespace Tests\Feature;

use App\Models\Registration;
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
        $admin = $this->createAdmin();
        $student = $this->createStudent();
        $registration = Registration::factory()->create([
            'user_id' => $student->id,
        ]);

        $response = $this->actingAs($admin)->get("/admin/registrations/{$registration->id}");
        $response->assertStatus(200);
    }

    public function test_tc_i3_05_admin_can_approve_registration(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();
        $registration = Registration::factory()->create([
            'user_id' => $student->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch("/admin/registrations/{$registration->id}/approve");
        $response->assertRedirect();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'approved',
        ]);
    }

    public function test_tc_i3_06_admin_can_reject_registration(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();
        $registration = Registration::factory()->create([
            'user_id' => $student->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch("/admin/registrations/{$registration->id}/reject");
        $response->assertRedirect();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'rejected',
        ]);
    }

    public function test_tc_i3_07_admin_can_view_registration_history(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/history');
        $response->assertStatus(200);
    }
}

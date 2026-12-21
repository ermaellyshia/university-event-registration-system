<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Cr03MonthlyReportTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'username' => 'admin_cr03',
            'role' => 'admin',
        ]);
    }

    private function createStudent(): User
    {
        return User::factory()->create([
            'username' => 'student_cr03',
            'role' => 'student',
        ]);
    }

    public function test_cr03_01_guest_cannot_access_monthly_report(): void
    {
        $this->get('/admin/reports/monthly')
            ->assertRedirect('/login');
    }

    public function test_cr03_02_student_cannot_access_monthly_report(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)
            ->get('/admin/reports/monthly')
            ->assertForbidden();
    }

    public function test_cr03_03_admin_can_view_monthly_report(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get('/admin/reports/monthly');

        $response->assertStatus(200);
    }
}

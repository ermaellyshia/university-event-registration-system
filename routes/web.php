<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class Increment2Test extends TestCase
{
    use RefreshDatabase;

    public function test_tc_i2_01_guest_cannot_access_student_dashboard(): void
    {
        $response = $this->get('/student/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_tc_i2_02_student_can_view_student_dashboard(): void
    {
        $student = User::factory()->create([
            'username' => 'student_test1',
            'role' => 'student',
        ]);

        $response = $this->actingAs($student)->get('/student/dashboard');
        $response->assertStatus(200);
    }
}

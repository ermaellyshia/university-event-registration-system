<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class Increment2Test extends TestCase
{
    use RefreshDatabase;

    public function test_tc_i2_01_guest_cannot_access_events_page(): void
    {
        $response = $this->get('/events');
        $response->assertRedirect('/login');
    }

    public function test_tc_i2_02_student_can_view_events_list(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $response = $this->actingAs($student)->get('/events');
        $response->assertStatus(200);
    }

    public function test_tc_i2_03_student_can_register_for_an_event(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $response = $this->actingAs($student)->post('/events/1/register');
        $response->assertStatus(302);
    }
}

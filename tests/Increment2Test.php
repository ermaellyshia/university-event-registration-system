<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
// Jika nama model event lain, tukar baris di bawah
use App\Models\Event;

class Increment2Test extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function tc_i2_01_guest_cannot_access_events_page()
    {
        $response = $this->get('/events');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function tc_i2_02_student_can_view_events_list()
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $response = $this->actingAs($student)->get('/events');
        $response->assertStatus(200);
    }

    /** @test */
    public function tc_i2_03_student_can_register_for_an_event()
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        // Contoh URL pendaftaran — tukar ikut routes/web.php projek anda
        $response = $this->actingAs($student)->post('/events/1/register');

        $response->assertStatus(302);
    }
}

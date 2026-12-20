<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'event_name'  => 'UPSI Career Fair 2027',
                'description' => 'Meet employers and explore internship opportunities.',
                'event_date'  => '2027-01-15 09:00:00',
            ],
            [
                'event_name'  => 'FSKIK Hackathon 2027',
                'description' => '24-hour coding competition for computing students.',
                'event_date'  => '2027-02-06 08:00:00',
            ],
            [
                'event_name'  => 'Charity Run UPSI',
                'description' => '5 km fun run to raise funds for student welfare.',
                'event_date'  => '2027-03-13 07:00:00',
            ],
        ];

        foreach ($events as $event) {
            // updateOrCreate: kalau dijalankan dua kali, acara tak bertindih
            Event::updateOrCreate(
                ['event_name' => $event['event_name']],
                $event
            );
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Database\Seeder;

class AttendeeSeeder extends Seeder
{
    // Run the database seeds
    public function run(): void
    {
        // Get all events
        $events = Event::all();

        foreach ($events as $event) {
            // Create a random number of attendees for each event
            $maxAttendees = min(
                rand(10, (int)($event->max_capacity * 0.8)),
                $event->max_capacity
            );

            for ($i = 0; $i < $maxAttendees; $i++) {
                Attendee::factory()->create([
                    'event_id' => $event->id,
                ]);
            }

            // Update the event's current registration count
            $event->update([
                'current_registrations' => $maxAttendees
            ]);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Carbon\Carbon;

class AttendeeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_register_attendee_for_event()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1),
            'max_capacity' => 100
        ]);

        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'notes' => 'Looking forward to the event'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'data' => [
                        'id',
                        'event_id',
                        'name',
                        'email',
                        'phone',
                        'notes',
                        'is_confirmed',
                        'registered_at'
                    ]
                ]);

        $this->assertDatabaseHas('attendees', [
            'event_id' => $event->id,
            'email' => 'john@example.com'
        ]);

        // Check that event registration count was updated
        $event->refresh();
        $this->assertEquals(1, $event->current_registrations);
    }

    public function test_can_get_event_attendees()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        // Create some attendees
        Attendee::factory()->count(3)->create([
            'event_id' => $event->id
        ]);

        $response = $this->getJson("/api/events/{$event->id}/attendees");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'data' => [
                        'data' => [
                            '*' => [
                                'id',
                                'event_id',
                                'name',
                                'email',
                                'phone',
                                'notes',
                                'is_confirmed',
                                'registered_at'
                            ]
                        ],
                        'pagination'
                    ],
                    'meta' => [
                        'event_id',
                        'event_name',
                        'statistics'
                    ]
                ]);

        $responseData = $response->json('data.data');
        $this->assertCount(3, $responseData);
    }

    public function test_can_get_specific_attendee()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $attendee = Attendee::factory()->create([
            'event_id' => $event->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com'
        ]);

        $response = $this->getJson("/api/events/{$event->id}/attendees/{$attendee->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Attendee retrieved successfully.',
                    'data' => [
                        'id' => $attendee->id,
                        'event_id' => $event->id,
                        'name' => 'Jane Doe',
                        'email' => 'jane@example.com'
                    ]
                ]);
    }

    public function test_can_update_attendee()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $attendee = Attendee::factory()->create([
            'event_id' => $event->id,
            'name' => 'Original Name',
            'email' => 'original@example.com'
        ]);

        $updateData = [
            'name' => 'Updated Name',
            'phone' => '+9876543210'
        ];

        $response = $this->putJson("/api/events/{$event->id}/attendees/{$attendee->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Attendee updated successfully.',
                    'data' => [
                        'id' => $attendee->id,
                        'name' => 'Updated Name',
                        'phone' => '+9876543210'
                    ]
                ]);

        $this->assertDatabaseHas('attendees', [
            'id' => $attendee->id,
            'name' => 'Updated Name',
            'phone' => '+9876543210'
        ]);
    }

    public function test_can_cancel_attendee_registration()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1),
            'max_capacity' => 100,
            'current_registrations' => 1
        ]);

        $attendee = Attendee::factory()->create([
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);

        $response = $this->deleteJson("/api/events/{$event->id}/attendees/{$attendee->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Registration cancelled successfully.'
                ]);

        $this->assertDatabaseMissing('attendees', [
            'id' => $attendee->id
        ]);

        // Check that event registration count was updated
        $event->refresh();
        $this->assertEquals(0, $event->current_registrations);
    }

    public function test_can_confirm_attendee()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $attendee = Attendee::factory()->create([
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'is_confirmed' => false
        ]);

        $response = $this->postJson("/api/events/{$event->id}/attendees/{$attendee->id}/confirm");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Attendee confirmed successfully.',
                    'data' => [
                        'id' => $attendee->id,
                        'is_confirmed' => true
                    ]
                ]);

        $this->assertDatabaseHas('attendees', [
            'id' => $attendee->id,
            'is_confirmed' => true
        ]);
    }

    public function test_cannot_register_duplicate_email_for_same_event()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        // Create first attendee
        Attendee::factory()->create([
            'event_id' => $event->id,
            'email' => 'john@example.com'
        ]);

        // Try to register same email again
        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(422)
                ->assertJson([
                    'message' => 'Validation failed.',
                    'errors' => [
                        'email' => ['This email is already registered for this event.']
                    ]
                ]);
    }

    public function test_cannot_register_when_event_is_full()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1),
            'max_capacity' => 1,
            'current_registrations' => 1
        ]);

        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(422)
                ->assertJson([
                    'message' => 'Validation failed.',
                    'errors' => [
                        'event' => ['Event is at maximum capacity.']
                    ]
                ]);
    }

    public function test_cannot_register_for_past_event()
    {
        $event = Event::factory()->create([
            'name' => 'Past Event',
            'start_time' => Carbon::now()->subDays(1),
            'end_time' => Carbon::now()->subHours(1)
        ]);

        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(422)
                ->assertJson([
                    'message' => 'Validation failed.',
                    'errors' => [
                        'event' => ['Registration is closed. Event has already ended.']
                    ]
                ]);
    }

    public function test_attendee_validation_required_fields()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $response = $this->postJson("/api/events/{$event->id}/register", []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name', 'email']);
    }

    public function test_attendee_validation_email_format()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'invalid-email'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    public function test_returns_404_for_nonexistent_event_attendees()
    {
        $response = $this->getJson('/api/events/999999/attendees');

        $response->assertStatus(404)
                ->assertJson([
                    'message' => 'Event not found.'
                ]);
    }

    public function test_returns_404_for_nonexistent_attendee()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $response = $this->getJson("/api/events/{$event->id}/attendees/999999");

        $response->assertStatus(404)
                ->assertJson([
                    'message' => 'Attendee not found for this event.'
                ]);
    }
}

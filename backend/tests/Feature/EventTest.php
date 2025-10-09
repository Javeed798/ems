<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Carbon\Carbon;

class EventTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_create_event()
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->addDays(1)->toISOString(),
            'end_time' => Carbon::now()->addDays(1)->addHours(2)->toISOString(),
            'max_capacity' => 100,
            'timezone' => 'Asia/Kolkata',
            'description' => 'Test event description'
        ];

        $response = $this->postJson('/api/events', $eventData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'location',
                        'start_time',
                        'end_time',
                        'max_capacity',
                        'current_registrations',
                        'available_capacity',
                        'timezone',
                        'description',
                        'is_active',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('events', [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'max_capacity' => 100
        ]);
    }

    public function test_can_get_upcoming_events()
    {
        // Create some test events
        Event::factory()->create([
            'name' => 'Upcoming Event 1',
            'start_time' => Carbon::now()->addDays(1),
            'is_active' => true
        ]);

        Event::factory()->create([
            'name' => 'Upcoming Event 2',
            'start_time' => Carbon::now()->addDays(2),
            'is_active' => true
        ]);

        // Create a past event (should not appear)
        Event::factory()->create([
            'name' => 'Past Event',
            'start_time' => Carbon::now()->subDays(1),
            'is_active' => true
        ]);

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'data' => [
                        'data' => [
                            '*' => [
                                'id',
                                'name',
                                'location',
                                'start_time',
                                'end_time',
                                'max_capacity'
                            ]
                        ],
                        'pagination'
                    ]
                ]);

        $responseData = $response->json('data.data');
        $this->assertCount(2, $responseData);
    }

    public function test_can_get_specific_event()
    {
        $event = Event::factory()->create([
            'name' => 'Specific Event',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $response = $this->getJson("/api/events/{$event->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Event retrieved successfully.',
                    'data' => [
                        'id' => $event->id,
                        'name' => 'Specific Event'
                    ]
                ]);
    }

    public function test_can_update_event()
    {
        $event = Event::factory()->create([
            'name' => 'Original Name',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $updateData = [
            'name' => 'Updated Name',
            'description' => 'Updated description'
        ];

        $response = $this->putJson("/api/events/{$event->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Event updated successfully.',
                    'data' => [
                        'id' => $event->id,
                        'name' => 'Updated Name',
                        'description' => 'Updated description'
                    ]
                ]);

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'Updated Name',
            'description' => 'Updated description'
        ]);
    }

    public function test_can_delete_event()
    {
        $event = Event::factory()->create([
            'name' => 'Event to Delete',
            'start_time' => Carbon::now()->addDays(1)
        ]);

        $response = $this->deleteJson("/api/events/{$event->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Event deleted successfully.'
                ]);

        $this->assertDatabaseMissing('events', [
            'id' => $event->id
        ]);
    }

    public function test_event_validation_required_fields()
    {
        $response = $this->postJson('/api/events', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name', 'location', 'start_time', 'end_time', 'max_capacity']);
    }

    public function test_event_validation_start_time_must_be_future()
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->subDays(1)->toISOString(), // Past date
            'end_time' => Carbon::now()->addDays(1)->toISOString(),
            'max_capacity' => 100
        ];

        $response = $this->postJson('/api/events', $eventData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['start_time']);
    }

    public function test_event_validation_end_time_must_be_after_start_time()
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->addDays(1)->toISOString(),
            'end_time' => Carbon::now()->addHours(1)->toISOString(), // Before start time
            'max_capacity' => 100
        ];

        $response = $this->postJson('/api/events', $eventData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['end_time']);
    }

    public function test_event_validation_max_capacity_must_be_positive()
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->addDays(1)->toISOString(),
            'end_time' => Carbon::now()->addDays(1)->addHours(2)->toISOString(),
            'max_capacity' => 0 // Invalid capacity
        ];

        $response = $this->postJson('/api/events', $eventData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['max_capacity']);
    }

    public function test_returns_404_for_nonexistent_event()
    {
        $response = $this->getJson('/api/events/999999');

        $response->assertStatus(404)
                ->assertJson([
                    'message' => 'Event not found.'
                ]);
    }
}

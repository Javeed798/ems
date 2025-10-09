<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventService
{
    // Create a new event
    public function createEvent(array $data): Event
    {
        // Validate timezone and convert times
        $data = $this->processEventTimes($data);
        return DB::transaction(function () use ($data) {
            $event = Event::create($data);

            Log::info('Event created', [
                'event_id' => $event->id,
                'name' => $event->name,
                'start_time' => $event->start_time,
                'timezone' => $event->timezone
            ]);

            return $event;
        });
    }

    // Get all upcoming events with pagination
    public function getUpcomingEvents(int $perPage = 15): LengthAwarePaginator
    {
        return Event::upcoming()
            ->orderBy('start_time', 'asc')
            ->paginate($perPage);
    }

    // Get all events with pagination
    public function getAllEvents(int $perPage = 15): LengthAwarePaginator
    {
        return Event::active()
            ->orderBy('start_time', 'asc')
            ->paginate($perPage);
    }

    // Get event by ID
    public function getEventById(int $id): ?Event
    {
        return Event::active()->find($id);
    }

    // Update event
    public function updateEvent(Event $event, array $data): Event
    {
        // Validate timezone and convert times
        $data = $this->processEventTimes($data);

        return DB::transaction(function () use ($event, $data) {
            $event->update($data);

            Log::info('Event updated', [
                'event_id' => $event->id,
                'name' => $event->name
            ]);

            return $event->fresh();
        });
    }

    // Delete event
    public function deleteEvent(Event $event): bool
    {
        return DB::transaction(function () use ($event) {
            Log::info('Event deleted', [
                'event_id' => $event->id,
                'name' => $event->name
            ]);

            return $event->delete();
        });
    }

    // Process event times and handle timezone conversion
    private function processEventTimes(array $data): array
    {
        $timezone = $data['timezone'] ?? config('app.timezone', 'UTC');
        if (isset($data['start_time'])) {
            $data['start_time'] = $this->convertToUtc($data['start_time'], $timezone);
        }
        if (isset($data['end_time'])) {
            $data['end_time'] = $this->convertToUtc($data['end_time'], $timezone);
        }
        $data['timezone'] = $timezone;
        return $data;
    }

    // Convert datetime to UTC
    private function convertToUtc(string $datetime, string $timezone): Carbon
    {
        return Carbon::parse($datetime, $timezone)->utc();
    }

    // Get events in a specific timezone
    public function getEventsInTimezone(string $timezone, int $perPage = 15): LengthAwarePaginator
    {
        $events = Event::upcoming()
            ->orderBy('start_time', 'asc')
            ->paginate($perPage);
        // Convert times to requested timezone
        $events->getCollection()->transform(function ($event) use ($timezone) {
            $event->start_time = $event->start_time->setTimezone($timezone);
            $event->end_time = $event->end_time->setTimezone($timezone);
            return $event;
        });

        return $events;
    }
}

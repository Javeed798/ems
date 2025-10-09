<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AttendeeService
{
    // Register an attendee for an event
    public function registerAttendee(Event $event, array $data): Attendee
    {
        return DB::transaction(function () use ($event, $data) {
            // Check if event is full
            if ($event->isFull()) {
                throw ValidationException::withMessages([
                    'event' => ['Event is at maximum capacity.']
                ]);
            }

            // Check for duplicate registration
            $existingAttendee = Attendee::where('event_id', $event->id)
                ->where('email', $data['email'])
                ->first();

            if ($existingAttendee) {
                throw ValidationException::withMessages([
                    'email' => ['This email is already registered for this event.']
                ]);
            }

            // Check if event has started or ended
            if ($event->hasEnded()) {
                throw ValidationException::withMessages([
                    'event' => ['Registration is closed. Event has already ended.']
                ]);
            }

            if ($event->isCurrentlyHappening()) {
                throw ValidationException::withMessages([
                    'event' => ['Registration is closed. Event is currently in progress.']
                ]);
            }

            $attendee = Attendee::create([
                'event_id' => $event->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'notes' => $data['notes'] ?? null,
                'registered_at' => now()
            ]);

            Log::info('Attendee registered', [
                'attendee_id' => $attendee->id,
                'event_id' => $event->id,
                'email' => $attendee->email
            ]);

            return $attendee;
        });
    }

    // Get all attendees for an event with pagination
    public function getEventAttendees(Event $event, int $perPage = 15): LengthAwarePaginator
    {
        return $event->attendees()
            ->orderBy('registered_at', 'desc')
            ->paginate($perPage);
    }

    // Get attendee by ID
    public function getAttendeeById(int $id): ?Attendee
    {
        return Attendee::with('event')->find($id);
    }

    // Update attendee information
    public function updateAttendee(Attendee $attendee, array $data): Attendee
    {
        return DB::transaction(function () use ($attendee, $data) {
            // Check for duplicate email if email is being changed
            if (isset($data['email']) && $data['email'] !== $attendee->email) {
                $existingAttendee = Attendee::where('event_id', $attendee->event_id)
                    ->where('email', $data['email'])
                    ->where('id', '!=', $attendee->id)
                    ->first();

                if ($existingAttendee) {
                    throw ValidationException::withMessages([
                        'email' => ['This email is already registered for this event.']
                    ]);
                }
            }

            $attendee->update($data);

            Log::info('Attendee updated', [
                'attendee_id' => $attendee->id,
                'event_id' => $attendee->event_id
            ]);

            return $attendee->fresh();
        });
    }

    // Cancel attendee registration
    public function cancelRegistration(Attendee $attendee): bool
    {
        return DB::transaction(function () use ($attendee) {
            Log::info('Attendee registration cancelled', [
                'attendee_id' => $attendee->id,
                'event_id' => $attendee->event_id,
                'email' => $attendee->email
            ]);

            return $attendee->delete();
        });
    }

    // Confirm attendee registration
    public function confirmAttendee(Attendee $attendee): Attendee
    {
        $attendee->update(['is_confirmed' => true]);

        Log::info('Attendee confirmed', [
            'attendee_id' => $attendee->id,
            'event_id' => $attendee->event_id
        ]);

        return $attendee->fresh();
    }

    // Get attendee statistics for an event
    public function getEventAttendeeStats(Event $event): array
    {
        $totalAttendees = $event->attendees()->count();
        $confirmedAttendees = $event->attendees()->confirmed()->count();
        $unconfirmedAttendees = $totalAttendees - $confirmedAttendees;

        return [
            'total_attendees' => $totalAttendees,
            'confirmed_attendees' => $confirmedAttendees,
            'unconfirmed_attendees' => $unconfirmedAttendees,
            'available_capacity' => $event->available_capacity,
            'max_capacity' => $event->max_capacity,
            'registration_percentage' => $event->max_capacity > 0
                ? round(($totalAttendees / $event->max_capacity) * 100, 2)
                : 0
        ];
    }

    // Search attendees by name or email
    public function searchAttendees(Event $event, string $query, int $perPage = 15): LengthAwarePaginator
    {
        return $event->attendees()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orderBy('registered_at', 'desc')
            ->paginate($perPage);
    }
}

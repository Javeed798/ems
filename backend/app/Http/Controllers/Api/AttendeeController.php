<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendeeRequest;
use App\Http\Requests\UpdateAttendeeRequest;
use App\Http\Resources\AttendeeResource;
use App\Http\Resources\AttendeeCollection;
use App\Services\AttendeeService;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AttendeeController extends Controller
{
    public function __construct(
        private AttendeeService $attendeeService,
        private EventService $eventService
    ) {}

    /**
     * @OA\Post(
     *     path="/events/{event_id}/register",
     *     summary="Register attendee for event",
     *     description="Register a new attendee for a specific event",
     *     tags={"Attendees"},
     *     @OA\Parameter(
     *         name="event_id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="phone", type="string", example="+1234567890"),
     *             @OA\Property(property="notes", type="string", example="Dietary restrictions: Vegetarian")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Attendee registered successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Successfully registered for the event."),
     *             @OA\Property(property="data", ref="#/components/schemas/Attendee")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error or event full",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function register(StoreAttendeeRequest $request, int $eventId): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($eventId);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $attendee = $this->attendeeService->registerAttendee($event, $request->validated());

            return response()->json([
                'message' => 'Successfully registered for the event.',
                'data' => new AttendeeResource($attendee)
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to register for event.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display all attendees for an event.
     */
    public function index(Request $request, int $eventId): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($eventId);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $perPage = $request->get('per_page', 15);
            $search = $request->get('search');

            if ($search) {
                $attendees = $this->attendeeService->searchAttendees($event, $search, $perPage);
            } else {
                $attendees = $this->attendeeService->getEventAttendees($event, $perPage);
            }

            $stats = $this->attendeeService->getEventAttendeeStats($event);

            return response()->json([
                'message' => 'Attendees retrieved successfully.',
                'data' => new AttendeeCollection($attendees),
                'meta' => [
                    'event_id' => $event->id,
                    'event_name' => $event->name,
                    'statistics' => $stats
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve attendees.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified attendee.
     */
    public function show(int $eventId, int $attendeeId): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($eventId);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $attendee = $this->attendeeService->getAttendeeById($attendeeId);

            if (!$attendee || $attendee->event_id !== $eventId) {
                return response()->json([
                    'message' => 'Attendee not found for this event.'
                ], 404);
            }

            return response()->json([
                'message' => 'Attendee retrieved successfully.',
                'data' => new AttendeeResource($attendee)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve attendee.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified attendee.
     */
    public function update(UpdateAttendeeRequest $request, int $eventId, int $attendeeId): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($eventId);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $attendee = $this->attendeeService->getAttendeeById($attendeeId);

            if (!$attendee || $attendee->event_id !== $eventId) {
                return response()->json([
                    'message' => 'Attendee not found for this event.'
                ], 404);
            }

            $updatedAttendee = $this->attendeeService->updateAttendee($attendee, $request->validated());

            return response()->json([
                'message' => 'Attendee updated successfully.',
                'data' => new AttendeeResource($updatedAttendee)
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update attendee.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel attendee registration.
     */
    public function destroy(int $eventId, int $attendeeId): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($eventId);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $attendee = $this->attendeeService->getAttendeeById($attendeeId);

            if (!$attendee || $attendee->event_id !== $eventId) {
                return response()->json([
                    'message' => 'Attendee not found for this event.'
                ], 404);
            }

            $this->attendeeService->cancelRegistration($attendee);

            return response()->json([
                'message' => 'Registration cancelled successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to cancel registration.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirm attendee registration.
     */
    public function confirm(int $eventId, int $attendeeId): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($eventId);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $attendee = $this->attendeeService->getAttendeeById($attendeeId);

            if (!$attendee || $attendee->event_id !== $eventId) {
                return response()->json([
                    'message' => 'Attendee not found for this event.'
                ], 404);
            }

            $confirmedAttendee = $this->attendeeService->confirmAttendee($attendee);

            return response()->json([
                'message' => 'Attendee confirmed successfully.',
                'data' => new AttendeeResource($confirmedAttendee)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to confirm attendee.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Http\Resources\EventCollection;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Event Management System API",
 *     version="1.0.0",
 *     description="API for managing events and attendee registrations",
 *     @OA\Contact(
 *         email="admin@eventmanagement.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Development server"
 * )
 * 
 * @OA\Tag(
 *     name="Events",
 *     description="Event management endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Attendees",
 *     description="Attendee management endpoints"
 * )
 */
class EventController extends Controller
{
    public function __construct(
        private EventService $eventService
    ) {}

    /**
     * @OA\Get(
     *     path="/events",
     *     summary="Get all upcoming events",
     *     description="Retrieve a paginated list of all upcoming events",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of events per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Timezone for event times",
     *         required=false,
     *         @OA\Schema(type="string", default="UTC")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Events retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $timezone = $request->get('timezone', config('app.timezone', 'UTC'));

            // Validate timezone
            if (!in_array($timezone, timezone_identifiers_list())) {
                return response()->json([
                    'message' => 'Invalid timezone provided.',
                    'errors' => ['timezone' => ['The timezone must be a valid timezone identifier.']]
                ], 422);
            }

            $events = $this->eventService->getEventsInTimezone($timezone, $perPage);

            return response()->json([
                'message' => 'Events retrieved successfully.',
                'data' => new EventCollection($events),
                'meta' => [
                    'timezone' => $timezone,
                    'current_time' => now()->setTimezone($timezone)->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve events.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/events",
     *     summary="Create a new event",
     *     description="Create a new event with the provided details",
     *     tags={"Events"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "location", "start_time", "end_time", "max_capacity"},
     *             @OA\Property(property="name", type="string", example="Tech Conference 2024"),
     *             @OA\Property(property="location", type="string", example="Convention Center, Mumbai"),
     *             @OA\Property(property="start_time", type="string", format="date-time", example="2024-06-15T09:00:00Z"),
     *             @OA\Property(property="end_time", type="string", format="date-time", example="2024-06-15T17:00:00Z"),
     *             @OA\Property(property="max_capacity", type="integer", example=500),
     *             @OA\Property(property="timezone", type="string", example="Asia/Kolkata"),
     *             @OA\Property(property="description", type="string", example="Annual technology conference")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Event created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error"
     *     )
     * )
     */
    public function store(StoreEventRequest $request): JsonResponse
    {
        try {
            $event = $this->eventService->createEvent($request->validated());

            return response()->json([
                'message' => 'Event created successfully.',
                'data' => new EventResource($event)
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create event.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/events/{id}",
     *     summary="Get a specific event",
     *     description="Retrieve details of a specific event by ID",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Timezone for event times",
     *         required=false,
     *         @OA\Schema(type="string", default="UTC", example="Asia/Kolkata")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Event retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Event retrieved successfully."),
     *             @OA\Property(property="data", ref="#/components/schemas/Event"),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="timezone", type="string", example="Asia/Kolkata"),
     *                 @OA\Property(property="current_time", type="string", format="date-time")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($id);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $timezone = $request->get('timezone', config('app.timezone', 'UTC'));
            
            // Convert times to requested timezone
            $event->convertToTimezone($timezone);

            return response()->json([
                'message' => 'Event retrieved successfully.',
                'data' => new EventResource($event),
                'meta' => [
                    'timezone' => $timezone,
                    'current_time' => now()->setTimezone($timezone)->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve event.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/events/{id}",
     *     summary="Update an event",
     *     description="Update an existing event with new details",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Updated Conference Name"),
     *             @OA\Property(property="location", type="string", example="New Venue, Delhi"),
     *             @OA\Property(property="start_time", type="string", format="date-time", example="2024-06-15T10:00:00"),
     *             @OA\Property(property="end_time", type="string", format="date-time", example="2024-06-15T18:00:00"),
     *             @OA\Property(property="max_capacity", type="integer", example=600),
     *             @OA\Property(property="timezone", type="string", example="Asia/Kolkata"),
     *             @OA\Property(property="description", type="string", example="Updated description")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Event updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Event updated successfully."),
     *             @OA\Property(property="data", ref="#/components/schemas/Event")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function update(UpdateEventRequest $request, int $id): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($id);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $updatedEvent = $this->eventService->updateEvent($event, $request->validated());

            return response()->json([
                'message' => 'Event updated successfully.',
                'data' => new EventResource($updatedEvent)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update event.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/events/{id}",
     *     summary="Delete an event",
     *     description="Delete an existing event and all associated attendees",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Event deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Event deleted successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById($id);

            if (!$event) {
                return response()->json([
                    'message' => 'Event not found.'
                ], 404);
            }

            $this->eventService->deleteEvent($event);

            return response()->json([
                'message' => 'Event deleted successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete event.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

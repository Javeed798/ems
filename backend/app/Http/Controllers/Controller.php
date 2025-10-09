<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     title="Event Management System API",
 *     version="1.0.0",
 *     description="A comprehensive API for managing events and attendees with timezone support",
 *     @OA\Contact(
 *         email="admin@eventmanagement.com",
 *         name="Event Management Team"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 * 
 * @OA\Server(
 *     url="https://api.eventmanagement.com",
 *     description="Production Server"
 * )
 * 
 * @OA\Tag(
 *     name="Events",
 *     description="Event management operations"
 * )
 * 
 * @OA\Tag(
 *     name="Attendees",
 *     description="Attendee management operations"
 * )
 * 
 * @OA\Schema(
 *     schema="Event",
 *     type="object",
 *     title="Event",
 *     description="Event model",
 *     @OA\Property(property="id", type="integer", example=1, description="Event ID"),
 *     @OA\Property(property="name", type="string", example="Tech Conference 2024", description="Event name"),
 *     @OA\Property(property="location", type="string", example="Convention Center, Mumbai", description="Event location"),
 *     @OA\Property(property="start_time", type="string", format="date-time", example="2024-12-15T09:00:00+05:30", description="Event start time with timezone"),
 *     @OA\Property(property="end_time", type="string", format="date-time", example="2024-12-15T17:00:00+05:30", description="Event end time with timezone"),
 *     @OA\Property(property="max_capacity", type="integer", example=500, description="Maximum attendee capacity"),
 *     @OA\Property(property="current_registrations", type="integer", example=150, description="Current number of registered attendees"),
 *     @OA\Property(property="available_capacity", type="integer", example=350, description="Available spots remaining"),
 *     @OA\Property(property="timezone", type="string", example="Asia/Kolkata", description="Event timezone"),
 *     @OA\Property(property="description", type="string", example="Annual technology conference", description="Event description"),
 *     @OA\Property(property="is_active", type="boolean", example=true, description="Whether the event is active"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-01T00:00:00Z", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-01T00:00:00Z", description="Last update timestamp")
 * )
 * 
 * @OA\Schema(
 *     schema="Attendee",
 *     type="object",
 *     title="Attendee",
 *     description="Attendee model",
 *     @OA\Property(property="id", type="integer", example=1, description="Attendee ID"),
 *     @OA\Property(property="event_id", type="integer", example=1, description="Associated event ID"),
 *     @OA\Property(property="name", type="string", example="John Doe", description="Attendee name"),
 *     @OA\Property(property="email", type="string", format="email", example="john@example.com", description="Attendee email"),
 *     @OA\Property(property="phone", type="string", example="+1234567890", description="Attendee phone number"),
 *     @OA\Property(property="notes", type="string", example="Dietary restrictions: Vegetarian", description="Additional notes"),
 *     @OA\Property(property="is_confirmed", type="boolean", example=false, description="Whether attendance is confirmed"),
 *     @OA\Property(property="registered_at", type="string", format="date-time", example="2024-01-01T00:00:00Z", description="Registration timestamp"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-01T00:00:00Z", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-01T00:00:00Z", description="Last update timestamp")
 * )
 * 
 * @OA\Schema(
 *     schema="PaginationMeta",
 *     type="object",
 *     title="Pagination Meta",
 *     description="Pagination metadata",
 *     @OA\Property(property="current_page", type="integer", example=1, description="Current page number"),
 *     @OA\Property(property="last_page", type="integer", example=5, description="Last page number"),
 *     @OA\Property(property="per_page", type="integer", example=10, description="Items per page"),
 *     @OA\Property(property="total", type="integer", example=50, description="Total number of items"),
 *     @OA\Property(property="from", type="integer", example=1, description="First item number on current page"),
 *     @OA\Property(property="to", type="integer", example=10, description="Last item number on current page"),
 *     @OA\Property(property="has_more_pages", type="boolean", example=true, description="Whether there are more pages")
 * )
 * 
 * @OA\Schema(
 *     schema="ApiResponse",
 *     type="object",
 *     title="API Response",
 *     description="Standard API response format",
 *     @OA\Property(property="message", type="string", example="Operation successful", description="Response message"),
 *     @OA\Property(property="data", description="Response data (varies by endpoint)"),
 *     @OA\Property(property="meta", description="Additional metadata (optional)")
 * )
 * 
 * @OA\Schema(
 *     schema="ErrorResponse",
 *     type="object",
 *     title="Error Response",
 *     description="Error response format",
 *     @OA\Property(property="message", type="string", example="Validation failed", description="Error message"),
 *     @OA\Property(property="errors", type="object", description="Validation errors (optional)"),
 *     @OA\Property(property="code", type="integer", example=422, description="HTTP status code")
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
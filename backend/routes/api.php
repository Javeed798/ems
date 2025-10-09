<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\AttendeeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API: no authentication middleware applied

// Event Routes
Route::prefix('events')->group(function () {
    // GET /api/events - List all upcoming events
    Route::get('/', [EventController::class, 'index']);
    
    // POST /api/events - Create a new event
    Route::post('/', [EventController::class, 'store']);
    
    // GET /api/events/{id} - Get specific event
    Route::get('/{id}', [EventController::class, 'show']);
    
    // PUT /api/events/{id} - Update specific event
    Route::put('/{id}', [EventController::class, 'update']);
    
    // DELETE /api/events/{id} - Delete specific event
    Route::delete('/{id}', [EventController::class, 'destroy']);
    
    // Attendee Routes for specific events
    Route::prefix('{event_id}')->group(function () {
        // POST /api/events/{event_id}/register - Register attendee for event
        Route::post('/register', [AttendeeController::class, 'register']);
        
        // GET /api/events/{event_id}/attendees - Get all attendees for event
        Route::get('/attendees', [AttendeeController::class, 'index']);
        
        // GET /api/events/{event_id}/attendees/{attendee_id} - Get specific attendee
        Route::get('/attendees/{attendee_id}', [AttendeeController::class, 'show']);
        
        // PUT /api/events/{event_id}/attendees/{attendee_id} - Update specific attendee
        Route::put('/attendees/{attendee_id}', [AttendeeController::class, 'update']);
        
        // DELETE /api/events/{event_id}/attendees/{attendee_id} - Cancel attendee registration
        Route::delete('/attendees/{attendee_id}', [AttendeeController::class, 'destroy']);
        
        // POST /api/events/{event_id}/attendees/{attendee_id}/confirm - Confirm attendee
        Route::post('/attendees/{attendee_id}/confirm', [AttendeeController::class, 'confirm']);
    });
});

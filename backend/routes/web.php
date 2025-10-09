<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Event Management System API',
        'version' => '1.0.0',
        'documentation' => url('/api/documentation'),
        'endpoints' => [
            'events' => url('/api/events'),
            'attendees' => url('/api/events/{event_id}/attendees')
        ]
    ]);
});

// Swagger Documentation Routes
Route::get('/api/documentation', function () {
    return view('swagger-ui');
})->name('swagger.ui');

Route::get('/api/api-docs.json', function () {
    $path = storage_path('api-docs/api-docs.json');
    if (file_exists($path)) {
        return response()->file($path, [
            'Content-Type' => 'application/json',
        ]);
    }
    return response()->json(['error' => 'API documentation not found'], 404);
})->name('swagger.docs');

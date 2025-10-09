<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    // Transform the resource into an array
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'start_time' => $this->start_time->toISOString(),
            'end_time' => $this->end_time->toISOString(),
            'max_capacity' => $this->max_capacity,
            'current_registrations' => $this->current_registrations,
            'available_capacity' => $this->available_capacity,
            'timezone' => $this->timezone,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'duration_minutes' => $this->getDurationInMinutes(),
            'is_currently_happening' => $this->isCurrentlyHappening(),
            'has_ended' => $this->hasEnded(),
            'is_full' => $this->isFull(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}

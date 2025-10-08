<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'start_time',
        'end_time',
        'max_capacity',
        'current_registrations',
        'timezone',
        'description',
        'is_active'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean',
        'max_capacity' => 'integer',
        'current_registrations' => 'integer'
    ];

    // Get the attendees for the event
    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    // Scope a query to only include upcoming events
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now())
            ->where('is_active', true);
    }

    // Scope a query to only include active events
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Check if the event has available capacity
    public function hasAvailableCapacity(): bool
    {
        return $this->current_registrations < $this->max_capacity;
    }

    // Get available capacity count
    public function getAvailableCapacityAttribute(): int
    {
        return $this->max_capacity - $this->current_registrations;
    }

    // Check if event is full
    public function isFull(): bool
    {
        return !$this->hasAvailableCapacity();
    }

    // Convert event times to a specific timezone
    public function convertToTimezone(string $timezone): self
    {
        $this->start_time = $this->start_time->setTimezone($timezone);
        $this->end_time = $this->end_time->setTimezone($timezone);
        return $this;
    }

    // Get event duration in minutes
    public function getDurationInMinutes(): int
    {
        return $this->start_time->diffInMinutes($this->end_time);
    }

    // Check if event is currently happening
    public function isCurrentlyHappening(): bool
    {
        $now = now();
        return $now->between($this->start_time, $this->end_time);
    }

    // Check if event has ended
    public function hasEnded(): bool
    {
        return now()->isAfter($this->end_time);
    }

    // Boot the model
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (!$event->timezone) {
                $event->timezone = config('app.timezone', 'UTC');
            }
        });
    }
}

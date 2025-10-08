<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Attendee extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'notes',
        'is_confirmed',
        'registered_at'
    ];

    protected $casts = [
        'is_confirmed' => 'boolean',
        'registered_at' => 'datetime'
    ];

    // Get the event that owns the attendee
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Scope a query to only include confirmed attendees
    public function scopeConfirmed($query)
    {
        return $query->where('is_confirmed', true);
    }

    // Scope a query to only include unconfirmed attendees
    public function scopeUnconfirmed($query)
    {
        return $query->where('is_confirmed', false);
    }

    // Boot the model
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attendee) {
            if (!$attendee->registered_at) {
                $attendee->registered_at = now();
            }
        });

        static::created(function ($attendee) {
            // Update event registration count
            $attendee->event->increment('current_registrations');
        });

        static::deleted(function ($attendee) {
            // Update event registration count
            $attendee->event->decrement('current_registrations');
        });
    }
}

<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

// @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendee>
class AttendeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,   
            'notes' => $this->faker->optional()->sentence,
            'is_confirmed' => $this->faker->boolean(), 
            'registered_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ];
    }

    // Indicate that the attendee is confirmed
    public function confirmed(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_confirmed' => true,
        ]);
    }

    // Indicate that the attendee is not confirmed
    public function unconfirmed(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_confirmed' => false,
        ]);
    }
}

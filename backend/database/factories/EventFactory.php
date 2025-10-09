<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

// @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
class EventFactory extends Factory
{
    // Define the model's default state
    public function definition(): array
    {
        $startTime = $this->faker->dateTimeBetween('+1 day', '+30 days');
        $endTime = Carbon::parse($startTime)->addHours($this->faker->numberBetween(1, 8));

        return [
            'name' => $this->faker->sentence(3),
            'location' => $this->faker->address,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'max_capacity' => $this->faker->numberBetween(10, 1000),
            'current_registrations' => 0,
            'timezone' => $this->faker->randomElement(['Asia/Kolkata', 'UTC', 'America/New_York', 'Europe/London']),
            'description' => $this->faker->paragraph,
            'is_active' => true,
        ];
    }

    // Indicate that the event is in the past
    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_time' => $this->faker->dateTimeBetween('-30 days', '-1 day'),
            'end_time' => $this->faker->dateTimeBetween('-1 day', 'now'),
        ]);
    }

    // Indicate that the event is currently happening
    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_time' => Carbon::now()->subHours(1),
            'end_time' => Carbon::now()->addHours(1),
        ]);
    }

    // Indicate that the event is full
    public function full(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_registrations' => $attributes['max_capacity'],
        ]);
    }

    // Indicate that the event is inactive
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

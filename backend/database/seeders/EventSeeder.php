<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    // Run the database seeds   
    public function run(): void
    {
        // Create some sample events
        $events = [
            [
                'name' => 'Tech Conference 2024',
                'location' => 'Convention Center, Mumbai',
                'start_time' => Carbon::now()->addDays(30)->setTime(9, 0),
                'end_time' => Carbon::now()->addDays(30)->setTime(17, 0),
                'max_capacity' => 500,
                'timezone' => 'Asia/Kolkata',
                'description' => 'Annual technology conference featuring the latest innovations in software development, AI, and cloud computing.',
                'is_active' => true,
            ],
            [
                'name' => 'Startup Pitch Competition',
                'location' => 'Innovation Hub, Bangalore',
                'start_time' => Carbon::now()->addDays(15)->setTime(14, 0),
                'end_time' => Carbon::now()->addDays(15)->setTime(18, 0),
                'max_capacity' => 200,
                'timezone' => 'Asia/Kolkata',
                'description' => 'Pitch your startup idea to a panel of investors and industry experts.',
                'is_active' => true,
            ],
            [
                'name' => 'Digital Marketing Workshop',
                'location' => 'Online Event',
                'start_time' => Carbon::now()->addDays(7)->setTime(10, 0),
                'end_time' => Carbon::now()->addDays(7)->setTime(16, 0),
                'max_capacity' => 100,
                'timezone' => 'Asia/Kolkata',
                'description' => 'Learn the latest digital marketing strategies and tools from industry experts.',
                'is_active' => true,
            ],
            [
                'name' => 'Data Science Meetup',
                'location' => 'Tech Park, Hyderabad',
                'start_time' => Carbon::now()->addDays(21)->setTime(18, 0),
                'end_time' => Carbon::now()->addDays(21)->setTime(21, 0),
                'max_capacity' => 150,
                'timezone' => 'Asia/Kolkata',
                'description' => 'Monthly meetup for data science enthusiasts to share knowledge and network.',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile App Development Bootcamp',
                'location' => 'Training Center, Delhi',
                'start_time' => Carbon::now()->addDays(45)->setTime(9, 0),
                'end_time' => Carbon::now()->addDays(47)->setTime(17, 0),
                'max_capacity' => 50,
                'timezone' => 'Asia/Kolkata',
                'description' => 'Intensive 3-day bootcamp covering mobile app development for iOS and Android.',
                'is_active' => true,
            ],
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'name' => 'Tech Innovators Summit',
            'date' => '2025-12-15',
            'location' => 'London',
            'description' => 'A summit for the latest in tech innovation.',
            'status' => 'Upcoming',
        ]);
        Event::create([
            'name' => 'Startup Expo',
            'date' => '2025-11-28',
            'location' => 'Berlin',
            'description' => 'Showcase of new startups and networking.',
            'status' => 'Ongoing',
        ]);
        Event::create([
            'name' => 'AI & Robotics Conference',
            'date' => '2025-10-20',
            'location' => 'Tokyo',
            'description' => 'Conference on AI and robotics advancements.',
            'status' => 'Completed',
        ]);
    }
}

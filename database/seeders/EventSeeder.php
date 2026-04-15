<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['category_id' => '1', 'title' => '1', 'date' => '2026-04-16', 'time' => '10:00', 'location' => 'Sample location 1', 'capacity' => 'Sample capacity 1', 'status' => 'active', 'description' => 'Sample description for Event 1'],
            ['category_id' => '2', 'title' => '2', 'date' => '2026-04-17', 'time' => '11:00', 'location' => 'Sample location 2', 'capacity' => 'Sample capacity 2', 'status' => 'active', 'description' => 'Sample description for Event 2'],
            ['category_id' => '3', 'title' => '3', 'date' => '2026-04-18', 'time' => '12:00', 'location' => 'Sample location 3', 'capacity' => 'Sample capacity 3', 'status' => 'active', 'description' => 'Sample description for Event 3'],

        ];
        
        foreach ($events as $event) {
            Event::firstOrCreate(['category_id' => $event['category_id']], array_merge($event, ['created_by' => 1]));
        }
    }
}
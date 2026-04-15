<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use Illuminate\Database\Seeder;

class EventCategorySeeder extends Seeder
{
    public function run(): void
    {
        $eventCategories = [
            ['name' => 'Sample EventCategory 1', 'description' => 'Sample description for EventCategory 1', 'status' => 'active'],
            ['name' => 'Sample EventCategory 2', 'description' => 'Sample description for EventCategory 2', 'status' => 'active'],
            ['name' => 'Sample EventCategory 3', 'description' => 'Sample description for EventCategory 3', 'status' => 'active'],

        ];
        
        foreach ($eventCategories as $eventCategory) {
            EventCategory::firstOrCreate(['name' => $eventCategory['name']], array_merge($eventCategory, ['created_by' => 1]));
        }
    }
}
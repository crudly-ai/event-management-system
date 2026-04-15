<?php

namespace Database\Seeders;

use App\Models\Attendee;
use Illuminate\Database\Seeder;

class AttendeeSeeder extends Seeder
{
    public function run(): void
    {
        $attendees = [
            ['name' => 'Sample Attendee 1', 'email' => 'Sample email 1', 'phone' => 'Sample phone 1'],
            ['name' => 'Sample Attendee 2', 'email' => 'Sample email 2', 'phone' => 'Sample phone 2'],
            ['name' => 'Sample Attendee 3', 'email' => 'Sample email 3', 'phone' => 'Sample phone 3'],

        ];
        
        foreach ($attendees as $attendee) {
            Attendee::firstOrCreate(['name' => $attendee['name']], array_merge($attendee, ['created_by' => 1]));
        }
    }
}
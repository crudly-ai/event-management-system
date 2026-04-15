<?php

namespace Database\Seeders;

use App\Models\Registration;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $registrations = [
            ['event_id' => '1', 'attendee_id' => 1, 'ticket_id' => 1, 'status' => 'active'],
            ['event_id' => '2', 'attendee_id' => 2, 'ticket_id' => 2, 'status' => 'active'],
            ['event_id' => '3', 'attendee_id' => 3, 'ticket_id' => 3, 'status' => 'active'],

        ];
        
        foreach ($registrations as $registration) {
            Registration::firstOrCreate(['event_id' => $registration['event_id']], array_merge($registration, ['created_by' => 1]));
        }
    }
}
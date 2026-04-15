<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = [
            ['event_id' => '1', 'type' => 'Sample type 1', 'price' => 25.99],
            ['event_id' => '2', 'type' => 'Sample type 2', 'price' => 51.98],
            ['event_id' => '3', 'type' => 'Sample type 3', 'price' => 77.97],

        ];
        
        foreach ($tickets as $ticket) {
            Ticket::firstOrCreate(['event_id' => $ticket['event_id']], array_merge($ticket, ['created_by' => 1]));
        }
    }
}
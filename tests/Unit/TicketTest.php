<?php

namespace Tests\Unit;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_can_be_created()
    {
        $user = User::factory()->create();
        
        $ticket = Ticket::create([
            'type' => 'Test Type',
            'price' => 100.00,
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('tickets', [
            'created_by' => $user->id,
        ]);
    }

    public function test_ticket_has_fillable_attributes()
    {
        $ticket = new Ticket();
        
        $this->assertContains('event_id', $ticket->getFillable());
        $this->assertContains('type', $ticket->getFillable());
        $this->assertContains('price', $ticket->getFillable());
        $this->assertContains('created_by', $ticket->getFillable());
    }

    public function test_ticket_has_proper_casts()
    {
        $ticket = new Ticket();
        $casts = $ticket->getCasts();
        
        $this->assertEquals('decimal:2', $casts['price']);
    }

    public function test_ticket_belongs_to_event()
    {
        $event = Event::factory()->create();
        $ticket = Ticket::factory()->create(['event_id' => $event->id]);
        
        $this->assertInstanceOf(Event::class, $ticket->event);
        $this->assertEquals($event->id, $ticket->event->id);
    }

    public function test_ticket_belongs_to_creator()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['created_by' => $user->id]);
        
        $this->assertInstanceOf(User::class, $ticket->creator);
        $this->assertEquals($user->id, $ticket->creator->id);
    }

    public function test_ticket_factory_creates_valid_ticket()
    {
        $ticket = Ticket::factory()->create();

        $this->assertNotNull($ticket->type);
        $this->assertNotNull($ticket->created_by);
    }
}
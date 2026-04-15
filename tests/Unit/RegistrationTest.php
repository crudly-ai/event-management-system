<?php

namespace Tests\Unit;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_can_be_created()
    {
        $user = User::factory()->create();
        
        $registration = Registration::create([
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('registrations', [
            'created_by' => $user->id,
        ]);
    }

    public function test_registration_has_fillable_attributes()
    {
        $registration = new Registration();
        
        $this->assertContains('event_id', $registration->getFillable());
        $this->assertContains('attendee_id', $registration->getFillable());
        $this->assertContains('ticket_id', $registration->getFillable());
        $this->assertContains('status', $registration->getFillable());
        $this->assertContains('created_by', $registration->getFillable());
    }

    public function test_registration_has_proper_casts()
    {
        $registration = new Registration();
        $casts = $registration->getCasts();
        
        $this->assertEquals('string', $casts['status']);
    }

    public function test_registration_belongs_to_event()
    {
        $event = Event::factory()->create();
        $registration = Registration::factory()->create(['event_id' => $event->id]);
        
        $this->assertInstanceOf(Event::class, $registration->event);
        $this->assertEquals($event->id, $registration->event->id);
    }

    public function test_registration_belongs_to_attendee()
    {
        $attendee = Attendee::factory()->create();
        $registration = Registration::factory()->create(['attendee_id' => $attendee->id]);
        
        $this->assertInstanceOf(Attendee::class, $registration->attendee);
        $this->assertEquals($attendee->id, $registration->attendee->id);
    }

    public function test_registration_belongs_to_ticket()
    {
        $ticket = Ticket::factory()->create();
        $registration = Registration::factory()->create(['ticket_id' => $ticket->id]);
        
        $this->assertInstanceOf(Ticket::class, $registration->ticket);
        $this->assertEquals($ticket->id, $registration->ticket->id);
    }

    public function test_registration_belongs_to_creator()
    {
        $user = User::factory()->create();
        $registration = Registration::factory()->create(['created_by' => $user->id]);
        
        $this->assertInstanceOf(User::class, $registration->creator);
        $this->assertEquals($user->id, $registration->creator->id);
    }

    public function test_registration_factory_creates_valid_registration()
    {
        $registration = Registration::factory()->create();

        $this->assertNotNull($registration->created_by);
    }

    public function test_registration_factory_active_state()
    {
        $registration = Registration::factory()->active()->create();

        $this->assertEquals('active', $registration->status);
    }

    public function test_registration_factory_inactive_state()
    {
        $registration = Registration::factory()->inactive()->create();

        $this->assertEquals('inactive', $registration->status);
    }
}
<?php

namespace Tests\Unit;

use App\Models\Attendee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendee_can_be_created()
    {
        $user = User::factory()->create();
        
        $attendee = Attendee::create([
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'phone' => 'Test Phone',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('attendees', [
            'name' => 'Test Name',
            'created_by' => $user->id,
        ]);
    }

    public function test_attendee_has_fillable_attributes()
    {
        $attendee = new Attendee();
        
        $this->assertContains('name', $attendee->getFillable());
        $this->assertContains('email', $attendee->getFillable());
        $this->assertContains('phone', $attendee->getFillable());
        $this->assertContains('created_by', $attendee->getFillable());
    }

    public function test_attendee_has_proper_casts()
    {
        $attendee = new Attendee();
        $casts = $attendee->getCasts();
        
    }

    public function test_attendee_belongs_to_creator()
    {
        $user = User::factory()->create();
        $attendee = Attendee::factory()->create(['created_by' => $user->id]);
        
        $this->assertInstanceOf(User::class, $attendee->creator);
        $this->assertEquals($user->id, $attendee->creator->id);
    }

    public function test_attendee_factory_creates_valid_attendee()
    {
        $attendee = Attendee::factory()->create();

        $this->assertNotNull($attendee->name);
        $this->assertNotNull($attendee->email);
        $this->assertNotNull($attendee->phone);
        $this->assertNotNull($attendee->created_by);
    }
}
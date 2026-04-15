<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_can_be_created()
    {
        $user = User::factory()->create();
        
        $event = Event::create([
            'title' => 'Test Title',
            'location' => 'Test Location',
            'capacity' => 'Test Capacity',
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('events', [
            'created_by' => $user->id,
        ]);
    }

    public function test_event_has_fillable_attributes()
    {
        $event = new Event();
        
        $this->assertContains('category_id', $event->getFillable());
        $this->assertContains('title', $event->getFillable());
        $this->assertContains('date', $event->getFillable());
        $this->assertContains('time', $event->getFillable());
        $this->assertContains('location', $event->getFillable());
        $this->assertContains('capacity', $event->getFillable());
        $this->assertContains('status', $event->getFillable());
        $this->assertContains('description', $event->getFillable());
        $this->assertContains('created_by', $event->getFillable());
    }

    public function test_event_has_proper_casts()
    {
        $event = new Event();
        $casts = $event->getCasts();
        
        $this->assertEquals('date', $casts['date']);
        $this->assertEquals('string', $casts['status']);
    }

    public function test_event_belongs_to_category()
    {
        $category = EventCategory::factory()->create();
        $event = Event::factory()->create(['category_id' => $category->id]);
        
        $this->assertInstanceOf(EventCategory::class, $event->category);
        $this->assertEquals($category->id, $event->category->id);
    }

    public function test_event_belongs_to_creator()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['created_by' => $user->id]);
        
        $this->assertInstanceOf(User::class, $event->creator);
        $this->assertEquals($user->id, $event->creator->id);
    }

    public function test_event_factory_creates_valid_event()
    {
        $event = Event::factory()->create();

        $this->assertNotNull($event->title);
        $this->assertNotNull($event->location);
        $this->assertNotNull($event->capacity);
        $this->assertNotNull($event->created_by);
    }

    public function test_event_factory_active_state()
    {
        $event = Event::factory()->active()->create();

        $this->assertEquals('active', $event->status);
    }

    public function test_event_factory_inactive_state()
    {
        $event = Event::factory()->inactive()->create();

        $this->assertEquals('inactive', $event->status);
    }
}
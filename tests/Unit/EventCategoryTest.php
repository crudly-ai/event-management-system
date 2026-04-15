<?php

namespace Tests\Unit;

use App\Models\EventCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_eventCategory_can_be_created()
    {
        $user = User::factory()->create();
        
        $eventCategory = EventCategory::create([
            'name' => 'Test Name',
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('event_categories', [
            'name' => 'Test Name',
            'created_by' => $user->id,
        ]);
    }

    public function test_eventCategory_has_fillable_attributes()
    {
        $eventCategory = new EventCategory();
        
        $this->assertContains('name', $eventCategory->getFillable());
        $this->assertContains('description', $eventCategory->getFillable());
        $this->assertContains('status', $eventCategory->getFillable());
        $this->assertContains('created_by', $eventCategory->getFillable());
    }

    public function test_eventCategory_has_proper_casts()
    {
        $eventCategory = new EventCategory();
        $casts = $eventCategory->getCasts();
        
        $this->assertEquals('string', $casts['status']);
    }

    public function test_eventCategory_belongs_to_creator()
    {
        $user = User::factory()->create();
        $eventCategory = EventCategory::factory()->create(['created_by' => $user->id]);
        
        $this->assertInstanceOf(User::class, $eventCategory->creator);
        $this->assertEquals($user->id, $eventCategory->creator->id);
    }

    public function test_eventCategory_factory_creates_valid_eventCategory()
    {
        $eventCategory = EventCategory::factory()->create();

        $this->assertNotNull($eventCategory->name);
        $this->assertNotNull($eventCategory->created_by);
    }

    public function test_eventCategory_factory_active_state()
    {
        $eventCategory = EventCategory::factory()->active()->create();

        $this->assertEquals('active', $eventCategory->status);
    }

    public function test_eventCategory_factory_inactive_state()
    {
        $eventCategory = EventCategory::factory()->inactive()->create();

        $this->assertEquals('inactive', $eventCategory->status);
    }
}
<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use App\Models\EventCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // CRITICAL: DO NOT CHANGE THIS LINE - FIXES CSRF 419 ERRORS
        // This disables CSRF middleware while preserving auth and permission middleware
        // DO NOT MODIFY: This has been tested and works correctly
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        
        // Create permissions
        Permission::create(['name' => 'view_event']);
        Permission::create(['name' => 'create_event']);
        Permission::create(['name' => 'edit_event']);
        Permission::create(['name' => 'delete_event']);
        Permission::create(['name' => 'manage_all_event']);
        Permission::create(['name' => 'manage_own_event']);
    }

    public function test_index_requires_permission()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/events');
        
        $response->assertStatus(403);
    }

    public function test_index_returns_events_for_authorized_user()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_event');
        
        Event::factory()->count(3)->create();
        
        $response = $this->actingAs($user)->get('/events');
        
        $response->assertStatus(200);
    }

    public function test_store_creates_event_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_event');
        $eventCategory = EventCategory::factory()->create();
        
        $data = [
            'category_id' => $eventCategory->id,
            'title' => 'Test Title',
            'date' => '2024-01-01',
            'time' => '09:00',
            'location' => 'Test Location',
            'capacity' => 'Test Capacity',
            'status' => 'active',
            'description' => 'Test description',
        ];
        
        $response = $this->actingAs($user)->post('/events', $data);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            // Add key assertions here
            'created_by' => $user->id,
        ]);
    }

    public function test_store_requires_permission()
    {
        $user = User::factory()->create();
        $eventCategory = EventCategory::factory()->create();
        
        $data = [
            'category_id' => $eventCategory->id,
            'title' => 'Test Title',
            'date' => '2024-01-01',
            'time' => '09:00',
            'location' => 'Test Location',
            'capacity' => 'Test Capacity',
            'status' => 'active',
            'description' => 'Test description',
        ];
        
        $response = $this->actingAs($user)->post('/events', $data);
        
        $response->assertStatus(403);
    }

    public function test_store_validates_required_fields()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_event');
        
        $response = $this->actingAs($user)->post('/events', []);
        
        $response->assertSessionHasErrors(['title', 'location', 'capacity', 'status']);
    }

    public function test_show_returns_event_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_event');
        
        $event = Event::factory()->create();
        
        $response = $this->actingAs($user)->get("/events/{$event->id}");
        
        $response->assertStatus(200);
    }

    public function test_update_modifies_event_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('edit_event', 'manage_all_event');
        
        $event = Event::factory()->create();
        $eventCategory = EventCategory::factory()->create();
        
        $data = [
            'category_id' => $eventCategory->id,
            'title' => 'Test Title',
            'date' => '2024-01-01',
            'time' => '09:00',
            'location' => 'Test Location',
            'capacity' => 'Test Capacity',
            'status' => 'active',
            'description' => 'Test description',
        ];
        
        $response = $this->actingAs($user)->put("/events/{$event->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_update_requires_permission()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        
        $response = $this->actingAs($user)->put("/events/{$event->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_update_own_event_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['edit_event', 'manage_own_event']);
        
        $event = Event::factory()->create(['created_by' => $user->id]);
        $eventCategory = EventCategory::factory()->create();
        
        $data = [
            'category_id' => $eventCategory->id,
            'title' => 'Test Title',
            'date' => '2024-01-01',
            'time' => '09:00',
            'location' => 'Test Location',
            'capacity' => 'Test Capacity',
            'status' => 'active',
            'description' => 'Test description',
        ];
        
        $response = $this->actingAs($user)->put("/events/{$event->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_cannot_update_others_event_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['edit_event', 'manage_own_event']);
        
        $event = Event::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->put("/events/{$event->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_destroy_deletes_event()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('delete_event', 'manage_all_event');
        
        $event = Event::factory()->create();
        
        $response = $this->actingAs($user)->delete("/events/{$event->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_destroy_requires_permission()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        
        $response = $this->actingAs($user)->delete("/events/{$event->id}");
        
        $response->assertStatus(403);
    }

    public function test_destroy_own_event_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['delete_event', 'manage_own_event']);
        
        $event = Event::factory()->create(['created_by' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/events/{$event->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_cannot_delete_others_event_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['delete_event', 'manage_own_event']);
        
        $event = Event::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->delete("/events/{$event->id}");
        
        $response->assertStatus(403);
    }
}
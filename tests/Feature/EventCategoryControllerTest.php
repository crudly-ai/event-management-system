<?php

namespace Tests\Feature;

use App\Models\EventCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EventCategoryControllerTest extends TestCase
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
        Permission::create(['name' => 'view_eventcategory']);
        Permission::create(['name' => 'create_eventcategory']);
        Permission::create(['name' => 'edit_eventcategory']);
        Permission::create(['name' => 'delete_eventcategory']);
        Permission::create(['name' => 'manage_all_eventcategory']);
        Permission::create(['name' => 'manage_own_eventcategory']);
    }

    public function test_index_requires_permission()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/event-categories');
        
        $response->assertStatus(403);
    }

    public function test_index_returns_event-categories_for_authorized_user()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_eventcategory');
        
        EventCategory::factory()->count(3)->create();
        
        $response = $this->actingAs($user)->get('/event-categories');
        
        $response->assertStatus(200);
    }

    public function test_store_creates_eventCategory_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_eventcategory');
        
        $data = [
            'name' => 'Test Name',
            'description' => 'Test description',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->post('/event-categories', $data);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('event_categories', [
            // Add key assertions here
            'created_by' => $user->id,
        ]);
    }

    public function test_store_requires_permission()
    {
        $user = User::factory()->create();
        
        $data = [
            'name' => 'Test Name',
            'description' => 'Test description',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->post('/event-categories', $data);
        
        $response->assertStatus(403);
    }

    public function test_store_validates_required_fields()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_eventcategory');
        
        $response = $this->actingAs($user)->post('/event-categories', []);
        
        $response->assertSessionHasErrors(['name', 'status']);
    }

    public function test_show_returns_eventCategory_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_eventcategory');
        
        $eventCategory = EventCategory::factory()->create();
        
        $response = $this->actingAs($user)->get("/event-categories/{$eventCategory->id}");
        
        $response->assertStatus(200);
    }

    public function test_update_modifies_eventCategory_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('edit_eventcategory', 'manage_all_eventcategory');
        
        $eventCategory = EventCategory::factory()->create();
        
        $data = [
            'name' => 'Test Name',
            'description' => 'Test description',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->put("/event-categories/{$eventCategory->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_update_requires_permission()
    {
        $user = User::factory()->create();
        $eventCategory = EventCategory::factory()->create();
        
        $response = $this->actingAs($user)->put("/event-categories/{$eventCategory->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_update_own_eventCategory_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['edit_eventcategory', 'manage_own_eventcategory']);
        
        $eventCategory = EventCategory::factory()->create(['created_by' => $user->id]);
        
        $data = [
            'name' => 'Test Name',
            'description' => 'Test description',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->put("/event-categories/{$eventCategory->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_cannot_update_others_eventCategory_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['edit_eventcategory', 'manage_own_eventcategory']);
        
        $eventCategory = EventCategory::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->put("/event-categories/{$eventCategory->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_destroy_deletes_eventCategory()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('delete_eventcategory', 'manage_all_eventcategory');
        
        $eventCategory = EventCategory::factory()->create();
        
        $response = $this->actingAs($user)->delete("/event-categories/{$eventCategory->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('event_categories', ['id' => $eventCategory->id]);
    }

    public function test_destroy_requires_permission()
    {
        $user = User::factory()->create();
        $eventCategory = EventCategory::factory()->create();
        
        $response = $this->actingAs($user)->delete("/event-categories/{$eventCategory->id}");
        
        $response->assertStatus(403);
    }

    public function test_destroy_own_eventCategory_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['delete_eventcategory', 'manage_own_eventcategory']);
        
        $eventCategory = EventCategory::factory()->create(['created_by' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/event-categories/{$eventCategory->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('event_categories', ['id' => $eventCategory->id]);
    }

    public function test_cannot_delete_others_eventCategory_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['delete_eventcategory', 'manage_own_eventcategory']);
        
        $eventCategory = EventCategory::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->delete("/event-categories/{$eventCategory->id}");
        
        $response->assertStatus(403);
    }
}
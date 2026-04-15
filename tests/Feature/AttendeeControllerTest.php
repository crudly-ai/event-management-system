<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AttendeeControllerTest extends TestCase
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
        Permission::create(['name' => 'view_attendee']);
        Permission::create(['name' => 'create_attendee']);
        Permission::create(['name' => 'edit_attendee']);
        Permission::create(['name' => 'delete_attendee']);
        Permission::create(['name' => 'manage_all_attendee']);
        Permission::create(['name' => 'manage_own_attendee']);
    }

    public function test_index_requires_permission()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/attendees');
        
        $response->assertStatus(403);
    }

    public function test_index_returns_attendees_for_authorized_user()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_attendee');
        
        Attendee::factory()->count(3)->create();
        
        $response = $this->actingAs($user)->get('/attendees');
        
        $response->assertStatus(200);
    }

    public function test_store_creates_attendee_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_attendee');
        
        $data = [
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'phone' => 'Test Phone',
        ];
        
        $response = $this->actingAs($user)->post('/attendees', $data);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('attendees', [
            // Add key assertions here
            'created_by' => $user->id,
        ]);
    }

    public function test_store_requires_permission()
    {
        $user = User::factory()->create();
        
        $data = [
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'phone' => 'Test Phone',
        ];
        
        $response = $this->actingAs($user)->post('/attendees', $data);
        
        $response->assertStatus(403);
    }

    public function test_store_validates_required_fields()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_attendee');
        
        $response = $this->actingAs($user)->post('/attendees', []);
        
        $response->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    public function test_show_returns_attendee_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_attendee');
        
        $attendee = Attendee::factory()->create();
        
        $response = $this->actingAs($user)->get("/attendees/{$attendee->id}");
        
        $response->assertStatus(200);
    }

    public function test_update_modifies_attendee_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('edit_attendee', 'manage_all_attendee');
        
        $attendee = Attendee::factory()->create();
        
        $data = [
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'phone' => 'Test Phone',
        ];
        
        $response = $this->actingAs($user)->put("/attendees/{$attendee->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_update_requires_permission()
    {
        $user = User::factory()->create();
        $attendee = Attendee::factory()->create();
        
        $response = $this->actingAs($user)->put("/attendees/{$attendee->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_update_own_attendee_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['edit_attendee', 'manage_own_attendee']);
        
        $attendee = Attendee::factory()->create(['created_by' => $user->id]);
        
        $data = [
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'phone' => 'Test Phone',
        ];
        
        $response = $this->actingAs($user)->put("/attendees/{$attendee->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_cannot_update_others_attendee_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['edit_attendee', 'manage_own_attendee']);
        
        $attendee = Attendee::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->put("/attendees/{$attendee->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_destroy_deletes_attendee()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('delete_attendee', 'manage_all_attendee');
        
        $attendee = Attendee::factory()->create();
        
        $response = $this->actingAs($user)->delete("/attendees/{$attendee->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('attendees', ['id' => $attendee->id]);
    }

    public function test_destroy_requires_permission()
    {
        $user = User::factory()->create();
        $attendee = Attendee::factory()->create();
        
        $response = $this->actingAs($user)->delete("/attendees/{$attendee->id}");
        
        $response->assertStatus(403);
    }

    public function test_destroy_own_attendee_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['delete_attendee', 'manage_own_attendee']);
        
        $attendee = Attendee::factory()->create(['created_by' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/attendees/{$attendee->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('attendees', ['id' => $attendee->id]);
    }

    public function test_cannot_delete_others_attendee_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['delete_attendee', 'manage_own_attendee']);
        
        $attendee = Attendee::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->delete("/attendees/{$attendee->id}");
        
        $response->assertStatus(403);
    }
}
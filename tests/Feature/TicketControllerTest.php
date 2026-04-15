<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class TicketControllerTest extends TestCase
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
        Permission::create(['name' => 'view_ticket']);
        Permission::create(['name' => 'create_ticket']);
        Permission::create(['name' => 'edit_ticket']);
        Permission::create(['name' => 'delete_ticket']);
        Permission::create(['name' => 'manage_all_ticket']);
        Permission::create(['name' => 'manage_own_ticket']);
    }

    public function test_index_requires_permission()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/tickets');
        
        $response->assertStatus(403);
    }

    public function test_index_returns_tickets_for_authorized_user()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_ticket');
        
        Ticket::factory()->count(3)->create();
        
        $response = $this->actingAs($user)->get('/tickets');
        
        $response->assertStatus(200);
    }

    public function test_store_creates_ticket_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_ticket');
        $event = Event::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'type' => 'Test Type',
            'price' => 100.00,
        ];
        
        $response = $this->actingAs($user)->post('/tickets', $data);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            // Add key assertions here
            'created_by' => $user->id,
        ]);
    }

    public function test_store_requires_permission()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'type' => 'Test Type',
            'price' => 100.00,
        ];
        
        $response = $this->actingAs($user)->post('/tickets', $data);
        
        $response->assertStatus(403);
    }

    public function test_store_validates_required_fields()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_ticket');
        
        $response = $this->actingAs($user)->post('/tickets', []);
        
        $response->assertSessionHasErrors(['type', 'price']);
    }

    public function test_show_returns_ticket_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_ticket');
        
        $ticket = Ticket::factory()->create();
        
        $response = $this->actingAs($user)->get("/tickets/{$ticket->id}");
        
        $response->assertStatus(200);
    }

    public function test_update_modifies_ticket_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('edit_ticket', 'manage_all_ticket');
        
        $ticket = Ticket::factory()->create();
        $event = Event::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'type' => 'Test Type',
            'price' => 100.00,
        ];
        
        $response = $this->actingAs($user)->put("/tickets/{$ticket->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_update_requires_permission()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();
        
        $response = $this->actingAs($user)->put("/tickets/{$ticket->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_update_own_ticket_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['edit_ticket', 'manage_own_ticket']);
        
        $ticket = Ticket::factory()->create(['created_by' => $user->id]);
        $event = Event::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'type' => 'Test Type',
            'price' => 100.00,
        ];
        
        $response = $this->actingAs($user)->put("/tickets/{$ticket->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_cannot_update_others_ticket_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['edit_ticket', 'manage_own_ticket']);
        
        $ticket = Ticket::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->put("/tickets/{$ticket->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_destroy_deletes_ticket()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('delete_ticket', 'manage_all_ticket');
        
        $ticket = Ticket::factory()->create();
        
        $response = $this->actingAs($user)->delete("/tickets/{$ticket->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_destroy_requires_permission()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();
        
        $response = $this->actingAs($user)->delete("/tickets/{$ticket->id}");
        
        $response->assertStatus(403);
    }

    public function test_destroy_own_ticket_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['delete_ticket', 'manage_own_ticket']);
        
        $ticket = Ticket::factory()->create(['created_by' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/tickets/{$ticket->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_cannot_delete_others_ticket_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['delete_ticket', 'manage_own_ticket']);
        
        $ticket = Ticket::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->delete("/tickets/{$ticket->id}");
        
        $response->assertStatus(403);
    }
}
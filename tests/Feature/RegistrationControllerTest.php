<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\User;
use App\Models\Event;
use App\Models\Attendee;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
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
        Permission::create(['name' => 'view_registration']);
        Permission::create(['name' => 'create_registration']);
        Permission::create(['name' => 'edit_registration']);
        Permission::create(['name' => 'delete_registration']);
        Permission::create(['name' => 'manage_all_registration']);
        Permission::create(['name' => 'manage_own_registration']);
    }

    public function test_index_requires_permission()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/registrations');
        
        $response->assertStatus(403);
    }

    public function test_index_returns_registrations_for_authorized_user()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_registration');
        
        Registration::factory()->count(3)->create();
        
        $response = $this->actingAs($user)->get('/registrations');
        
        $response->assertStatus(200);
    }

    public function test_store_creates_registration_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_registration');
        $event = Event::factory()->create();
        $attendee = Attendee::factory()->create();
        $ticket = Ticket::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'attendee_id' => $attendee->id,
            'ticket_id' => $ticket->id,
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->post('/registrations', $data);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('registrations', [
            // Add key assertions here
            'created_by' => $user->id,
        ]);
    }

    public function test_store_requires_permission()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $attendee = Attendee::factory()->create();
        $ticket = Ticket::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'attendee_id' => $attendee->id,
            'ticket_id' => $ticket->id,
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->post('/registrations', $data);
        
        $response->assertStatus(403);
    }

    public function test_store_validates_required_fields()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_registration');
        
        $response = $this->actingAs($user)->post('/registrations', []);
        
        $response->assertSessionHasErrors(['status']);
    }

    public function test_show_returns_registration_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_registration');
        
        $registration = Registration::factory()->create();
        
        $response = $this->actingAs($user)->get("/registrations/{$registration->id}");
        
        $response->assertStatus(200);
    }

    public function test_update_modifies_registration_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('edit_registration', 'manage_all_registration');
        
        $registration = Registration::factory()->create();
        $event = Event::factory()->create();
        $attendee = Attendee::factory()->create();
        $ticket = Ticket::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'attendee_id' => $attendee->id,
            'ticket_id' => $ticket->id,
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->put("/registrations/{$registration->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_update_requires_permission()
    {
        $user = User::factory()->create();
        $registration = Registration::factory()->create();
        
        $response = $this->actingAs($user)->put("/registrations/{$registration->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_update_own_registration_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['edit_registration', 'manage_own_registration']);
        
        $registration = Registration::factory()->create(['created_by' => $user->id]);
        $event = Event::factory()->create();
        $attendee = Attendee::factory()->create();
        $ticket = Ticket::factory()->create();
        
        $data = [
            'event_id' => $event->id,
            'attendee_id' => $attendee->id,
            'ticket_id' => $ticket->id,
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->put("/registrations/{$registration->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_cannot_update_others_registration_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['edit_registration', 'manage_own_registration']);
        
        $registration = Registration::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->put("/registrations/{$registration->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_destroy_deletes_registration()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('delete_registration', 'manage_all_registration');
        
        $registration = Registration::factory()->create();
        
        $response = $this->actingAs($user)->delete("/registrations/{$registration->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
    }

    public function test_destroy_requires_permission()
    {
        $user = User::factory()->create();
        $registration = Registration::factory()->create();
        
        $response = $this->actingAs($user)->delete("/registrations/{$registration->id}");
        
        $response->assertStatus(403);
    }

    public function test_destroy_own_registration_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['delete_registration', 'manage_own_registration']);
        
        $registration = Registration::factory()->create(['created_by' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/registrations/{$registration->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
    }

    public function test_cannot_delete_others_registration_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['delete_registration', 'manage_own_registration']);
        
        $registration = Registration::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->delete("/registrations/{$registration->id}");
        
        $response->assertStatus(403);
    }
}
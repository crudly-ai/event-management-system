<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\User;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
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
        Permission::create(['name' => 'view_payment']);
        Permission::create(['name' => 'create_payment']);
        Permission::create(['name' => 'edit_payment']);
        Permission::create(['name' => 'delete_payment']);
        Permission::create(['name' => 'manage_all_payment']);
        Permission::create(['name' => 'manage_own_payment']);
    }

    public function test_index_requires_permission()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/payments');
        
        $response->assertStatus(403);
    }

    public function test_index_returns_payments_for_authorized_user()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_payment');
        
        Payment::factory()->count(3)->create();
        
        $response = $this->actingAs($user)->get('/payments');
        
        $response->assertStatus(200);
    }

    public function test_store_creates_payment_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_payment');
        $registration = Registration::factory()->create();
        
        $data = [
            'registration_id' => $registration->id,
            'amount' => 100.00,
            'payment_method' => 'Test Payment Method',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->post('/payments', $data);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('payments', [
            // Add key assertions here
            'created_by' => $user->id,
        ]);
    }

    public function test_store_requires_permission()
    {
        $user = User::factory()->create();
        $registration = Registration::factory()->create();
        
        $data = [
            'registration_id' => $registration->id,
            'amount' => 100.00,
            'payment_method' => 'Test Payment Method',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->post('/payments', $data);
        
        $response->assertStatus(403);
    }

    public function test_store_validates_required_fields()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('create_payment');
        
        $response = $this->actingAs($user)->post('/payments', []);
        
        $response->assertSessionHasErrors(['amount', 'payment_method', 'status']);
    }

    public function test_show_returns_payment_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_payment');
        
        $payment = Payment::factory()->create();
        
        $response = $this->actingAs($user)->get("/payments/{$payment->id}");
        
        $response->assertStatus(200);
    }

    public function test_update_modifies_payment_with_valid_data()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('edit_payment', 'manage_all_payment');
        
        $payment = Payment::factory()->create();
        $registration = Registration::factory()->create();
        
        $data = [
            'registration_id' => $registration->id,
            'amount' => 100.00,
            'payment_method' => 'Test Payment Method',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->put("/payments/{$payment->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_update_requires_permission()
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->create();
        
        $response = $this->actingAs($user)->put("/payments/{$payment->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_update_own_payment_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['edit_payment', 'manage_own_payment']);
        
        $payment = Payment::factory()->create(['created_by' => $user->id]);
        $registration = Registration::factory()->create();
        
        $data = [
            'registration_id' => $registration->id,
            'amount' => 100.00,
            'payment_method' => 'Test Payment Method',
            'status' => 'active',
        ];
        
        $response = $this->actingAs($user)->put("/payments/{$payment->id}", $data);
        
        $response->assertRedirect();
    }

    public function test_cannot_update_others_payment_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['edit_payment', 'manage_own_payment']);
        
        $payment = Payment::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->put("/payments/{$payment->id}", []);
        
        $response->assertStatus(403);
    }

    public function test_destroy_deletes_payment()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('delete_payment', 'manage_all_payment');
        
        $payment = Payment::factory()->create();
        
        $response = $this->actingAs($user)->delete("/payments/{$payment->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }

    public function test_destroy_requires_permission()
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->create();
        
        $response = $this->actingAs($user)->delete("/payments/{$payment->id}");
        
        $response->assertStatus(403);
    }

    public function test_destroy_own_payment_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $user->givePermissionTo(['delete_payment', 'manage_own_payment']);
        
        $payment = Payment::factory()->create(['created_by' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/payments/{$payment->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }

    public function test_cannot_delete_others_payment_with_manage_own_permission()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->givePermissionTo(['delete_payment', 'manage_own_payment']);
        
        $payment = Payment::factory()->create(['created_by' => $otherUser->id]);
        
        $response = $this->actingAs($user)->delete("/payments/{$payment->id}");
        
        $response->assertStatus(403);
    }
}
<?php

namespace Tests\Unit;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_can_be_created()
    {
        $user = User::factory()->create();
        
        $payment = Payment::create([
            'amount' => 100.00,
            'payment_method' => 'Test Payment Method',
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('payments', [
            'created_by' => $user->id,
        ]);
    }

    public function test_payment_has_fillable_attributes()
    {
        $payment = new Payment();
        
        $this->assertContains('registration_id', $payment->getFillable());
        $this->assertContains('amount', $payment->getFillable());
        $this->assertContains('payment_method', $payment->getFillable());
        $this->assertContains('status', $payment->getFillable());
        $this->assertContains('created_by', $payment->getFillable());
    }

    public function test_payment_has_proper_casts()
    {
        $payment = new Payment();
        $casts = $payment->getCasts();
        
        $this->assertEquals('decimal:2', $casts['amount']);
        $this->assertEquals('string', $casts['status']);
    }

    public function test_payment_belongs_to_registration()
    {
        $registration = Registration::factory()->create();
        $payment = Payment::factory()->create(['registration_id' => $registration->id]);
        
        $this->assertInstanceOf(Registration::class, $payment->registration);
        $this->assertEquals($registration->id, $payment->registration->id);
    }

    public function test_payment_belongs_to_creator()
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->create(['created_by' => $user->id]);
        
        $this->assertInstanceOf(User::class, $payment->creator);
        $this->assertEquals($user->id, $payment->creator->id);
    }

    public function test_payment_factory_creates_valid_payment()
    {
        $payment = Payment::factory()->create();

        $this->assertNotNull($payment->payment_method);
        $this->assertNotNull($payment->created_by);
    }

    public function test_payment_factory_active_state()
    {
        $payment = Payment::factory()->active()->create();

        $this->assertEquals('active', $payment->status);
    }

    public function test_payment_factory_inactive_state()
    {
        $payment = Payment::factory()->inactive()->create();

        $this->assertEquals('inactive', $payment->status);
    }
}
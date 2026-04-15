<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            ['registration_id' => '1', 'amount' => 25.99, 'payment_method' => 'Sample payment_method 1', 'status' => 'active'],
            ['registration_id' => '2', 'amount' => 51.98, 'payment_method' => 'Sample payment_method 2', 'status' => 'active'],
            ['registration_id' => '3', 'amount' => 77.97, 'payment_method' => 'Sample payment_method 3', 'status' => 'active'],

        ];
        
        foreach ($payments as $payment) {
            Payment::firstOrCreate(['registration_id' => $payment['registration_id']], array_merge($payment, ['created_by' => 1]));
        }
    }
}
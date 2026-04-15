<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'type' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 100, 10000),
            'created_by' => User::factory(),
        ];
    }
}
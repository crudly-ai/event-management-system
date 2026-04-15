<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'category_id' => EventCategory::factory(),
            'title' => $this->faker->jobTitle(),
            'date' => $this->faker->date(),
            'time' => $this->faker->time(),
            'location' => $this->faker->words(3, true),
            'capacity' => $this->faker->city(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'description' => $this->faker->paragraph(),
            'created_by' => User::factory(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
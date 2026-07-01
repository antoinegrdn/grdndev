<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'user_id'      => User::factory(),
            'title'        => fake()->sentence(4),
            'type'         => fake()->randomElement(['adulte', 'enfant']),
            'status'       => 'pending',
            'priority'     => fake()->randomElement(['low', 'medium', 'high']),
            'points'       => 0,
            'is_daily'     => false,
            'is_recurring' => false,
        ];
    }
}

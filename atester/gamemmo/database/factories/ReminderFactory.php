<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReminderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'user_id'      => User::factory(),
            'title'        => fake()->sentence(3),
            'type'         => fake()->randomElement(['facture', 'rdv', 'devoir', 'document', 'autre']),
            'remind_at'    => fake()->dateTimeBetween('now', '+1 month'),
            'is_done'      => false,
        ];
    }
}

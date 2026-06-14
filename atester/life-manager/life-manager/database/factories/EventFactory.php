<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'user_id'      => User::factory(),
            'title'        => fake()->sentence(3),
            'category'     => fake()->randomElement(['rdv_medical', 'ecole', 'sport', 'sortie', 'anniversaire', 'vacances', 'travail', 'maison', 'autre']),
            'start_at'     => fake()->dateTimeBetween('now', '+1 month'),
            'all_day'      => false,
            'color'        => '#3b82f6',
        ];
    }
}

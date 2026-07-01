<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'user_id'      => User::factory(),
            'name'         => fake()->words(2, true),
            'category'     => fake()->randomElement(['pharmacie', 'frigo', 'congelateur', 'placard', 'cave', 'garage', 'autre']),
            'quantity'     => fake()->numberBetween(1, 10),
        ];
    }
}

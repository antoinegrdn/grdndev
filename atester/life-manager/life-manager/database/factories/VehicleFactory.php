<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'user_id'      => User::factory(),
            'name'         => fake()->randomElement(['Ma Clio', 'La Golf', 'Mon SUV', 'La Twingo']),
            'type'         => 'voiture',
            'brand'        => fake()->randomElement(['Renault', 'Peugeot', 'Volkswagen', 'Toyota']),
            'year'         => fake()->numberBetween(2000, 2023),
        ];
    }
}

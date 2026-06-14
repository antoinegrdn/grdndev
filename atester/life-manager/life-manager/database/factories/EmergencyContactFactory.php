<?php

namespace Database\Factories;

use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmergencyContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'name'         => fake()->name(),
            'phone'        => fake()->phoneNumber(),
            'relationship' => fake()->randomElement(['parent', 'ami', 'voisin', 'médecin']),
            'is_emergency' => false,
        ];
    }
}

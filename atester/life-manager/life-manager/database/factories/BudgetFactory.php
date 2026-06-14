<?php

namespace Database\Factories;

use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'category'     => fake()->randomElement(['courses', 'loyer', 'sante', 'transport', 'loisirs', 'ecole', 'autre']),
            'amount'       => fake()->randomFloat(2, 50, 2000),
        ];
    }
}

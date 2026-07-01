<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'paid_by'      => User::factory(),
            'title'        => fake()->words(3, true),
            'amount'       => fake()->randomFloat(2, 5, 500),
            'category'     => fake()->randomElement(['courses', 'loyer', 'sante', 'transport', 'loisirs', 'ecole', 'autre']),
            'date'         => fake()->date(),
        ];
    }
}

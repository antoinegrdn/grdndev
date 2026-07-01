<?php

namespace Database\Factories;

use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;

class MealPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'week_start'   => now()->startOfWeek()->format('Y-m-d'),
            'day_of_week'  => fake()->numberBetween(0, 6),
            'meal_type'    => fake()->randomElement(['breakfast', 'lunch', 'dinner']),
            'title'        => fake()->randomElement(['Pasta', 'Poulet rôti', 'Salade', 'Soupe', 'Pizza']),
        ];
    }
}

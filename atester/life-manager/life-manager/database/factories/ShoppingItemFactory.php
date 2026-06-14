<?php

namespace Database\Factories;

use App\Models\ShoppingList;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShoppingItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shopping_list_id' => ShoppingList::factory(),
            'name'             => fake()->randomElement(['Lait', 'Pain', 'Oeufs', 'Beurre', 'Fromage']),
            'quantity'         => 1,
            'is_checked'       => false,
            'is_recurring'     => false,
        ];
    }
}

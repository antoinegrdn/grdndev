<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RewardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id'    => Household::factory(),
            'created_by'      => User::factory(),
            'title'           => fake()->randomElement(['Cinéma', 'Glace', 'Jeu vidéo', 'Sortie parc']),
            'icon'            => '🎁',
            'points_required' => fake()->numberBetween(10, 100),
            'is_active'       => true,
        ];
    }
}

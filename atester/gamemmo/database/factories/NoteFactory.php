<?php

namespace Database\Factories;

use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'user_id'      => User::factory(),
            'title'        => fake()->sentence(3),
            'content'      => fake()->paragraph(),
            'color'        => '#fef9c3',
            'is_pinned'    => false,
        ];
    }
}

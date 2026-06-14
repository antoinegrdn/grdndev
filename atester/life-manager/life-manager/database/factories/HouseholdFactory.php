<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class HouseholdFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->lastName() . ' Family',
            'invite_code' => strtoupper(Str::random(8)),
            'owner_id'    => User::factory(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RewardClaimFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reward_id' => Reward::factory(),
            'user_id'   => User::factory(),
            'status'    => 'pending',
        ];
    }
}

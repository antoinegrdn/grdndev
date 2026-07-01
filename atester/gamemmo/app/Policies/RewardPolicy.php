<?php

namespace App\Policies;

use App\Models\Reward;
use App\Models\User;

class RewardPolicy
{
    public function parentAction(User $user): bool
    {
        return $user->isParentInHousehold($user->currentHousehold());
    }

    public function manage(User $user, Reward $reward): bool
    {
        return $user->currentHousehold()?->id === $reward->household_id;
    }
}

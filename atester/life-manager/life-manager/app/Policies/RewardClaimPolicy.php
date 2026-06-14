<?php

namespace App\Policies;

use App\Models\RewardClaim;
use App\Models\User;

class RewardClaimPolicy
{
    public function parentAction(User $user): bool
    {
        return $user->isParentInHousehold($user->currentHousehold());
    }

    public function manage(User $user, RewardClaim $claim): bool
    {
        return $user->currentHousehold()?->id === $claim->reward->household_id;
    }
}

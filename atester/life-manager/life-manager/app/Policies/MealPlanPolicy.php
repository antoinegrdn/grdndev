<?php

namespace App\Policies;

use App\Models\MealPlan;
use App\Models\User;

class MealPlanPolicy
{
    public function manage(User $user, MealPlan $meal): bool
    {
        return $user->currentHousehold()?->id === $meal->household_id;
    }
}

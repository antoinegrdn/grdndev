<?php

namespace App\Policies;

use App\Models\SchoolProfile;
use App\Models\User;

class SchoolProfilePolicy
{
    public function manage(User $user, SchoolProfile $profile): bool
    {
        return $user->currentHousehold()?->id === $profile->household_id;
    }
}

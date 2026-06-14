<?php

namespace App\Policies;

use App\Models\EmergencyContact;
use App\Models\User;

class EmergencyContactPolicy
{
    public function manage(User $user, EmergencyContact $contact): bool
    {
        return $user->currentHousehold()?->id === $contact->household_id;
    }
}

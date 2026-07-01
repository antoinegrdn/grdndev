<?php

namespace App\Policies;

use App\Models\HealthVaccination;
use App\Models\User;

class HealthVaccinationPolicy
{
    public function manage(User $user, HealthVaccination $vaccination): bool
    {
        return $user->currentHousehold()?->id === $vaccination->record->household_id;
    }
}

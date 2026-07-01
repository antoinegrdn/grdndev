<?php

namespace App\Policies;

use App\Models\HealthDoctor;
use App\Models\User;

class HealthDoctorPolicy
{
    public function manage(User $user, HealthDoctor $doctor): bool
    {
        return $user->currentHousehold()?->id === $doctor->household_id;
    }
}

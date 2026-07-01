<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;

class VehiclePolicy
{
    public function manage(User $user, Vehicle $vehicle): bool
    {
        return $user->currentHousehold()?->id === $vehicle->household_id;
    }
}

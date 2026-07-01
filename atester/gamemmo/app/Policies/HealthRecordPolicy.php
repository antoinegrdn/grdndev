<?php

namespace App\Policies;

use App\Models\HealthRecord;
use App\Models\User;

class HealthRecordPolicy
{
    public function manage(User $user, HealthRecord $record): bool
    {
        return $user->currentHousehold()?->id === $record->household_id;
    }
}

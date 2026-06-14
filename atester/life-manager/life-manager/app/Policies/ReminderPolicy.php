<?php

namespace App\Policies;

use App\Models\Reminder;
use App\Models\User;

class ReminderPolicy
{
    public function manage(User $user, Reminder $reminder): bool
    {
        return $user->currentHousehold()?->id === $reminder->household_id;
    }
}

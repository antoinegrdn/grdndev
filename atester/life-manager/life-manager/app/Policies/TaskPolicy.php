<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function manage(User $user, Task $task): bool
    {
        return $user->currentHousehold()?->id === $task->household_id;
    }
}

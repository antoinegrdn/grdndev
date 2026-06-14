<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function manage(User $user, Expense $expense): bool
    {
        return $user->currentHousehold()?->id === $expense->household_id;
    }
}

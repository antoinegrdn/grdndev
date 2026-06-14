<?php

namespace App\Policies;

use App\Models\ShoppingItem;
use App\Models\User;

class ShoppingItemPolicy
{
    public function manage(User $user, ShoppingItem $item): bool
    {
        return $user->currentHousehold()?->id === $item->list->household_id;
    }
}

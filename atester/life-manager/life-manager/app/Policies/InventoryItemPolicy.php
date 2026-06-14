<?php

namespace App\Policies;

use App\Models\InventoryItem;
use App\Models\User;

class InventoryItemPolicy
{
    public function manage(User $user, InventoryItem $item): bool
    {
        return $user->currentHousehold()?->id === $item->household_id;
    }
}

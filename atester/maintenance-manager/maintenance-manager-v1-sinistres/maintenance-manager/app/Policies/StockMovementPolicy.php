<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StockMovement;

class StockMovementPolicy
{
    public function viewAny(User $u): bool { return true; }
    public function view(User $u, StockMovement $m): bool { return true; }
    public function create(User $u): bool { return true; }
    public function update(User $u, StockMovement $m): bool { return true; }
    public function delete(User $u, StockMovement $m): bool { return true; }
}

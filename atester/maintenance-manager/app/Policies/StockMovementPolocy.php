<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StockMovement;

class StockMovementPolicy
{
    public function viewAny(User $u): bool { return (bool)$u->organization_id; }
    public function view(User $u, StockMovement $m): bool { return $u->organization_id === $m->organization_id; }
    public function create(User $u): bool { return $u->isTech(); }
}

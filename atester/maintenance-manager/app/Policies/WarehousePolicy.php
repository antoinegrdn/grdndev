<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Warehouse;

class WarehousePolicy
{
    public function viewAny(User $u): bool { return (bool)$u->organization_id; }
    public function view(User $u, Warehouse $w): bool { return $u->organization_id === $w->organization_id; }
    public function create(User $u): bool { return $u->isManager(); }
    public function update(User $u, Warehouse $w): bool { return $u->isManager() && $this->view($u,$w); }
    public function delete(User $u, Warehouse $w): bool { return $u->isAdmin() && $this->view($u,$w); }
}

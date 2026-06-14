<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Item;

class ItemPolicy
{
    public function viewAny(User $u): bool { return (bool)$u->organization_id; }
    public function view(User $u, Item $i): bool { return $u->organization_id === $i->organization_id; }
    public function create(User $u): bool { return $u->isManager(); }
    public function update(User $u, Item $i): bool { return $u->isManager() && $this->view($u,$i); }
    public function delete(User $u, Item $i): bool { return $u->isAdmin() && $this->view($u,$i); }
}

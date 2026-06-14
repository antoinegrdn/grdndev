<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Meter;

class MeterPolicy
{
    public function viewAny(User $u): bool { return (bool)$u->organization_id; }
    public function view(User $u, Meter $m): bool { return $u->organization_id === $m->organization_id; }
    public function create(User $u): bool { return $u->isManager(); }
    public function update(User $u, Meter $m): bool { return $u->isManager() && $this->view($u,$m); }
    public function delete(User $u, Meter $m): bool { return $u->isAdmin() && $this->view($u,$m); }
}

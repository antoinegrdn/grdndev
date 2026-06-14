<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MeterReading;

class MeterReadingPolicy
{
    public function viewAny(User $u): bool { return (bool)$u->organization_id; }
    public function view(User $u, MeterReading $r): bool { return $u->organization_id === $r->organization_id; }
    public function create(User $u): bool { return $u->isTech(); }
    public function delete(User $u, MeterReading $r): bool { return $u->isManager() && $this->view($u,$r); }
}

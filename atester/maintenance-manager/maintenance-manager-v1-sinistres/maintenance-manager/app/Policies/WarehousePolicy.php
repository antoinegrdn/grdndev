<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Warehouse;

class WarehousePolicy
{
    public function viewAny(User $u): bool
    {
        return true;
    }

    public function view(User $u, Warehouse $w): bool
    {
        return true;
    }

    public function create(User $u): bool
    {
        return true;
    }

    public function update(User $u, Warehouse $w): bool
    {
        return true;
    }

    public function delete(User $u, Warehouse $w): bool
    {
        return true;
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Item;

class ItemPolicy
{
    public function viewAny(User $u): bool { return true; }
    public function view(User $u, Item $i): bool { return true; }
    public function create(User $u): bool { return true; }
    public function update(User $u, Item $i): bool { return true; }
    public function delete(User $u, Item $i): bool { return true; }
}

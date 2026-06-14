<?php

namespace App\Policies;

use App\Models\Equipment;
use App\Models\User;

class EquipmentPolicy
{
    public function viewAny(User $user): bool { return $user->isOwnerOrAdmin(); }

    public function view(User $user, Equipment $equipment): bool
    {
        return $user->organization_id === $equipment->organization_id;
    }

    public function create(User $user): bool { return $user->isOwnerOrAdmin(); }

    public function update(User $user, Equipment $equipment): bool
    {
        return $user->organization_id === $equipment->organization_id && $user->isOwnerOrAdmin();
    }

    public function delete(User $user, Equipment $equipment): bool
    {
        return $user->organization_id === $equipment->organization_id && $user->isOwner();
    }
}

<?php

namespace App\Policies;

use App\Models\MeterReading;
use App\Models\User;

class MeterReadingPolicy
{
    // Liste/lecture : tous les rôles connectés (dans ta structure)
    public function viewAny(User $user): bool
    {
        return (bool) $user->organization_id;
    }

    public function view(User $user, MeterReading $reading): bool
    {
        return (bool) $user->organization_id;
    }

    // Création : maintenance + admin
    public function create(User $user): bool
    {
        return $user->isMaintenance(); // maintenance + admin + platform
    }

    // Update/Delete : si tu veux plus tard, on pourra affiner
    public function update(User $user, MeterReading $reading): bool
    {
        return $user->isMaintenance();
    }

    public function delete(User $user, MeterReading $reading): bool
    {
        return $user->isAdmin();
    }
}

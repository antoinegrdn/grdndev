<?php

namespace App\Policies;

use App\Models\Intervention;
use App\Models\User;

class InterventionPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // All roles see interventions (filtered by role in controller)
    }

    public function view(User $user, Intervention $intervention): bool
    {
        if ($user->organization_id !== $intervention->organization_id) {
            return false;
        }
        if ($user->isTechnician()) {
            return $user->id === $intervention->technician_id;
        }
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isOwnerOrAdmin();
    }

    public function update(User $user, Intervention $intervention): bool
    {
        if ($user->organization_id !== $intervention->organization_id) return false;
        if ($user->isOwnerOrAdmin()) return true;
        // Technician can update their own intervention (status, report, photos)
        return $user->isTechnician() && $user->id === $intervention->technician_id;
    }

    public function delete(User $user, Intervention $intervention): bool
    {
        return $user->organization_id === $intervention->organization_id && $user->isOwner();
    }

    public function uploadPhotos(User $user, Intervention $intervention): bool
    {
        if ($user->organization_id !== $intervention->organization_id) return false;
        if ($user->isOwnerOrAdmin()) return true;
        return $user->isTechnician() && $user->id === $intervention->technician_id;
    }
}

<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwnerOrAdmin();
    }

    public function view(User $user, Client $client): bool
    {
        return $user->organization_id === $client->organization_id && $user->isOwnerOrAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isOwnerOrAdmin();
    }

    public function update(User $user, Client $client): bool
    {
        return $user->organization_id === $client->organization_id && $user->isOwnerOrAdmin();
    }

    public function delete(User $user, Client $client): bool
    {
        return $user->organization_id === $client->organization_id && $user->isOwner();
    }
}

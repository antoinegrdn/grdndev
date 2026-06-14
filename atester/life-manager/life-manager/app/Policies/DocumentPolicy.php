<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function manage(User $user, Document $document): bool
    {
        return $user->currentHousehold()?->id === $document->household_id;
    }
}

<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function manage(User $user, Note $note): bool
    {
        return $user->currentHousehold()?->id === $note->household_id;
    }
}

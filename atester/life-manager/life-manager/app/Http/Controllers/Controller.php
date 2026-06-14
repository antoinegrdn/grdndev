<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use AuthorizesRequests;

    protected function household(): ?\App\Models\Household
    {
        return auth()->user()?->currentHousehold();
    }
}

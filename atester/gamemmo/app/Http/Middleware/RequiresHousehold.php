<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequiresHousehold
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->user()?->currentHousehold()) {
            return redirect()->route('household.create');
        }

        return $next($request);
    }
}

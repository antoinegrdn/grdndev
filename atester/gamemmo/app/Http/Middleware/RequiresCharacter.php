<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequiresCharacter
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !auth()->user()->character) {
            return redirect()->route('character.create');
        }
        return $next($request);
    }
}

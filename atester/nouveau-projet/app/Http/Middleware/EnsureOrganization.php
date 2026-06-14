<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganization
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->organization_id) {
            return redirect()->route('login')
                             ->withErrors(['email' => 'Votre compte n\'est associé à aucune organisation.']);
        }

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')
                             ->withErrors(['email' => 'Votre compte a été désactivé.']);
        }

        // Share organization globally
        view()->share('currentOrg', $user->organization);
        view()->share('currentUser', $user);

        return $next($request);
    }
}

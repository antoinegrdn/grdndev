<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionLimits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_subscribed && $request->isMethod('post') && $request->routeIs('properties.store')) {
            if ($user->properties()->count() >= 1) {
                return redirect()
                    ->route('properties.index')
                    ->with('error', 'Compte gratuit limite a 1 bien. Activez l abonnement pour ajouter plus de biens.');
            }
        }

        return $next($request);
    }
}

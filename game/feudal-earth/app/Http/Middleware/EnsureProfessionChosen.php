<?php

namespace App\Http\Middleware;

use App\Models\Character;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfessionChosen
{
    public function handle(Request $request, Closure $next)
    {
        $userId = Auth::id();
        if (!$userId) {
            return $next($request);
        }

        $character = Character::where('user_id', $userId)->first();

        // Si pas de personnage OU pas de profession choisie => onboarding
        if (!$character || !$character->profession_id) {
            // Évite boucle infinie si déjà sur la page de choix
            if (!$request->routeIs('onboarding.profession.*')) {
                return redirect()->route('onboarding.profession.create');
            }
        }

        return $next($request);
    }
}

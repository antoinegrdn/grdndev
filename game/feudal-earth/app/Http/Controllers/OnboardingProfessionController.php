<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Profession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingProfessionController extends Controller
{
    public function create()
    {
        $userId = Auth::id();

        $character = Character::where('user_id', $userId)->with('profession')->first();

        // Si déjà choisi => verrouillé => retour au jeu
        if ($character && $character->profession_id) {
            return redirect()->route('game.map');
        }

        $professions = Profession::query()->orderBy('id')->get(['id','key','name']);

        return view('onboarding.profession', [
            'professions' => $professions,
        ]);
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        $character = Character::where('user_id', $userId)->first();

        // Si déjà choisi => verrouillé
        if ($character && $character->profession_id) {
            return redirect()->route('game.map');
        }

        $validated = $request->validate([
            'profession_id' => ['required','integer','exists:professions,id'],
        ]);

        // Crée le personnage si n’existe pas
        if (!$character) {
            $character = new Character();
            $character->user_id = $userId;
            $character->level = 1;
            $character->xp = 0;
        }

        // On verrouille en enregistrant une seule fois
        $character->profession_id = (int)$validated['profession_id'];
        $character->save();

        return redirect()->route('game.map')->with('success', 'Profession choisie. Elle est verrouillée pour la partie.');
    }
}

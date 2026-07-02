<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function create()
    {
        if (auth()->user()->character) {
            return redirect()->route('dashboard');
        }
        return view('character.create', ['roles' => Character::$roles]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'hero_name' => 'required|string|min:2|max:30',
            'role'      => 'required|in:' . implode(',', array_keys(Character::$roles)),
        ]);

        if (auth()->user()->character) {
            return redirect()->route('dashboard');
        }

        $roleData = Character::$roles[$request->role];

        auth()->user()->character()->create([
            'hero_name'    => $request->hero_name,
            'role'         => $request->role,
            'level'        => 1,
            'xp'           => 0,
            'xp_next_level'=> 100,
            'hp'           => $roleData['hp_max'],
            'hp_max'       => $roleData['hp_max'],
            'mana'         => $roleData['mana_max'],
            'mana_max'     => $roleData['mana_max'],
            ...$roleData['stats'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Bienvenue, ' . $request->hero_name . ' ! Votre épopée commence !');
    }
}

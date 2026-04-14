<?php

namespace App\Http\Controllers;

use App\Models\Household;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HouseholdController extends Controller
{
    public function create()
    {
        return view('household.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $household = Household::create([
            'name'        => $data['name'],
            'invite_code' => strtoupper(Str::random(8)),
            'owner_id'    => auth()->id(),
        ]);

        $household->members()->attach(auth()->id(), [
            'role'  => 'parent',
            'color' => '#3b82f6',
        ]);

        return redirect()->route('dashboard')->with('success', 'Foyer créé avec succès !');
    }

    public function join()
    {
        return view('household.join');
    }

    public function joinStore(Request $request)
    {
        $data = $request->validate([
            'invite_code' => 'required|string',
        ]);

        $household = Household::where('invite_code', strtoupper($data['invite_code']))->firstOrFail();

        if ($household->members()->where('user_id', auth()->id())->exists()) {
            return back()->withErrors(['invite_code' => 'Vous êtes déjà membre de ce foyer.']);
        }

        $household->members()->attach(auth()->id(), [
            'role'  => 'guest',
            'color' => '#8b5cf6',
        ]);

        return redirect()->route('dashboard')->with('success', 'Vous avez rejoint le foyer !');
    }

    public function settings()
    {
        $household = auth()->user()->currentHousehold();
        if (!$household) return redirect()->route('household.create');

        return view('household.settings', compact('household'));
    }

    public function updateMember(Request $request, $userId)
    {
        $household = auth()->user()->currentHousehold();
        $data = $request->validate([
            'role'  => 'required|in:parent,child,guest',
            'color' => 'required|string|max:7',
        ]);

        $household->members()->updateExistingPivot($userId, $data);

        return back()->with('success', 'Membre mis à jour.');
    }

    public function removeMember($userId)
    {
        $household = auth()->user()->currentHousehold();
        if ($household->owner_id !== auth()->id()) {
            return back()->withErrors(['error' => 'Action non autorisée.']);
        }

        $household->members()->detach($userId);

        return back()->with('success', 'Membre retiré du foyer.');
    }
}

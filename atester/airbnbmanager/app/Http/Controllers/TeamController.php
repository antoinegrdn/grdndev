<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class TeamController extends Controller
{
    public function index()
    {
        $staff = User::where('role', 'staff')->orderBy('name')->paginate(10);
        return view('team.index', compact('staff'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
        ]);

        User::create($data + [
            'role' => 'staff',
            'is_subscribed' => true,
        ]);

        return redirect()->route('team.index')->with('success', 'Membre staff ajoute.');
    }

    public function destroy(User $user)
    {
        abort_unless(Auth::user()->role === 'admin', 403);
        abort_if($user->id === Auth::id(), 422);
        abort_unless($user->role === 'staff', 403);

        $user->delete();

        return redirect()->route('team.index')->with('success', 'Membre staff supprime.');
    }
}

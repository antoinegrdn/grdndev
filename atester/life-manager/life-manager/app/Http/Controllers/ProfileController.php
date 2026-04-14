<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'timezone'     => 'nullable|timezone',
            'avatar_color' => 'nullable|string|max:7',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['timezone'])) {
            $user->timezone = $data['timezone'];
        }
        if (!empty($data['avatar_color'])) {
            $user->avatar_color = $data['avatar_color'];
        }
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }

        $user->save();

        return back()->with('success', 'Profil mis à jour !');
    }
}

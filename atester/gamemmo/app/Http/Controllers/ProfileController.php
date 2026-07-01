<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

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

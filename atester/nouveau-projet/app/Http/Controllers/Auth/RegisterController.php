<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'company_name' => ['required', 'string', 'max:255'],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Votre nom est requis.',
            'email.required' => 'L\'adresse email est requise.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.required' => 'Le mot de passe est requis.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'company_name.required' => 'Le nom de votre entreprise est requis.',
            'terms.accepted' => 'Vous devez accepter les conditions d\'utilisation.',
        ]);

        $organization = Organization::create([
            'name' => $request->company_name,
            'slug' => Organization::generateSlug($request->company_name),
            'email' => $request->email,
            'plan' => 'solo',
            'plan_status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);

        $user = User::create([
            'organization_id' => $organization->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'owner',
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('onboarding.index')
                         ->with('success', 'Bienvenue sur MAINTFLOW ! Commençons par configurer votre espace.');
    }
}

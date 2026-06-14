<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct(private SubscriptionService $subscriptionService) {}

    public function index()
    {
        $user = Auth::user();
        $org = $user->organization;
        $plans = $this->subscriptionService->getAllPlans();
        $trialDays = $this->subscriptionService->getRemainingTrialDays($org);

        $technicians = $org->users()->where('role', '!=', 'owner')->get();

        return view('settings.index', compact('user', 'org', 'plans', 'trialDays', 'technicians'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        if ($request->hasFile('avatar')) {
            $request->validate(['avatar' => ['image', 'mimes:jpeg,jpg,png', 'max:2048']]);
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe modifié avec succès.');
    }

    public function updateOrganization(Request $request)
    {
        $this->authorize('update', Auth::user()->organization);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:10'],
            'siret' => ['nullable', 'string', 'max:14'],
            'website' => ['nullable', 'url'],
        ]);

        if ($request->hasFile('logo')) {
            $request->validate(['logo' => ['image', 'mimes:jpeg,jpg,png,svg', 'max:2048']]);
            $org = Auth::user()->organization;
            if ($org->logo) Storage::disk('public')->delete($org->logo);
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Auth::user()->organization->update($validated);

        return back()->with('success', 'Organisation mise à jour.');
    }

    // Invite / manage technician
    public function storeTechnician(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->isOwnerOrAdmin(), 403);

        if (!$this->subscriptionService->canAddTechnician($user->organization)) {
            return back()->with('error', 'Vous avez atteint la limite de techniciens de votre plan.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'role' => ['required', 'in:admin,technician'],
            'password' => ['required', 'min:8'],
        ]);

        User::create(array_merge($validated, [
            'organization_id' => $user->organization_id,
            'password' => Hash::make($validated['password']),
            'onboarding_completed' => true,
        ]));

        return back()->with('success', 'Membre de l\'équipe ajouté avec succès.');
    }

    public function destroyTechnician(User $member)
    {
        $user = Auth::user();
        abort_unless($user->isOwner() && $member->organization_id === $user->organization_id, 403);
        abort_if($member->id === $user->id, 422, 'Vous ne pouvez pas supprimer votre propre compte.');

        $member->update(['is_active' => false]);

        return back()->with('success', 'Membre désactivé avec succès.');
    }
}

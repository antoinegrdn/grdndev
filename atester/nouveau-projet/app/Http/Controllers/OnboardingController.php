<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function index()
    {
        if (Auth::user()->onboarding_completed) {
            return redirect()->route('dashboard');
        }
        return view('onboarding.index');
    }

    public function complete(Request $request)
    {
        $request->validate([
            'company_phone' => ['nullable', 'string', 'max:20'],
            'company_address' => ['nullable', 'string', 'max:255'],
            'company_city' => ['nullable', 'string', 'max:100'],
            'activity_type' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $org = $user->organization;

        $org->update([
            'phone' => $request->company_phone,
            'address' => $request->company_address,
            'city' => $request->company_city,
            'settings' => array_merge($org->settings ?? [], [
                'activity_type' => $request->activity_type,
            ]),
        ]);

        $user->update(['onboarding_completed' => true]);

        return redirect()->route('dashboard')
                         ->with('success', 'Configuration terminée ! Bienvenue sur MAINTFLOW.');
    }
}

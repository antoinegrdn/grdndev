<?php

namespace App\Http\Controllers;

use App\Mail\InvitationMail;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function create(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $invitations = Invitation::where('organization_id', auth()->user()->organization_id)
            ->with('inviter')
            ->latest()
            ->get();
        return view('invitations.create', compact('invitations'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $request->validate(['email' => ['required', 'email', 'max:255']]);

        $email = $request->email;
        $orgId = auth()->user()->organization_id;

        if (User::where('email', $email)->where('organization_id', $orgId)->exists()) {
            return back()->withErrors(['email' => 'Cet utilisateur fait déjà partie de votre structure.']);
        }

        // Invalide les invitations précédentes non utilisées pour cet email
        Invitation::where('organization_id', $orgId)
            ->where('email', $email)
            ->whereNull('used_at')
            ->delete();

        $invitation = Invitation::create([
            'organization_id' => $orgId,
            'invited_by'      => auth()->id(),
            'email'           => $email,
            'token'           => Str::random(64),
            'expires_at'      => now()->addDays(7),
        ]);

        Mail::to($email)->send(new InvitationMail($invitation));

        return back()->with('success', "Invitation envoyée à {$email}.");
    }

    public function accept(string $token): View|RedirectResponse
    {
        $invitation = Invitation::where('token', $token)->with('organization')->firstOrFail();

        if (! $invitation->isValid()) {
            return redirect()->route('login')->withErrors(['email' => 'Ce lien d\'invitation a expiré ou a déjà été utilisé.']);
        }

        return view('invitations.accept', compact('invitation'));
    }

    public function register(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::where('token', $token)->with('organization')->firstOrFail();

        if (! $invitation->isValid()) {
            return redirect()->route('login')->withErrors(['email' => 'Ce lien d\'invitation a expiré ou a déjà été utilisé.']);
        }

        $request->validate([
            'name'     => ['required', 'string', 'max:140'],
            'phone'    => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'organization_id' => $invitation->organization_id,
            'role'            => 'maintenance',
            'name'            => $request->name,
            'phone'           => $request->phone,
            'email'           => $invitation->email,
            'password'        => Hash::make($request->password),
        ]);

        $invitation->update(['used_at' => now()]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}

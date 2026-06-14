<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index()
    {
        $org = Auth::user()->organization;

        $reminders = Reminder::where('organization_id', $org->id)
            ->pending()
            ->with(['client', 'intervention', 'user'])
            ->orderBy('remind_at')
            ->paginate(15);

        return view('reminders.index', compact('reminders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'remind_at' => ['required', 'date', 'after:now'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'intervention_id' => ['nullable', 'exists:interventions,id'],
            'send_email' => ['boolean'],
        ]);

        Reminder::create(array_merge($validated, [
            'organization_id' => Auth::user()->organization_id,
            'user_id' => Auth::id(),
            'type' => 'manual',
        ]));

        return back()->with('success', 'Rappel créé avec succès.');
    }

    public function dismiss(Reminder $reminder)
    {
        abort_unless($reminder->organization_id === Auth::user()->organization_id, 403);

        $reminder->update(['is_dismissed' => true]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Rappel ignoré.');
    }

    public function destroy(Reminder $reminder)
    {
        abort_unless($reminder->organization_id === Auth::user()->organization_id, 403);
        $reminder->delete();
        return back()->with('success', 'Rappel supprimé.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    private function household()
    {
        return auth()->user()->currentHousehold();
    }

    public function index()
    {
        $household = $this->household();

        $upcoming = $household->reminders()
            ->where('is_done', false)
            ->orderBy('remind_at')
            ->get();

        $done = $household->reminders()
            ->where('is_done', true)
            ->orderBy('remind_at', 'desc')
            ->limit(20)
            ->get();

        return view('reminders.index', compact('upcoming', 'done', 'household'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:facture,rdv,devoir,document,autre',
            'remind_at'   => 'required|date',
        ]);

        $data['household_id'] = $this->household()->id;
        $data['user_id']      = auth()->id();

        Reminder::create($data);

        return back()->with('success', 'Rappel créé !');
    }

    public function toggle(Reminder $reminder)
    {
        abort_if($reminder->household_id !== $this->household()->id, 403);
        $reminder->update(['is_done' => !$reminder->is_done]);

        return back();
    }

    public function destroy(Reminder $reminder)
    {
        abort_if($reminder->household_id !== $this->household()->id, 403);
        $reminder->delete();

        return back()->with('success', 'Rappel supprimé.');
    }
}

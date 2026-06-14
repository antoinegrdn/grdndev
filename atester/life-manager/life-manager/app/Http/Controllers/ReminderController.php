<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reminder\StoreReminderRequest;
use App\Models\Reminder;

class ReminderController extends Controller
{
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

    public function store(StoreReminderRequest $request)
    {
        $data = $request->validated();

        $data['household_id'] = $this->household()->id;
        $data['user_id']      = auth()->id();

        Reminder::create($data);

        return back()->with('success', 'Rappel créé !');
    }

    public function toggle(Reminder $reminder)
    {
        $this->authorize('manage', $reminder);
        $reminder->update(['is_done' => !$reminder->is_done]);

        return back();
    }

    public function destroy(Reminder $reminder)
    {
        $this->authorize('manage', $reminder);
        $reminder->delete();

        return back()->with('success', 'Rappel supprimé.');
    }
}

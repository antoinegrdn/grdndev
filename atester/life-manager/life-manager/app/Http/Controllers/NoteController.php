<?php

namespace App\Http\Controllers;

use App\Http\Requests\Note\NoteRequest;
use App\Models\Note;

class NoteController extends Controller
{
    public function index()
    {
        $notes = $this->household()->notes()->with('user')->get();
        return view('notes.index', compact('notes'));
    }

    public function store(NoteRequest $request)
    {
        $data = $request->validated();
        $data['household_id'] = $this->household()->id;
        $data['user_id']      = auth()->id();
        $data['is_pinned']    = $request->boolean('is_pinned');

        Note::create($data);
        return back()->with('success', 'Note créée !');
    }

    public function update(NoteRequest $request, Note $note)
    {
        $this->authorize('manage', $note);

        $data = $request->validated();
        $data['is_pinned'] = $request->boolean('is_pinned');

        $note->update($data);
        return back()->with('success', 'Note mise à jour.');
    }

    public function destroy(Note $note)
    {
        $this->authorize('manage', $note);
        $note->delete();
        return back();
    }

    public function togglePin(Note $note)
    {
        $this->authorize('manage', $note);
        $note->update(['is_pinned' => !$note->is_pinned]);
        return back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

    public function index()
    {
        $notes = $this->household()->notes()->with('user')->get();
        return view('notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'color'     => 'nullable|string|max:7',
            'is_pinned' => 'boolean',
        ]);
        $data['household_id'] = $this->household()->id;
        $data['user_id']      = auth()->id();
        $data['is_pinned']    = $request->boolean('is_pinned');

        Note::create($data);
        return back()->with('success', 'Note créée !');
    }

    public function update(Request $request, Note $note)
    {
        abort_if($note->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'color'     => 'nullable|string|max:7',
            'is_pinned' => 'boolean',
        ]);
        $data['is_pinned'] = $request->boolean('is_pinned');

        $note->update($data);
        return back()->with('success', 'Note mise à jour.');
    }

    public function destroy(Note $note)
    {
        abort_if($note->household_id !== $this->household()->id, 403);
        $note->delete();
        return back();
    }

    public function togglePin(Note $note)
    {
        abort_if($note->household_id !== $this->household()->id, 403);
        $note->update(['is_pinned' => !$note->is_pinned]);
        return back();
    }
}

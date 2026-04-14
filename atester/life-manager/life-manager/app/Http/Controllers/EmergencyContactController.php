<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

    public function index()
    {
        $contacts = $this->household()->emergencyContacts()->get();
        return view('contacts.index', compact('contacts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'relationship' => 'nullable|string|max:100',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string|max:255',
            'is_emergency' => 'boolean',
            'notes'        => 'nullable|string',
        ]);
        $data['household_id'] = $this->household()->id;
        $data['is_emergency'] = $request->boolean('is_emergency');

        EmergencyContact::create($data);
        return back()->with('success', 'Contact ajouté !');
    }

    public function update(Request $request, EmergencyContact $contact)
    {
        abort_if($contact->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'relationship' => 'nullable|string|max:100',
            'email'        => 'nullable|email',
            'address'      => 'nullable|string',
            'is_emergency' => 'boolean',
            'notes'        => 'nullable|string',
        ]);
        $data['is_emergency'] = $request->boolean('is_emergency');

        $contact->update($data);
        return back()->with('success', 'Contact mis à jour.');
    }

    public function destroy(EmergencyContact $contact)
    {
        abort_if($contact->household_id !== $this->household()->id, 403);
        $contact->delete();
        return back();
    }
}

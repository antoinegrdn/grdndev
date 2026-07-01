<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use App\Http\Requests\Contact\EmergencyContactRequest;

class EmergencyContactController extends Controller
{
    public function index()
    {
        $contacts = $this->household()->emergencyContacts()->get();
        return view('contacts.index', compact('contacts'));
    }

    public function store(EmergencyContactRequest $request)
    {
        $data = $request->validated();
        $data['household_id'] = $this->household()->id;
        $data['is_emergency'] = $request->boolean('is_emergency');

        EmergencyContact::create($data);
        return back()->with('success', 'Contact ajouté !');
    }

    public function update(EmergencyContactRequest $request, EmergencyContact $contact)
    {
        $this->authorize('manage', $contact);

        $data = $request->validated();
        $data['is_emergency'] = $request->boolean('is_emergency');

        $contact->update($data);
        return back()->with('success', 'Contact mis à jour.');
    }

    public function destroy(EmergencyContact $contact)
    {
        $this->authorize('manage', $contact);
        $contact->delete();
        return back();
    }
}

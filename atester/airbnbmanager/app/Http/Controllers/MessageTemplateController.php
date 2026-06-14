<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageTemplateRequest;
use App\Models\MessageTemplate;
use Illuminate\Support\Facades\Auth;

class MessageTemplateController extends Controller
{
    public function index()
    {
        $messageTemplates = Auth::user()->messageTemplates()->latest()->paginate(10);
        return view('message_templates.index', compact('messageTemplates'));
    }

    public function create()
    {
        return view('message_templates.create', ['messageTemplate' => new MessageTemplate()]);
    }

    public function store(MessageTemplateRequest $request)
    {
        Auth::user()->messageTemplates()->create($request->validated());
        return redirect()->route('message-templates.index')->with('success', 'Modele de message cree.');
    }

    public function show(MessageTemplate $messageTemplate)
    {
        $this->authorizeOwner($messageTemplate);
        return view('message_templates.show', compact('messageTemplate'));
    }

    public function edit(MessageTemplate $messageTemplate)
    {
        $this->authorizeOwner($messageTemplate);
        return view('message_templates.edit', compact('messageTemplate'));
    }

    public function update(MessageTemplateRequest $request, MessageTemplate $messageTemplate)
    {
        $this->authorizeOwner($messageTemplate);
        $messageTemplate->update($request->validated());
        return redirect()->route('message-templates.index')->with('success', 'Modele de message mis a jour.');
    }

    public function destroy(MessageTemplate $messageTemplate)
    {
        $this->authorizeOwner($messageTemplate);
        $messageTemplate->delete();
        return redirect()->route('message-templates.index')->with('success', 'Modele de message supprime.');
    }

    private function authorizeOwner(MessageTemplate $messageTemplate): void
    {
        abort_unless($messageTemplate->user_id === Auth::id(), 403);
    }
}

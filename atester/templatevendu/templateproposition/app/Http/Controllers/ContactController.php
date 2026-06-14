<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:100',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required'    => 'Votre nom est obligatoire.',
            'email.required'   => 'Votre email est obligatoire.',
            'email.email'      => 'L\'adresse email n\'est pas valide.',
            'message.required' => 'Votre message est obligatoire.',
            'message.min'      => 'Le message doit contenir au moins 10 caractères.',
        ]);

        Mail::send('emails.contact', ['data' => $validated], function ($mail) use ($validated) {
            $mail->to(config('site.contact_email'))
                 ->replyTo($validated['email'], $validated['name'])
                 ->subject('Nouvelle demande — ' . ($validated['subject'] ?? 'Contact') . ' · ' . config('site.name'));
        });

        return redirect()->route('contact')
            ->with('success', 'Merci ' . $validated['name'] . ' ! Votre message a été envoyé. Nous vous répondons sous 24h.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

Mail::raw($validated['message'], function ($mail) use ($validated) {
    $mail->to('antoinegrdnpro@gmail.com')
         ->from('gourdinantoine@grdndev.fr', 'GrdnDEV')
         ->replyTo($validated['email'], $validated['name'])
         ->subject('Nouveau message de contact');
});


        // Retour avec message succès
        return back()->with('success', 'Votre message a bien été envoyé ✅');
    }
}

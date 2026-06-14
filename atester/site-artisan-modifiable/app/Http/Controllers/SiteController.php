<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class SiteController extends Controller
{
    private function currentPublishedSite(): Site
    {
        $site = Site::with(['setting', 'services', 'testimonials', 'faqs', 'galleryItems'])
            ->where('is_published', true)
            ->first();

        abort_if(!$site, 404, 'Aucun site publié.');

        return $site;
    }

    public function show()
    {
        $site = $this->currentPublishedSite();

        return view('site.show', compact('site'));
    }

    public function submitContact(ContactMessageRequest $request): RedirectResponse
    {
        $site = $this->currentPublishedSite();

        $message = ContactMessage::create([
            'site_id' => $site->id,
            ...$request->validated(),
        ]);

        $recipient = $site->setting?->contact_form_recipient_email ?: $site->setting?->email;

        if ($recipient) {
            $body = "Nouveau message de contact\n\n"
                . "Nom : {$message->name}\n"
                . "Email : " . ($message->email ?: '-') . "\n"
                . "Téléphone : " . ($message->phone ?: '-') . "\n\n"
                . "Message :\n{$message->message}\n";

            Mail::raw($body, function ($mail) use ($recipient, $site) {
                $mail->to($recipient)
                    ->subject('Nouveau message site - ' . $site->business_name);
            });
        }

        return back()->with('success', $site->setting?->contact_success_message ?: 'Votre message a bien été envoyé.');
    }
}

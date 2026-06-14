<?php

namespace App\Mail;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class DocumentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Document $doc, public string $pdfPath) {}

    public function build()
    {
        $tenant = $this->doc->tenant;

        $fromAddress = $tenant->email_from_address ?: config('mail.from.address');
        $fromName = $tenant->email_from_name ?: config('mail.from.name');

        $subject = ($this->doc->type === 'quote' ? 'Devis ' : 'Facture ') . $this->doc->number;

        return $this->from($fromAddress, $fromName)
            ->subject($subject)
            ->view('documents.email', ['doc' => $this->doc])
            ->attachData(Storage::disk('local')->get($this->pdfPath), $this->doc->number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}

<?php

namespace App\Services\Documents;

use App\Mail\DocumentMail;
use App\Models\Document;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class DocumentSendService
{
    public function __construct(private DocumentPdfService $pdf) {}

    public function send(Document $doc): void
    {
        $clientEmail = $doc->client->email;
        if (!$clientEmail) {
            throw new \RuntimeException("Client email missing");
        }

        $pdfPath = $this->pdf->generate($doc);

        DB::transaction(function () use ($doc, $clientEmail, $pdfPath) {
            $logId = DB::table('email_logs')->insertGetId([
                'tenant_id' => $doc->tenant_id,
                'document_id' => $doc->id,
                'to_email' => $clientEmail,
                'subject' => ($doc->type === 'quote' ? 'Devis ' : 'Facture ') . $doc->number,
                'status' => 'queued',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            try {
                Mail::to($clientEmail)->send(new DocumentMail($doc->fresh(['tenant','client','lines']), $pdfPath));

                DB::table('email_logs')->where('id', $logId)->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'updated_at' => now(),
                ]);

                $doc->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            } catch (\Throwable $e) {
                DB::table('email_logs')->where('id', $logId)->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'updated_at' => now(),
                ]);
                throw $e;
            }
        });
    }
}

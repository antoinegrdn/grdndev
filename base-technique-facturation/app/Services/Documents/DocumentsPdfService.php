<?php

namespace App\Services\Documents;

use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class DocumentPdfService
{
    public function generate(Document $doc, bool $force = false): string
    {
        if ($doc->pdf_path && !$force && Storage::disk('local')->exists($doc->pdf_path)) {
            return $doc->pdf_path;
        }

        $html = view('documents.pdf', ['doc' => $doc])->render();
        $pdf = Pdf::loadHTML($html)->setPaper('a4');

        $path = 'documents/'.$doc->tenant_id.'/'.$doc->type.'/'.$doc->number.'.pdf';
        Storage::disk('local')->put($path, $pdf->output());

        $doc->update(['pdf_path' => $path]);

        return $path;
    }
}

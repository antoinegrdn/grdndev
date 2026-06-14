<?php

namespace App\Services;

use App\Models\Intervention;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReportService
{
    public function generateInterventionReport(Intervention $intervention): Report
    {
        $intervention->load(['client', 'technician', 'photos', 'notes', 'organization']);

        $pdf = Pdf::loadView('pdf.intervention-report', compact('intervention'))
                  ->setPaper('a4')
                  ->setOptions([
                      'dpi' => 150,
                      'defaultFont' => 'sans-serif',
                      'isRemoteEnabled' => false,
                  ]);

        $filename = 'rapport-' . Str::slug($intervention->reference ?? $intervention->id) . '.pdf';
        $path = 'reports/' . $intervention->organization_id . '/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        return Report::create([
            'organization_id' => $intervention->organization_id,
            'intervention_id' => $intervention->id,
            'path' => $path,
            'filename' => $filename,
            'type' => 'intervention',
            'generated_at' => now(),
        ]);
    }

    public function download(Report $report): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return Storage::disk('public')->download($report->path, $report->filename);
    }
}

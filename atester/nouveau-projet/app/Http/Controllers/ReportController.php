<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function download(Report $report)
    {
        // Ensure report belongs to user's organization
        abort_unless($report->organization_id === Auth::user()->organization_id, 403);

        return $this->reportService->download($report);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Reminder;
use App\Services\InterventionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private InterventionService $interventionService) {}

    public function index()
    {
        $user = Auth::user();
        $org = $user->organization;

        $stats = $this->interventionService->getDashboardStats($org);
        $monthlyStats = $this->interventionService->getMonthlyStats($org, 6);
        $statusBreakdown = $this->interventionService->getStatusBreakdown($org);

        // Today's interventions
        $todayInterventions = Intervention::forOrganization($org->id)
            ->with(['client', 'technician'])
            ->today()
            ->orderBy('scheduled_at')
            ->get();

        // Overdue interventions
        $overdueInterventions = Intervention::forOrganization($org->id)
            ->with(['client', 'technician'])
            ->overdue()
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        // Upcoming interventions (next 7 days)
        $upcomingInterventions = Intervention::forOrganization($org->id)
            ->with(['client', 'technician'])
            ->upcoming(7)
            ->whereNotIn('status', [Intervention::STATUS_DONE, Intervention::STATUS_CANCELLED])
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        // Upcoming reminders
        $upcomingReminders = Reminder::where('organization_id', $org->id)
            ->pending()
            ->upcoming(7)
            ->with(['client', 'intervention'])
            ->orderBy('remind_at')
            ->limit(5)
            ->get();

        // Recent activity
        $recentInterventions = Intervention::forOrganization($org->id)
            ->with(['client', 'technician'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'monthlyStats',
            'statusBreakdown',
            'todayInterventions',
            'overdueInterventions',
            'upcomingInterventions',
            'upcomingReminders',
            'recentInterventions'
        ));
    }
}

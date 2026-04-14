<?php

namespace App\Http\Controllers;

use App\Models\RewardClaim;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user      = auth()->user();
        $household = $user->currentHousehold();

        if (!$household) {
            return redirect()->route('household.create');
        }

        $upcomingEvents = $household->events()
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->limit(5)
            ->with('assignedTo')
            ->get();

        $pendingTasks = $household->tasks()
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->limit(5)
            ->with('assignedTo')
            ->get();

        $recentDocuments = $household->documents()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->with('user')
            ->get();

        $monthExpenses = $household->expenses()
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->sum('amount');

        $overdueReminders = $household->reminders()
            ->where('is_done', false)
            ->where('remind_at', '<=', now())
            ->orderBy('remind_at')
            ->limit(5)
            ->get();

        $expiringDocuments = $household->documents()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '>=', now())
            ->where('expiry_date', '<=', now()->addDays(30))
            ->get();

        // Classement des points (membres triés par points)
        $pointsLeaderboard = $household->members()
            ->orderByPivot('points_total', 'desc')
            ->get();

        // Demandes de récompenses en attente (pour les parents)
        $pendingRewardClaims = RewardClaim::whereHas('reward', fn($q) => $q->where('household_id', $household->id))
            ->where('status', 'pending')
            ->with(['reward', 'user'])
            ->count();

        return view('dashboard', compact(
            'household',
            'upcomingEvents',
            'pendingTasks',
            'recentDocuments',
            'monthExpenses',
            'overdueReminders',
            'expiringDocuments',
            'pointsLeaderboard',
            'pendingRewardClaims'
        ));
    }
}

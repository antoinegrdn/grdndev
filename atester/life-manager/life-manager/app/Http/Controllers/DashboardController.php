<?php

namespace App\Http\Controllers;

use App\Models\Budget;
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

        $todayEvents = $household->events()
            ->whereDate('start_at', today())
            ->orderBy('start_at')
            ->get();

        $upcomingEvents = $household->events()
            ->where('start_at', '>', today()->endOfDay())
            ->where('start_at', '<=', now()->addDays(7))
            ->orderBy('start_at')
            ->limit(5)
            ->with('assignedTo')
            ->get();

        $upcomingReminders = $household->reminders()
            ->where('is_done', false)
            ->where('remind_at', '>', now())
            ->where('remind_at', '<=', now()->addDays(7))
            ->orderBy('remind_at')
            ->limit(5)
            ->get();

        $overdueReminders = $household->reminders()
            ->where('is_done', false)
            ->where('remind_at', '<=', now())
            ->orderBy('remind_at')
            ->limit(5)
            ->get();

        $pendingTasks = $household->tasks()
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->limit(5)
            ->with('assignedTo')
            ->get();

        $recentDocuments = $household->documents()
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->with('user')
            ->get();

        $expiringDocuments = $household->documents()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '>=', now())
            ->where('expiry_date', '<=', now()->addDays(30))
            ->get();

        $monthExpenses = $household->expenses()
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->sum('amount');

        $monthBudgetTotal = Budget::where('household_id', $household->id)->sum('amount');

        $pointsLeaderboard = $household->members()
            ->orderByPivot('points_total', 'desc')
            ->get();

        $pendingRewardClaims = RewardClaim::whereHas('reward', fn($q) => $q->where('household_id', $household->id))
            ->where('status', 'pending')
            ->with(['reward', 'user'])
            ->count();

        return view('dashboard', compact(
            'household',
            'todayEvents',
            'upcomingEvents',
            'upcomingReminders',
            'overdueReminders',
            'pendingTasks',
            'recentDocuments',
            'expiringDocuments',
            'monthExpenses',
            'monthBudgetTotal',
            'pointsLeaderboard',
            'pendingRewardClaims'
        ));
    }
}

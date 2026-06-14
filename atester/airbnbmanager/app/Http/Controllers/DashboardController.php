<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Stock;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $propertyIds = Property::where('user_id', $user->id)->pluck('id');
        $monthReservations = Reservation::where('user_id', $user->id)
            ->whereBetween('checkin_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);
        $monthlyRevenue = (clone $monthReservations)->sum('total_amount');
        $monthlyNetRevenue = (clone $monthReservations)->sum('net_amount');
        $monthlyReservationsCount = (clone $monthReservations)->count();
        $topProperty = Reservation::query()
            ->selectRaw('property_id, SUM(net_amount) as net_total')
            ->where('user_id', $user->id)
            ->whereBetween('checkin_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->groupBy('property_id')
            ->orderByDesc('net_total')
            ->with('property')
            ->first();

        return view('dashboard', [
            'propertiesCount' => $propertyIds->count(),
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyNetRevenue' => $monthlyNetRevenue,
            'monthlyReservationsCount' => $monthlyReservationsCount,
            'topProperty' => $topProperty,
            'upcomingReservations' => Reservation::with('property')
                ->where('user_id', $user->id)
                ->whereDate('checkin_date', '>=', today())
                ->orderBy('checkin_date')
                ->limit(5)
                ->get(),
            'todayTasks' => Task::with(['property', 'assignee'])
                ->whereIn('property_id', $propertyIds)
                ->whereDate('due_at', today())
                ->orderBy('due_at')
                ->get(),
            'openIncidents' => Incident::with('property')
                ->whereIn('property_id', $propertyIds)
                ->where('status', '!=', 'resolved')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),
            'stockAlerts' => Stock::with('property')
                ->whereIn('property_id', $propertyIds)
                ->whereColumn('quantity', '<', 'min_quantity')
                ->orderBy('quantity')
                ->get(),
        ]);
    }
}

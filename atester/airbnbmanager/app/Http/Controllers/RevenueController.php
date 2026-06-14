<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $propertyIds = $user->properties()->pluck('id');
        $properties = $user->properties()->orderBy('name')->get();
        $selectedPropertyId = $request->integer('property_id');
        $month = $request->input('month', now()->format('Y-m'));
        $period = now()->createFromFormat('Y-m', $month);

        $query = Reservation::with('property')
            ->where('user_id', $user->id)
            ->whereBetween('checkin_date', [
                $period->copy()->startOfMonth()->toDateString(),
                $period->copy()->endOfMonth()->toDateString(),
            ]);

        if ($selectedPropertyId) {
            abort_unless($propertyIds->contains($selectedPropertyId), 403);
            $query->where('property_id', $selectedPropertyId);
        }

        $reservations = $query
            ->orderBy('checkin_date')
            ->paginate(15)
            ->withQueryString();

        $totalsQuery = (clone $query)->toBase();
        $totals = [
            'total_amount' => (clone $totalsQuery)->sum('total_amount'),
            'cleaning_fee' => (clone $totalsQuery)->sum('cleaning_fee'),
            'platform_fee' => (clone $totalsQuery)->sum('platform_fee'),
            'net_amount' => (clone $totalsQuery)->sum('net_amount'),
            'reservations_count' => (clone $totalsQuery)->count(),
        ];

        $byProperty = Reservation::query()
            ->selectRaw('property_id, SUM(total_amount) as total_amount, SUM(net_amount) as net_amount, COUNT(*) as reservations_count')
            ->where('user_id', $user->id)
            ->whereBetween('checkin_date', [
                $period->copy()->startOfMonth()->toDateString(),
                $period->copy()->endOfMonth()->toDateString(),
            ])
            ->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId))
            ->groupBy('property_id')
            ->orderByDesc('net_amount')
            ->with('property')
            ->get();

        return view('revenues.index', [
            'reservations' => $reservations,
            'properties' => $properties,
            'selectedPropertyId' => $selectedPropertyId,
            'month' => $month,
            'period' => $period,
            'totals' => $totals,
            'byProperty' => $byProperty,
        ]);
    }
}

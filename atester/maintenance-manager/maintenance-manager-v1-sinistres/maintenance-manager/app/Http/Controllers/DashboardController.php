<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Location;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!auth()->user()->organization_id, 403, 'Aucune structure liée au compte.');

        $locationId = $request->integer('location_id');

        $locations = Location::orderBy('name')->get();

        $query = Incident::query()->with('location');
        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $kpi = [
            'en_attente' => (clone $query)->where('status', Incident::STATUS_EN_ATTENTE)->count(),
            'en_cours' => (clone $query)->where('status', Incident::STATUS_EN_COURS)->count(),
            'fait' => (clone $query)->where('status', Incident::STATUS_FAIT)->count(),
            'fait_par_entreprise' => (clone $query)->where('status', Incident::STATUS_FAIT_PAR_ENTREPRISE)->count(),
            'total' => (clone $query)->count(),
        ];

        $latest = (clone $query)->orderByDesc('created_at')->limit(20)->get();

        return view('dashboard.index', compact('locations', 'locationId', 'kpi', 'latest'));
    }
}

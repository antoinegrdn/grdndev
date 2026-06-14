<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Meter;
use App\Models\MeterReading;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Multi-tenant déjà géré par global scopes sur tes models (BelongsToOrganization).
        // On s'assure juste qu'un user est bien rattaché.
        abort_if(!auth()->user()->organization_id, 403, 'Aucune organisation liée au compte.');

        // --- KPIs ---
        $kpi = [
            'warehouses' => Warehouse::count(),
            'items' => Item::count(),
            'meters' => Meter::count(),
            'movements_30d' => StockMovement::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        // --- Stocks bas (top 10) ---
        // Règle: seuil = low_stock_threshold (si défini sur stock_levels) sinon item.default_low_stock_threshold
        $lowStockLevels = StockLevel::with(['warehouse:id,name', 'item:id,name,unit,default_low_stock_threshold'])
            ->get()
            ->filter(function ($lvl) {
                $threshold = $lvl->low_stock_threshold ?? $lvl->item->default_low_stock_threshold;
                if (is_null($threshold)) return false;
                return (float)$lvl->quantity <= (float)$threshold;
            })
            ->sortBy(fn($lvl) => (float)$lvl->quantity)
            ->take(10)
            ->values();

        // --- Derniers mouvements ---
        $recentMovements = StockMovement::with(['warehouse:id,name','item:id,name,unit','user:id,name'])
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        // --- Alertes compteurs (sur le dernier relevé de chaque compteur) ---
        // On récupère le dernier reading par meter, et on compare delta à alert_delta_threshold
        $meters = Meter::where('is_active', true)->get();
        $meterAlerts = collect();

        foreach ($meters as $m) {
            if (is_null($m->alert_delta_threshold)) continue;

            $last = MeterReading::where('meter_id', $m->id)->orderByDesc('read_at')->first();
            if (!$last || is_null($last->delta_from_prev)) continue;

            if ((float)$last->delta_from_prev > (float)$m->alert_delta_threshold) {
                $meterAlerts->push([
                    'meter' => $m,
                    'reading' => $last,
                ]);
            }
        }

        // --- Derniers relevés (visibilité globale) ---
        $recentReadings = MeterReading::with(['meter:id,name,unit,type'])
            ->orderByDesc('read_at')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'kpi',
            'lowStockLevels',
            'recentMovements',
            'meterAlerts',
            'recentReadings'
        ));
    }
}

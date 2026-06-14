<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMoveRequest;
use App\Models\Item;
use App\Models\Warehouse;
use App\Models\StockLevel;
use App\Services\StockService;
use Illuminate\Http\Request;

class WarehouseStockController extends Controller
{
    public function show(Request $request, Warehouse $warehouse)
    {
        $this->authorize('view', $warehouse);

        $q = trim((string)$request->get('q'));

        $levels = StockLevel::with('item')
            ->where('warehouse_id', $warehouse->id)
            ->when($q, function($query) use ($q) {
                $query->whereHas('item', fn($qq) => $qq->where('name','like',"%{$q}%")->orWhere('sku','like',"%{$q}%"));
            })
            ->orderByDesc('quantity')
            ->paginate(15)
            ->withQueryString();

        $items = Item::orderBy('name')->get(['id','name','unit']);

        return view('warehouses.show', compact('warehouse','levels','items','q'));
    }

    public function move(StockMoveRequest $request, Warehouse $warehouse, StockService $stock)
    {
        $this->authorize('view', $warehouse); // création de mouvement contrôlée par rôle dans l’UI, et service valide

        $this->authorize('create', \App\Models\StockMovement::class);

        $stock->move(
            warehouseId: $warehouse->id,
            itemId: (int)$request->item_id,
            type: $request->type,
            qty: (float)$request->quantity,
            userId: (int)auth()->id(),
            note: $request->note
        );

        return back()->with('ok', 'Stock mis à jour.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMoveRequest;
use App\Models\StockLevel;
use App\Models\Warehouse;
use App\Services\StockService;
use Illuminate\Http\Request;

class WarehouseStockController extends Controller
{
    public function show(Request $request, Warehouse $warehouse)
    {
        $q = trim((string) $request->get('q'));

        $levels = StockLevel::with('item')
            ->where('warehouse_id', $warehouse->id)
            ->when($q, function ($query) use ($q) {
                $query->whereHas('item', function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                       ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('quantity')
            ->paginate(15)
            ->withQueryString();

        // ✅ items autorisés pour ce stock (pivot)
        $items = $warehouse->items()
            ->orderBy('name')
            ->get(['items.id', 'items.name', 'items.unit']);

        return view('warehouses.show', compact('warehouse', 'levels', 'items', 'q'));
    }

    public function move(StockMoveRequest $request, Warehouse $warehouse, StockService $stock)
    {
        $itemId = (int) $request->item_id;

        // 🔒 Sécurité : item doit être autorisé dans ce warehouse
        $isAllowed = $warehouse->items()->where('items.id', $itemId)->exists();
        abort_unless($isAllowed, 403, "Cet article n'est pas autorisé dans ce stock.");

        $stock->move(
            warehouseId: $warehouse->id,
            itemId: $itemId,
            type: $request->type,
            qty: (float) $request->quantity,
            userId: (int) auth()->id(),
            note: $request->note
        );

        return back()->with('ok', 'Stock mis à jour.');
    }
}
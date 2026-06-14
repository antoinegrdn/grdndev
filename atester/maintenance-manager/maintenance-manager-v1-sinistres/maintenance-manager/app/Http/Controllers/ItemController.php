<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Item::class);

        $q = trim((string) $request->get('q'));
        $warehouseId = $request->integer('warehouse_id');

        $items = Item::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                       ->orWhere('reference', 'like', "%{$q}%")
                       ->orWhere('category', 'like', "%{$q}%");
                });
            })
            ->when($warehouseId, function ($query) use ($warehouseId) {
                $query->whereHas('warehouses', fn($qq) => $qq->where('warehouses.id', $warehouseId));
            })
            ->with(['warehouses:id,name']) // utile pour afficher où il est autorisé
            ->withSum('stockLevels as total_stock', 'quantity')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::orderBy('name')->get(['id','name']);

        return view('items.index', compact('items', 'q', 'warehouses', 'warehouseId'));
    }

    public function create()
    {
        $this->authorize('create', Item::class);

        $warehouses = Warehouse::orderBy('name')->get(['id','name']);

        return view('items.create', compact('warehouses'));
    }

    public function store(ItemRequest $request)
    {
        $this->authorize('create', Item::class);

        $data = $request->validated();

        // On retire warehouse_ids du create (pas une colonne items)
        $warehouseIds = $data['warehouse_ids'] ?? [];
        unset($data['warehouse_ids']);

        $item = Item::create($data);

        // ✅ lien item <-> warehouses
        $item->warehouses()->sync($warehouseIds);

        return redirect()->route('items.index')->with('ok', 'Article créé.');
    }

    public function edit(Item $item)
    {
        $this->authorize('update', $item);

        $warehouses = Warehouse::orderBy('name')->get(['id','name']);

        // ids déjà sélectionnés
        $selectedWarehouses = $item->warehouses()->pluck('warehouses.id')->all();

        return view('items.edit', compact('item','warehouses','selectedWarehouses'));
    }

    public function update(ItemRequest $request, Item $item)
    {
        $this->authorize('update', $item);

        $data = $request->validated();
        $warehouseIds = $data['warehouse_ids'] ?? [];
        unset($data['warehouse_ids']);

        $item->update($data);

        // ✅ mise à jour des stocks autorisés
        $item->warehouses()->sync($warehouseIds);

        return redirect()->route('items.index')->with('ok', 'Article mis à jour.');
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        // nettoyage pivot (pas obligatoire si FK cascade, mais propre)
        $item->warehouses()->detach();

        $item->delete();

        return redirect()->route('items.index')->with('ok', 'Article supprimé.');
    }
}
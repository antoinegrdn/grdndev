<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Http\Requests\Inventory\StoreInventoryRequest;
use App\Http\Requests\Inventory\UpdateInventoryRequest;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $household = $this->household();
        $query = $household->inventoryItems()->with('user');

        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('search'))   $query->where('name','like','%'.$request->search.'%');

        $items   = $query->orderBy('category')->orderBy('name')->get();
        $byCategory = $items->groupBy('category');

        $expiringSoon = $household->inventoryItems()
            ->whereNotNull('expiry_date')
            ->where('expiry_date','>=',now())
            ->where('expiry_date','<=',now()->addDays(7))
            ->get();

        return view('inventory.index', compact('items','byCategory','expiringSoon','household'));
    }

    public function store(StoreInventoryRequest $request)
    {
        $data = $request->validated();
        $data['household_id'] = $this->household()->id;
        $data['user_id']      = auth()->id();

        InventoryItem::create($data);
        return back()->with('success', 'Article ajouté !');
    }

    public function update(UpdateInventoryRequest $request, InventoryItem $item)
    {
        $this->authorize('manage', $item);

        $data = $request->validated();
        $item->update($data);
        return back()->with('success', 'Article mis à jour.');
    }

    public function destroy(InventoryItem $item)
    {
        $this->authorize('manage', $item);
        $item->delete();
        return back();
    }
}

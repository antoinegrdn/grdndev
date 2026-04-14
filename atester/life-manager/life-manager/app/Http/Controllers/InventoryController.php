<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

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

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'category'        => 'required|in:pharmacie,frigo,congelateur,placard,cave,garage,autre',
            'location'        => 'nullable|string|max:100',
            'quantity'        => 'nullable|numeric|min:0',
            'unit'            => 'nullable|string|max:20',
            'expiry_date'     => 'nullable|date',
            'price'           => 'nullable|numeric',
            'brand'           => 'nullable|string|max:100',
            'serial_number'   => 'nullable|string|max:100',
            'warranty_expiry' => 'nullable|date',
            'notes'           => 'nullable|string',
        ]);
        $data['household_id'] = $this->household()->id;
        $data['user_id']      = auth()->id();

        InventoryItem::create($data);
        return back()->with('success', 'Article ajouté !');
    }

    public function update(Request $request, InventoryItem $item)
    {
        abort_if($item->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'category'        => 'required|in:pharmacie,frigo,congelateur,placard,cave,garage,autre',
            'quantity'        => 'nullable|numeric',
            'expiry_date'     => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'notes'           => 'nullable|string',
        ]);
        $item->update($data);
        return back()->with('success', 'Article mis à jour.');
    }

    public function destroy(InventoryItem $item)
    {
        abort_if($item->household_id !== $this->household()->id, 403);
        $item->delete();
        return back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ShoppingItem;
use App\Models\ShoppingList;
use Illuminate\Http\Request;

class ShoppingController extends Controller
{
    private function household() { return auth()->user()->currentHousehold(); }

    private function getOrCreateList(): ShoppingList
    {
        $household = $this->household();
        return $household->shoppingLists()->firstOrCreate(
            ['household_id' => $household->id],
            ['name' => 'Liste de courses']
        );
    }

    public function index()
    {
        $list    = $this->getOrCreateList();
        $items   = $list->items()->with('addedBy')->get();
        $byAisle = $items->groupBy(fn($i) => $i->aisle ?: '📦 Divers');
        $members = $this->household()->members;

        return view('shopping.index', compact('list', 'items', 'byAisle', 'members'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'aisle'        => 'nullable|string|max:100',
            'quantity'     => 'nullable|numeric|min:0.1',
            'unit'         => 'nullable|string|max:30',
            'is_recurring' => 'boolean',
        ]);

        $list = $this->getOrCreateList();

        ShoppingItem::create([
            'shopping_list_id' => $list->id,
            'added_by'         => auth()->id(),
            'name'             => $data['name'],
            'aisle'            => $data['aisle'] ?? null,
            'quantity'         => $data['quantity'] ?? 1,
            'unit'             => $data['unit'] ?? null,
            'is_recurring'     => $request->boolean('is_recurring'),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back();
    }

    public function toggle(ShoppingItem $item)
    {
        abort_if($item->list->household_id !== $this->household()->id, 403);
        $item->update(['is_checked' => !$item->is_checked]);

        if ($request = request()->expectsJson()) {
            return response()->json(['is_checked' => $item->is_checked]);
        }
        return back();
    }

    public function destroy(ShoppingItem $item)
    {
        abort_if($item->list->household_id !== $this->household()->id, 403);
        $item->delete();
        return back();
    }

    public function clearChecked()
    {
        $list = $this->getOrCreateList();
        $list->items()->where('is_checked', true)->where('is_recurring', false)->delete();

        // Remettre les récurrents à 0
        $list->items()->where('is_checked', true)->where('is_recurring', true)->update(['is_checked' => false]);

        return back()->with('success', 'Liste nettoyée !');
    }

    public function resetList()
    {
        $list = $this->getOrCreateList();
        $list->items()->update(['is_checked' => false]);
        return back()->with('success', 'Liste remise à zéro.');
    }
}

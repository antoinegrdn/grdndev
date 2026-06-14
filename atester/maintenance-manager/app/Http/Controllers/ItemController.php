<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Item::class);

        $q = trim((string)$request->get('q'));

        $items = Item::when($q, fn($qq) => $qq->where('name','like',"%{$q}%")->orWhere('sku','like',"%{$q}%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('items.index', compact('items','q'));
    }

    public function create()
    {
        $this->authorize('create', Item::class);
        return view('items.create');
    }

    public function store(ItemRequest $request)
    {
        $this->authorize('create', Item::class);

        Item::create($request->validated());
        return redirect()->route('items.index')->with('ok', 'Article créé.');
    }

    public function edit(Item $item)
    {
        $this->authorize('update', $item);
        return view('items.edit', compact('item'));
    }

    public function update(ItemRequest $request, Item $item)
    {
        $this->authorize('update', $item);
        $item->update($request->validated());

        return redirect()->route('items.index')->with('ok', 'Article mis à jour.');
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);
        $item->delete();

        return redirect()->route('items.index')->with('ok', 'Article supprimé.');
    }
}

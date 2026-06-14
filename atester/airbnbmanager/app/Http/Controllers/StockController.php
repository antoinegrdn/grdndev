<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockRequest;
use App\Models\Property;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $propertyIds = Auth::user()->properties()->pluck('id');
        $properties = Auth::user()->properties()->orderBy('name')->get();
        $selectedPropertyId = $request->integer('property_id');

        $stocksQuery = Stock::with('property')->whereIn('property_id', $propertyIds);

        if ($selectedPropertyId) {
            abort_unless($propertyIds->contains($selectedPropertyId), 403);
            $stocksQuery->where('property_id', $selectedPropertyId);
        }

        $stocks = $stocksQuery
            ->join('properties', 'stocks.property_id', '=', 'properties.id')
            ->select('stocks.*')
            ->orderBy('properties.name')
            ->orderBy('stocks.name')
            ->paginate(15)
            ->withQueryString();

        return view('stocks.index', compact('stocks', 'properties', 'selectedPropertyId'));
    }

    public function create()
    {
        return view('stocks.create', $this->formData(new Stock()));
    }

    public function store(StockRequest $request)
    {
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        Stock::create($data);

        return redirect()->route('stocks.index')->with('success', 'Stock cree.');
    }

    public function show(Stock $stock)
    {
        $this->authorizeProperty($stock->property_id);
        return view('stocks.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        $this->authorizeProperty($stock->property_id);
        return view('stocks.edit', $this->formData($stock));
    }

    public function update(StockRequest $request, Stock $stock)
    {
        $this->authorizeProperty($stock->property_id);
        $data = $request->validated();
        $this->authorizeProperty($data['property_id']);
        $stock->update($data);

        return redirect()->route('stocks.index')->with('success', 'Stock mis a jour.');
    }

    public function destroy(Stock $stock)
    {
        $this->authorizeProperty($stock->property_id);
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Stock supprime.');
    }

    private function formData(Stock $stock): array
    {
        return [
            'stock' => $stock,
            'properties' => Auth::user()->properties()->orderBy('name')->get(),
        ];
    }

    private function authorizeProperty(int $propertyId): void
    {
        abort_unless(Property::where('id', $propertyId)->where('user_id', Auth::id())->exists(), 403);
    }
}

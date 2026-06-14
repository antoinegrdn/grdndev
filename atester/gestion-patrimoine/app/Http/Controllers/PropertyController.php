<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $q = Property::query()
            ->where('user_id', $request->user()->id);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('postal_code', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('active')) {
            $q->where('is_active', (bool) $request->boolean('active'));
        }

        $properties = $q->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(PropertyRequest $request)
    {
        $property = Property::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'furnished' => (bool) $request->boolean('furnished', false),
            'is_active' => (bool) $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('properties.show', $property)
            ->with('ok', 'Bien créé avec succès.');
    }

    public function show(Request $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);

        $property->load([
            'leases' => function ($q) {
                $q->with(['tenant'])->orderByDesc('start_date');
            },
            'expenses' => function ($q) {
                $q->orderByDesc('expense_date')->limit(10);
            },
            'documents' => function ($q) {
                $q->latest()->limit(10);
            },
        ]);

        return view('properties.show', compact('property'));
    }

    public function edit(Request $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);

        return view('properties.edit', compact('property'));
    }

    public function update(PropertyRequest $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);

        $property->update([
            ...$request->validated(),
            'furnished' => (bool) $request->boolean('furnished', false),
            'is_active' => (bool) $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('properties.show', $property)
            ->with('ok', 'Bien mis à jour.');
    }

    public function destroy(Request $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);

        $property->delete();

        return redirect()
            ->route('properties.index')
            ->with('ok', 'Bien supprimé.');
    }
}
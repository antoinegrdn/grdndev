<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaseRequest;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    public function index(Request $request)
    {
        $q = Lease::query()
            ->where('user_id', $request->user()->id)
            ->with(['property', 'tenant']);

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        if ($request->filled('property_id')) {
            $q->where('property_id', (int) $request->property_id);
        }

        $leases = $q->orderByDesc('start_date')
            ->paginate(12)
            ->withQueryString();

        return view('leases.index', compact('leases'));
    }

    public function create(Request $request)
    {
        $uid = $request->user()->id;

        $properties = Property::where('user_id', $uid)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $tenants = Tenant::where('user_id', $uid)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('leases.create', compact('properties', 'tenants'));
    }

    public function store(LeaseRequest $request)
    {
        $uid = $request->user()->id;

        $property = Property::where('user_id', $uid)->findOrFail($request->property_id);
        $tenant = Tenant::where('user_id', $uid)->findOrFail($request->tenant_id);

        $lease = Lease::create([
            ...$request->validated(),
            'user_id' => $uid,
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'charges_amount' => (float) ($request->charges_amount ?? 0),
            'deposit_amount' => (float) ($request->deposit_amount ?? 0),
        ]);

        return redirect()
            ->route('leases.show', $lease)
            ->with('ok', 'Bail créé avec succès.');
    }

    public function show(Request $request, Lease $lease)
    {
        abort_unless($lease->user_id === $request->user()->id, 403);

        $lease->load([
            'property',
            'tenant',
            'rentDues' => function ($q) {
                $q->orderByDesc('period_year')
                  ->orderByDesc('period_month')
                  ->limit(24);
            },
            'payments' => function ($q) {
                $q->latest('paid_at')->limit(20);
            },
            'expenses' => function ($q) {
                $q->latest('expense_date')->limit(20);
            },
            'documents' => function ($q) {
                $q->latest()->limit(20);
            },
        ]);

        return view('leases.show', compact('lease'));
    }

    public function edit(Request $request, Lease $lease)
    {
        abort_unless($lease->user_id === $request->user()->id, 403);

        $uid = $request->user()->id;

        $properties = Property::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        $tenants = Tenant::where('user_id', $uid)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('leases.edit', compact('lease', 'properties', 'tenants'));
    }

    public function update(LeaseRequest $request, Lease $lease)
    {
        abort_unless($lease->user_id === $request->user()->id, 403);

        $uid = $request->user()->id;

        $property = Property::where('user_id', $uid)->findOrFail($request->property_id);
        $tenant = Tenant::where('user_id', $uid)->findOrFail($request->tenant_id);

        $lease->update([
            ...$request->validated(),
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'charges_amount' => (float) ($request->charges_amount ?? 0),
            'deposit_amount' => (float) ($request->deposit_amount ?? 0),
        ]);

        return redirect()
            ->route('leases.show', $lease)
            ->with('ok', 'Bail mis à jour.');
    }

    public function destroy(Request $request, Lease $lease)
    {
        abort_unless($lease->user_id === $request->user()->id, 403);

        $lease->delete();

        return redirect()
            ->route('leases.index')
            ->with('ok', 'Bail supprimé.');
    }
}
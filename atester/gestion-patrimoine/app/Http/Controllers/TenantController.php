<?php

namespace App\Http\Controllers;

use App\Http\Requests\TenantRequest;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $q = Tenant::query()
            ->where('user_id', $request->user()->id);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $q->where(function ($sub) use ($search) {
                $sub->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $tenants = $q->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.create');
    }

    public function store(TenantRequest $request)
    {
        $tenant = Tenant::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('tenants.show', $tenant)
            ->with('ok', 'Locataire créé avec succès.');
    }

    public function show(Request $request, Tenant $tenant)
    {
        abort_unless($tenant->user_id === $request->user()->id, 403);

        $tenant->load([
            'leases' => function ($q) {
                $q->with(['property'])->orderByDesc('start_date');
            },
        ]);

        return view('tenants.show', compact('tenant'));
    }

    public function edit(Request $request, Tenant $tenant)
    {
        abort_unless($tenant->user_id === $request->user()->id, 403);

        return view('tenants.edit', compact('tenant'));
    }

    public function update(TenantRequest $request, Tenant $tenant)
    {
        abort_unless($tenant->user_id === $request->user()->id, 403);

        $tenant->update($request->validated());

        return redirect()
            ->route('tenants.show', $tenant)
            ->with('ok', 'Locataire mis à jour.');
    }

    public function destroy(Request $request, Tenant $tenant)
    {
        abort_unless($tenant->user_id === $request->user()->id, 403);

        $tenant->delete();

        return redirect()
            ->route('tenants.index')
            ->with('ok', 'Locataire supprimé.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Intervention;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function __construct(private SubscriptionService $subscriptionService) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Client::class);

        $org = Auth::user()->organization;

        $query = Client::forOrganization($org->id)
            ->withCount(['interventions', 'equipments'])
            ->with('contracts');

        if ($request->search) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('company_name', 'like', "%$s%")
                  ->orWhere('contact_name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('city', 'like', "%$s%");
            });
        }

        if ($request->status === 'active') {
            $query->active();
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $clients = $query->orderBy('company_name')->paginate(15)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $this->authorize('create', Client::class);

        if (!$this->subscriptionService->canCreateClient(Auth::user()->organization)) {
            return back()->with('error', 'Vous avez atteint la limite de clients de votre plan. Passez à un plan supérieur.');
        }

        return view('clients.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Client::class);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:10'],
            'activity_type' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $client = Client::create(array_merge($validated, [
            'organization_id' => Auth::user()->organization_id,
        ]));

        return redirect()->route('clients.show', $client)
                         ->with('success', 'Client "' . $client->company_name . '" créé avec succès.');
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);

        $client->load(['contracts', 'equipments']);

        $interventions = Intervention::where('client_id', $client->id)
            ->with('technician')
            ->orderBy('scheduled_at', 'desc')
            ->paginate(10);

        return view('clients.show', compact('client', 'interventions'));
    }

    public function edit(Client $client)
    {
        $this->authorize('update', $client);
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorize('update', $client);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:10'],
            'activity_type' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
        ]);

        $client->update($validated);

        return redirect()->route('clients.show', $client)
                         ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);
        $client->delete();
        return redirect()->route('clients.index')
                         ->with('success', 'Client archivé avec succès.');
    }

    // AJAX search
    public function search(Request $request)
    {
        $org = Auth::user()->organization;
        $clients = Client::forOrganization($org->id)
            ->active()
            ->where('company_name', 'like', '%' . $request->q . '%')
            ->limit(10)
            ->get(['id', 'company_name', 'contact_name', 'city']);

        return response()->json($clients);
    }
}

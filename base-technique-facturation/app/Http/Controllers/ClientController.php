<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = $request->user()->tenant_id;

        $clients = Client::where('tenant_id', $tenantId)
            ->orderByDesc('id')
            ->paginate(20);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $tenantId = $request->user()->tenant_id;

        $data = $request->validate([
            'type' => 'required|in:company,person',
            'company_name' => 'nullable|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address_line1' => 'nullable|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:2',
            'notes' => 'nullable|string',
        ]);

        // garde-fou: au moins un nom
        if (($data['type'] ?? null) === 'company' && empty($data['company_name'])) {
            return back()->withErrors(['company_name' => 'Nom d’entreprise requis'])->withInput();
        }
        if (($data['type'] ?? null) === 'person' && empty($data['full_name'])) {
            return back()->withErrors(['full_name' => 'Nom requis'])->withInput();
        }

        $data['tenant_id'] = $tenantId;
        $data['country'] = $data['country'] ?? 'FR';

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Client créé');
    }

    public function edit(Request $request, Client $client)
    {
        $this->authorizeTenant($request, $client->tenant_id);
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorizeTenant($request, $client->tenant_id);

        $data = $request->validate([
            'type' => 'required|in:company,person',
            'company_name' => 'nullable|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address_line1' => 'nullable|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:2',
            'notes' => 'nullable|string',
        ]);

        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client mis à jour');
    }

    public function destroy(Request $request, Client $client)
    {
        $this->authorizeTenant($request, $client->tenant_id);

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client supprimé');
    }

    private function authorizeTenant(Request $request, int $tenantId): void
    {
        abort_unless($request->user()->tenant_id === $tenantId, 404);
    }
}

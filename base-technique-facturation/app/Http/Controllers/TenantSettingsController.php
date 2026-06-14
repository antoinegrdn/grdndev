<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TenantSettingsController extends Controller
{
    public function edit(Request $request)
    {
        $tenant = Tenant::findOrFail($request->user()->tenant_id);

        return view('settings.edit', compact('tenant'));
    }

    public function update(Request $request)
    {
        $tenant = Tenant::findOrFail($request->user()->tenant_id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address_line1' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'siret' => 'nullable|string|max:50',
            'vat_number' => 'nullable|string|max:50',

            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'about_text' => 'nullable|string|max:5000',
            'service_area' => 'nullable|string|max:255',

            'theme_primary' => 'nullable|string|max:20',
            'theme_secondary' => 'nullable|string|max:20',
            'theme_bg_soft' => 'nullable|string|max:20',

            // Listes en textarea (1 item par ligne) => on convertit ensuite en array
            'services_list_text' => 'nullable|string|max:5000',
            'services_detailed_text' => 'nullable|string|max:8000',
            'projects_list_text' => 'nullable|string|max:5000',

            'logo' => 'nullable|image|max:2048', // 2 Mo
        ]);

        // Upload logo (disk public conseillé)
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo_path'] = $path;
        }

        // Conversions textarea -> array
        $data['services_list'] = $this->linesToArray($data['services_list_text'] ?? null);
        $data['projects_list'] = $this->linesToArray($data['projects_list_text'] ?? null);

        // services_detailed: format "Titre | Description" par ligne
        $data['services_detailed'] = $this->servicesDetailedToArray($data['services_detailed_text'] ?? null);

        // On ne stocke pas les champs *_text
        unset($data['services_list_text'], $data['services_detailed_text'], $data['projects_list_text'], $data['logo']);

        $tenant->update($data);

        return back()->with('success', 'Paramètres enregistrés');
    }

    private function linesToArray(?string $text): ?array
    {
        if (!$text) return null;

        $lines = array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $text)));
        return $lines ?: null;
    }

    private function servicesDetailedToArray(?string $text): ?array
    {
        if (!$text) return null;

        $lines = array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $text)));
        if (!$lines) return null;

        $out = [];
        foreach ($lines as $line) {
            // "Titre | Description"
            $parts = array_map('trim', explode('|', $line, 2));
            $out[] = [
                'title' => $parts[0] ?? 'Service',
                'desc' => $parts[1] ?? '',
            ];
        }
        return $out;
    }
}

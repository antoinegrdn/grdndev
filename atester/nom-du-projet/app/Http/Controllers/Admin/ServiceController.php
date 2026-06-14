<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Site;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    private function site(): Site
    {
        return Site::firstOrCreate(
            ['user_id' => Auth::id()],
            ['business_name' => 'Mon entreprise artisanale']
        );
    }

    public function index()
    {
        $site = $this->site()->load('services');

        return view('admin.services.index', compact('site'));
    }

    public function store(StoreServiceRequest $request)
    {
        $this->site()->services()->create([
            ...$request->validated(),
            'is_highlighted' => $request->boolean('is_highlighted'),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        return back()->with('success', 'Service ajouté.');
    }

    public function update(StoreServiceRequest $request, Service $service)
    {
        abort_unless($service->site->user_id === Auth::id(), 403);

        $service->update([
            ...$request->validated(),
            'is_highlighted' => $request->boolean('is_highlighted'),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        return back()->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service)
    {
        abort_unless($service->site->user_id === Auth::id(), 403);

        $service->delete();

        return back()->with('success', 'Service supprimé.');
    }
}
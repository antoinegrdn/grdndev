<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFaqRequest;
use App\Models\Site;
use App\Models\Faq;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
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
        $site = $this->site()->load('faqs');

        return view('admin.faqs.index', compact('site'));
    }

    public function store(StoreFaqRequest $request)
    {
        $this->site()->faqs()->create([
            ...$request->validated(),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        return back()->with('success', 'Faq ajouté.');
    }

    public function update(StoreFaqRequest $request, Faq $faq)
    {
        abort_unless($faq->site->user_id === Auth::id(), 403);

        $faq->update([
            ...$request->validated(),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        return back()->with('success', 'Faq mis à jour.');
    }

    public function destroy(Faq $faq)
    {
        abort_unless($faq->site->user_id === Auth::id(), 403);

        $faq->delete();

        return back()->with('success', 'Faq supprimé.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Models\Site;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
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
        $site = $this->site()->load('testimonials');

        return view('admin.testimonials.index', compact('site'));
    }

    public function store(StoreTestimonialRequest $request)
    {
        $this->site()->testimonials()->create([
            ...$request->validated(),
            'rating' => $request->input('rating', 5),
        ]);

        return back()->with('success', 'Testimonial ajouté.');
    }

    public function update(StoreTestimonialRequest $request, Testimonial $testimonial)
    {
        abort_unless($testimonial->site->user_id === Auth::id(), 403);

        $testimonial->update([
            ...$request->validated(),
            'rating' => $request->input('rating', 5),
        ]);

        return back()->with('success', 'Testimonial mis à jour.');
    }

    public function destroy(Testimonial $testimonial)
    {
        abort_unless($testimonial->site->user_id === Auth::id(), 403);

        $testimonial->delete();

        return back()->with('success', 'Testimonial supprimé.');
    }
}
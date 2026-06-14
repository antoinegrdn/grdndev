<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryItemRequest;
use App\Models\GalleryItem;
use App\Models\Site;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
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
        $site = $this->site()->load('galleryItems');

        return view('admin.gallery.index', compact('site'));
    }

    public function store(StoreGalleryItemRequest $request)
    {
        $request->validate(['image' => ['required', 'image', 'max:4096']]);

        $path = $request->file('image')->store('sites/gallery', 'public');

        $this->site()->galleryItems()->create([
            'title' => $request->input('title'),
            'image_path' => $path,
            'sort_order' => $request->input('sort_order', 0),
        ]);

        return back()->with('success', 'Image ajoutée.');
    }

    public function update(StoreGalleryItemRequest $request, GalleryItem $gallery)
    {
        abort_unless($gallery->site->user_id === Auth::id(), 403);

        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $gallery->image_path = $request->file('image')->store('sites/gallery', 'public');
        }

        $gallery->title = $request->input('title');
        $gallery->sort_order = $request->input('sort_order', 0);
        $gallery->save();

        return back()->with('success', 'Image mise à jour.');
    }

    public function destroy(GalleryItem $gallery)
    {
        abort_unless($gallery->site->user_id === Auth::id(), 403);

        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return back()->with('success', 'Image supprimée.');
    }
}

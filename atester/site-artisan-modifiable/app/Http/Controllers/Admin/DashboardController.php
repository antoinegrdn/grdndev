<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $site = Site::withCount(['services', 'testimonials', 'faqs', 'galleryItems', 'contactMessages'])
            ->firstWhere('user_id', Auth::id());

        return view('admin.dashboard', compact('site'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function index()
    {
        $site = Site::where('user_id', Auth::id())->firstOrFail();
        $messages = $site->contactMessages()->paginate(20);

        return view('admin.leads.index', compact('site', 'messages'));
    }
}

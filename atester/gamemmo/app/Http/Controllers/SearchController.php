<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->input('q', ''));

        if (strlen($q) < 2) {
            return view('search.index', ['q' => $q, 'results' => []]);
        }

        $household = auth()->user()->currentHousehold();
        $like = "%{$q}%";

        $results = [
            'documents' => $household->documents()
                ->where(fn($w) => $w->where('title','like',$like)->orWhere('tags','like',$like)->orWhere('notes','like',$like))
                ->limit(5)->get(),

            'tasks' => $household->tasks()
                ->where(fn($w) => $w->where('title','like',$like)->orWhere('description','like',$like)->orWhere('subject','like',$like))
                ->with('assignedTo')->limit(5)->get(),

            'events' => $household->events()
                ->where(fn($w) => $w->where('title','like',$like)->orWhere('description','like',$like)->orWhere('location','like',$like))
                ->limit(5)->get(),

            'expenses' => $household->expenses()
                ->where(fn($w) => $w->where('title','like',$like)->orWhere('description','like',$like))
                ->limit(5)->get(),

            'notes' => $household->notes()
                ->where(fn($w) => $w->where('title','like',$like)->orWhere('content','like',$like))
                ->limit(5)->get(),

            'contacts' => $household->emergencyContacts()
                ->where(fn($w) => $w->where('name','like',$like)->orWhere('phone','like',$like)->orWhere('relationship','like',$like))
                ->limit(5)->get(),

            'vehicles' => $household->vehicles()
                ->where(fn($w) => $w->where('name','like',$like)->orWhere('plate','like',$like)->orWhere('brand','like',$like))
                ->limit(5)->get(),

            'inventory' => $household->inventoryItems()
                ->where(fn($w) => $w->where('name','like',$like)->orWhere('brand','like',$like))
                ->limit(5)->get(),
        ];

        $totalCount = collect($results)->sum(fn($r) => $r->count());

        return view('search.index', compact('q', 'results', 'totalCount'));
    }
}

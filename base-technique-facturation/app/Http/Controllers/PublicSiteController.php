<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicSiteController extends Controller
{
    private function tenant(): Tenant
    {
        // Version "1 projet = 1 artisan" : on prend le 1er tenant.
        // Plus tard : tu peux sélectionner selon domaine.
        return Tenant::query()->firstOrFail();
    }

    public function home()
    {
        $tenant = $this->tenant();
        return view('public.home', compact('tenant'));
    }

    public function services()
    {
        $tenant = $this->tenant();
        return view('public.services', compact('tenant'));
    }

    public function projects()
    {
        $tenant = $this->tenant();
        return view('public.projects', compact('tenant'));
    }

    public function about()
    {
        $tenant = $this->tenant();
        return view('public.about', compact('tenant'));
    }

    public function contact()
    {
        $tenant = $this->tenant();
        return view('public.contact', compact('tenant'));
    }

    public function contactSend(Request $request)
    {
        $tenant = $this->tenant();

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|max:5000',
        ]);

        // Version simple : email vers l’artisan
        $to = $tenant->email ?? config('mail.from.address');

        Mail::raw(
            "Nom: {$data['name']}\nEmail: {$data['email']}\nTéléphone: ".($data['phone'] ?? '-')."\n\nMessage:\n{$data['message']}",
            function ($m) use ($to) {
                $m->to($to)->subject('Nouveau message depuis le site');
            }
        );

        return back()->with('success', 'Votre message a bien été envoyé.');
    }
}

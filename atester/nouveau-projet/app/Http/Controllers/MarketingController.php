<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function __construct(private SubscriptionService $subscriptionService) {}

    public function home()
    {
        $plans = $this->subscriptionService->getAllPlans();
        return view('marketing.home', compact('plans'));
    }

    public function features()
    {
        return view('marketing.features');
    }

    public function pricing()
    {
        $plans = $this->subscriptionService->getAllPlans();
        return view('marketing.pricing', compact('plans'));
    }

    public function contact()
    {
        return view('marketing.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:20', 'max:2000'],
        ]);

        // TODO: Send email notification
        // Mail::to(config('mail.from.address'))->send(new ContactMail($request->all()));

        return back()->with('success', 'Votre message a été envoyé. Nous vous répondrons dans les 24h.');
    }

    public function sitemap()
    {
        $content = view('seo.sitemap')->render();
        return response($content, 200)->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $content = view('seo.robots')->render();
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}

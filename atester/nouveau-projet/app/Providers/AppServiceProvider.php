<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Equipment;
use App\Models\Intervention;
use App\Policies\ClientPolicy;
use App\Policies\EquipmentPolicy;
use App\Policies\InterventionPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bootstrap 5 pagination
        Paginator::useBootstrapFive();

        // Policies
        Gate::policy(Client::class, ClientPolicy::class);
        Gate::policy(Intervention::class, InterventionPolicy::class);
        Gate::policy(Equipment::class, EquipmentPolicy::class);

        // Owner gate
        Gate::define('owner', fn ($user) => $user->isOwner());
        Gate::define('owner-or-admin', fn ($user) => $user->isOwnerOrAdmin());

        // Config from .env
        config(['app.ai_enabled' => env('AI_ENABLED', false)]);

        // Force HTTPS in production
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }
    }
}

<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Models
use App\Models\Warehouse;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Meter;
use App\Models\MeterReading;

// Policies
use App\Policies\WarehousePolicy;
use App\Policies\ItemPolicy;
use App\Policies\StockMovementPolicy;
use App\Policies\MeterPolicy;
use App\Policies\MeterReadingPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Warehouse::class => WarehousePolicy::class,
        Item::class => ItemPolicy::class,
        StockMovement::class => StockMovementPolicy::class,
        Meter::class => MeterPolicy::class,
        MeterReading::class => MeterReadingPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        /*
        |--------------------------------------------------------------------------
        | Optional Super Admin Shortcut
        |--------------------------------------------------------------------------
        | Si un jour tu veux que le rôle admin bypass tout :
        |
        | Gate::before(function ($user, $ability) {
        |     return $user->role === 'admin' ? true : null;
        | });
        |
        */
    }
    
}

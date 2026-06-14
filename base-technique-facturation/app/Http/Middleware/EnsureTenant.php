<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTenant
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user->tenant_id) {
            abort(403, 'Tenant missing');
        }

        // Option: partager tenant_id pour les vues
        view()->share('currentTenantId', $user->tenant_id);

        return $next($request);
    }
}

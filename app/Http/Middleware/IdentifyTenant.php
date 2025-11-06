<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class IdentifyTenant
{
    /**
     * Identify tenant from request (subdomain or domain) and bind to container
     */
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();

        // Simple heuristic: subdomain.domain
        $parts = explode('.', $host);
        $tenant = null;

        if (count($parts) > 2) {
            $subdomain = $parts[0];
            $tenant = Tenant::where('subdomain', $subdomain)->first();
        }

        // fallback: full domain match
        if (!$tenant) {
            $tenant = Tenant::where('domain', $host)->first();
        }

        if ($tenant) {
            // Share tenant globally
            app()->instance(Tenant::class, $tenant);
            $request->attributes->set('tenant', $tenant);
        }

        return $next($request);
    }
}

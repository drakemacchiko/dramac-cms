<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantCachePrefix
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->get('tenant');
        
        if ($tenant) {
            config(['cache.prefix' => 'tenant_' . $tenant->id]);
        }

        return $next($request);
    }
}
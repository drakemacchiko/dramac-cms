<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureTenantAccess
{
    /**
     * Ensure user can only access their tenant's data
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $tenant = $request->attributes->get('tenant');

        // Super admins can access everything
        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        // Tenant users can only access their own tenant
        if ($tenant && $user->tenant_id !== $tenant->id) {
            abort(403, 'Access denied. You can only access your tenant\'s data.');
        }

        return $next($request);
    }
}
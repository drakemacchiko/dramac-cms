<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        // ... existing middleware
    ];

    protected $middlewareGroups = [
        'web' => [
            // ... existing web middleware
        ],

        'api' => [
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    protected $routeMiddleware = [
        'identify.tenant' => \App\Http\Middleware\IdentifyTenant::class,
        'role' => \App\Http\Middleware\CheckRole::class,
        'tenant.access' => \App\Http\Middleware\EnsureTenantAccess::class,
    ];
}

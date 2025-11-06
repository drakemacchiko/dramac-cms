<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'identify.tenant' => \App\Http\Middleware\IdentifyTenant::class,
            'tenant.access' => \App\Http\Middleware\EnsureTenantAccess::class,
            'role' => \App\Http\Middleware\CheckRole::class,
            'cache.response' => \App\Http\Middleware\CacheResponse::class,
            'tenant.cache' => \App\Http\Middleware\SetTenantCachePrefix::class,
        ]);
    })
    ->withProviders([
        App\Providers\AppServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\FilamentPanelProvider::class,
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
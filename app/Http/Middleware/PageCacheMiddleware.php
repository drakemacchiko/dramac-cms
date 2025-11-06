<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PageCacheMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, int $ttl = 3600): Response
    {
        // Only cache GET requests
        if ($request->method() !== 'GET') {
            return $next($request);
        }

        // Don't cache authenticated requests
        if ($request->user()) {
            return $next($request);
        }

        // Don't cache if there are query parameters (like search)
        if ($request->query()) {
            return $next($request);
        }

        $tenant = $request->get('tenant');
        $cacheKey = $this->getCacheKey($request, $tenant);
        
        // Check if we have a cached response
        if (Cache::has($cacheKey)) {
            $cachedResponse = Cache::get($cacheKey);
            
            return response($cachedResponse['content'], $cachedResponse['status'])
                ->withHeaders($cachedResponse['headers'] ?? [])
                ->header('X-Cache', 'HIT')
                ->header('X-Cache-Key', $cacheKey)
                ->header('X-Cache-TTL', Cache::ttl($cacheKey));
        }

        $response = $next($request);

        // Only cache successful HTML responses
        if ($response->getStatusCode() === 200 && 
            str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            
            $cacheData = [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => [
                    'Content-Type' => $response->headers->get('Content-Type'),
                    'X-Cache' => 'MISS'
                ]
            ];

            Cache::put($cacheKey, $cacheData, $ttl);
            $response->header('X-Cache', 'MISS');
            $response->header('X-Cache-Key', $cacheKey);
        }

        return $response;
    }

    /**
     * Generate cache key for the request.
     */
    protected function getCacheKey(Request $request, $tenant = null): string
    {
        $tenantId = $tenant ? $tenant->id : 'no-tenant';
        $uri = $request->getRequestUri();
        
        return "page_cache:tenant:{$tenantId}:uri:" . md5($uri);
    }
}
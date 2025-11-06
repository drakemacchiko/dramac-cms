<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ApiCacheResponse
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

        $cacheKey = $this->getCacheKey($request);
        
        // Check if we have a cached response
        if (Cache::has($cacheKey)) {
            $cachedData = Cache::get($cacheKey);
            
            return response()->json($cachedData['data'], $cachedData['status'])
                ->withHeaders($cachedData['headers'] ?? [])
                ->header('X-Cache', 'HIT')
                ->header('X-Cache-TTL', Cache::ttl($cacheKey));
        }

        $response = $next($request);

        // Only cache successful responses
        if ($response->getStatusCode() === 200) {
            $cacheData = [
                'data' => json_decode($response->getContent(), true),
                'status' => $response->getStatusCode(),
                'headers' => [
                    'Content-Type' => 'application/json',
                    'X-Cache' => 'MISS'
                ]
            ];

            Cache::put($cacheKey, $cacheData, $ttl);
            $response->header('X-Cache', 'MISS');
        }

        return $response;
    }

    /**
     * Generate cache key for the request.
     */
    protected function getCacheKey(Request $request): string
    {
        $tenant = $request->get('tenant');
        $uri = $request->getRequestUri();
        $queryString = http_build_query($request->query());
        
        return 'api:cache:tenant:' . ($tenant->id ?? 'none') . ':' . md5($uri . $queryString);
    }
}
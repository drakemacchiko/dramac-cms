<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\CacheService;

class CacheResponse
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

        // Don't cache requests with query parameters (except search)
        if ($request->query() && !$request->has('search')) {
            return $next($request);
        }

        $tenant = $request->get('tenant');
        $cacheService = new CacheService($tenant);
        
        // Generate cache key from request
        $cacheKey = 'response.' . md5($request->fullUrl());
        
        // Try to get cached response
        $cachedResponse = $cacheService->remember($cacheKey, $ttl, function () use ($next, $request) {
            $response = $next($request);
            
            // Only cache successful responses
            if ($response->getStatusCode() === 200) {
                return [
                    'content' => $response->getContent(),
                    'headers' => $response->headers->all(),
                    'status' => $response->getStatusCode(),
                ];
            }
            
            return null;
        });

        if ($cachedResponse) {
            $response = response($cachedResponse['content'], $cachedResponse['status']);
            
            // Restore headers
            foreach ($cachedResponse['headers'] as $key => $value) {
                $response->headers->set($key, $value);
            }
            
            // Add cache header
            $response->headers->set('X-Cache', 'HIT');
            
            return $response;
        }

        $response = $next($request);
        $response->headers->set('X-Cache', 'MISS');
        
        return $response;
    }
}
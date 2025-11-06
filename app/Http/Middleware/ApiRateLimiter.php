<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ApiRateLimiter
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $limit = '60'): Response
    {
        $key = $this->resolveRequestSignature($request);
        
        if (RateLimiter::tooManyAttempts($key, $limit)) {
            $retryAfter = RateLimiter::availableIn($key);
            
            return response()->json([
                'error' => 'Rate limit exceeded',
                'message' => "Too many requests. Try again in {$retryAfter} seconds.",
                'retry_after' => $retryAfter
            ], 429);
        }

        RateLimiter::hit($key, 60);

        $response = $next($request);

        // Add rate limit headers
        $response->headers->set('X-RateLimit-Limit', $limit);
        $response->headers->set('X-RateLimit-Remaining', max(0, $limit - RateLimiter::attempts($key)));
        $response->headers->set('X-RateLimit-Reset', now()->addSeconds(60)->timestamp);

        return $response;
    }

    /**
     * Resolve the request signature for rate limiting.
     */
    protected function resolveRequestSignature(Request $request): string
    {
        $user = $request->user();
        $tenant = $request->get('tenant');
        
        if ($user) {
            return 'api:user:' . $user->id . ':tenant:' . ($tenant->id ?? 'none');
        }

        return 'api:ip:' . $request->ip() . ':tenant:' . ($tenant->id ?? 'none');
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResponseCompressionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only compress successful responses
        if (!$response->isSuccessful()) {
            return $response;
        }

        // Don't compress if already compressed
        if ($response->headers->has('Content-Encoding')) {
            return $response;
        }

        // Check if client accepts compression
        $acceptEncoding = $request->header('Accept-Encoding', '');
        
        // Get response content
        $content = $response->getContent();
        $originalSize = strlen($content);

        // Only compress if content is large enough and compressible
        if ($originalSize < 1024 || !$this->isCompressibleContent($response)) {
            return $response;
        }

        // Try gzip compression first
        if (strpos($acceptEncoding, 'gzip') !== false && function_exists('gzencode')) {
            $compressed = gzencode($content, 6); // Compression level 6 for balance
            if ($compressed !== false) {
                $response->setContent($compressed);
                $response->headers->set('Content-Encoding', 'gzip');
                $response->headers->set('Vary', 'Accept-Encoding');
                $response->headers->set('X-Original-Size', $originalSize);
                $response->headers->set('X-Compressed-Size', strlen($compressed));
                return $response;
            }
        }

        // Fallback to deflate
        if (strpos($acceptEncoding, 'deflate') !== false && function_exists('gzdeflate')) {
            $compressed = gzdeflate($content, 6);
            if ($compressed !== false) {
                $response->setContent($compressed);
                $response->headers->set('Content-Encoding', 'deflate');
                $response->headers->set('Vary', 'Accept-Encoding');
                $response->headers->set('X-Original-Size', $originalSize);
                $response->headers->set('X-Compressed-Size', strlen($compressed));
                return $response;
            }
        }

        return $response;
    }

    /**
     * Check if the response content is compressible
     */
    protected function isCompressibleContent(Response $response): bool
    {
        $contentType = $response->headers->get('Content-Type', '');
        
        $compressibleTypes = [
            'text/html',
            'text/css',
            'text/javascript',
            'text/xml',
            'text/plain',
            'application/javascript',
            'application/json',
            'application/xml',
            'application/rss+xml',
            'application/atom+xml',
            'image/svg+xml',
        ];

        foreach ($compressibleTypes as $type) {
            if (strpos($contentType, $type) !== false) {
                return true;
            }
        }

        return false;
    }
}
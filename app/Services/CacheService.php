<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Http\Request;

class CacheService
{
    protected $tenant;
    protected $defaultTtl = 3600; // 1 hour

    public function __construct($tenant = null)
    {
        $this->tenant = $tenant;
    }

    /**
     * Generate cache key with tenant prefix
     */
    public function key(string $key): string
    {
        $tenantId = $this->tenant ? $this->tenant->id : 'global';
        return "tenant.{$tenantId}.{$key}";
    }

    /**
     * Remember cache with tenant-aware key
     */
    public function remember(string $key, $ttl, callable $callback)
    {
        return Cache::remember($this->key($key), $ttl, $callback);
    }

    /**
     * Forget cache with tenant-aware key
     */
    public function forget(string $key): bool
    {
        return Cache::forget($this->key($key));
    }

    /**
     * Flush all cache for a tenant
     */
    public function flushTenant(): void
    {
        if (!$this->tenant) {
            return;
        }

        $pattern = "tenant.{$this->tenant->id}.*";
        
        if (config('cache.default') === 'redis') {
            $keys = Redis::keys($pattern);
            if (!empty($keys)) {
                Redis::del($keys);
            }
        } else {
            // For other cache drivers, we'll use tags if available
            Cache::tags(["tenant_{$this->tenant->id}"])->flush();
        }
    }

    /**
     * Cache page content
     */
    public function cachePage(string $slug, $content, int $ttl = null): void
    {
        $ttl = $ttl ?: $this->defaultTtl;
        Cache::put($this->key("page.{$slug}"), $content, $ttl);
    }

    /**
     * Get cached page content
     */
    public function getCachedPage(string $slug)
    {
        return Cache::get($this->key("page.{$slug}"));
    }

    /**
     * Cache post content
     */
    public function cachePost(string $slug, $content, int $ttl = null): void
    {
        $ttl = $ttl ?: $this->defaultTtl;
        Cache::put($this->key("post.{$slug}"), $content, $ttl);
    }

    /**
     * Get cached post content
     */
    public function getCachedPost(string $slug)
    {
        return Cache::get($this->key("post.{$slug}"));
    }

    /**
     * Cache navigation menu
     */
    public function cacheNavigation($navigation, int $ttl = null): void
    {
        $ttl = $ttl ?: $this->defaultTtl * 2; // Cache navigation longer
        Cache::put($this->key('navigation'), $navigation, $ttl);
    }

    /**
     * Get cached navigation
     */
    public function getCachedNavigation()
    {
        return Cache::get($this->key('navigation'));
    }

    /**
     * Cache sitemap
     */
    public function cacheSitemap($sitemap, int $ttl = null): void
    {
        $ttl = $ttl ?: $this->defaultTtl * 24; // Cache sitemap for 24 hours
        Cache::put($this->key('sitemap'), $sitemap, $ttl);
    }

    /**
     * Get cached sitemap
     */
    public function getCachedSitemap()
    {
        return Cache::get($this->key('sitemap'));
    }

    /**
     * Invalidate content cache when content is updated
     */
    public function invalidateContent(string $type, string $slug): void
    {
        $this->forget("{$type}.{$slug}");
        $this->forget('navigation');
        $this->forget('sitemap');
        $this->forget('homepage');
        
        // Also clear API cache
        $this->forget("api.{$type}.{$slug}");
        $this->forget("api.{$type}.hierarchy");
    }

    /**
     * Cache database query results
     */
    public function cacheQuery(string $key, callable $query, int $ttl = null)
    {
        $ttl = $ttl ?: $this->defaultTtl;
        return $this->remember($key, $ttl, $query);
    }

    /**
     * Generate cache key for search results
     */
    public function searchKey(string $query, array $filters = []): string
    {
        $filterString = !empty($filters) ? '.' . md5(serialize($filters)) : '';
        return "search." . md5($query) . $filterString;
    }

    /**
     * Cache search results
     */
    public function cacheSearch(string $query, array $filters, $results, int $ttl = null): void
    {
        $ttl = $ttl ?: 900; // Cache searches for 15 minutes
        $key = $this->searchKey($query, $filters);
        Cache::put($this->key($key), $results, $ttl);
    }

    /**
     * Get cached search results
     */
    public function getCachedSearch(string $query, array $filters = [])
    {
        $key = $this->searchKey($query, $filters);
        return Cache::get($this->key($key));
    }
}
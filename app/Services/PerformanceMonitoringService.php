<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PerformanceMonitoringService
{
    protected array $metrics = [];
    protected float $startTime;

    public function __construct()
    {
        $this->startTime = microtime(true);
    }

    /**
     * Start timing a specific operation.
     */
    public function startTimer(string $operation): void
    {
        $this->metrics[$operation] = [
            'start_time' => microtime(true),
            'start_memory' => memory_get_usage(true),
        ];
    }

    /**
     * End timing for a specific operation.
     */
    public function endTimer(string $operation): void
    {
        if (!isset($this->metrics[$operation])) {
            return;
        }

        $this->metrics[$operation]['end_time'] = microtime(true);
        $this->metrics[$operation]['end_memory'] = memory_get_usage(true);
        $this->metrics[$operation]['duration'] = 
            $this->metrics[$operation]['end_time'] - $this->metrics[$operation]['start_time'];
        $this->metrics[$operation]['memory_used'] = 
            $this->metrics[$operation]['end_memory'] - $this->metrics[$operation]['start_memory'];
    }

    /**
     * Get performance metrics.
     */
    public function getMetrics(): array
    {
        $totalTime = microtime(true) - $this->startTime;
        $peakMemory = memory_get_peak_usage(true);
        $currentMemory = memory_get_usage(true);
        
        return [
            'total_time' => $totalTime,
            'peak_memory' => $peakMemory,
            'current_memory' => $currentMemory,
            'operations' => $this->metrics,
            'database_queries' => $this->getDatabaseMetrics(),
            'cache_metrics' => $this->getCacheMetrics(),
        ];
    }

    /**
     * Get database performance metrics.
     */
    protected function getDatabaseMetrics(): array
    {
        $queries = DB::getQueryLog();
        
        $totalTime = 0;
        $slowQueries = [];
        
        foreach ($queries as $query) {
            $totalTime += $query['time'];
            
            // Flag slow queries (over 100ms)
            if ($query['time'] > 100) {
                $slowQueries[] = [
                    'sql' => $query['query'],
                    'bindings' => $query['bindings'],
                    'time' => $query['time']
                ];
            }
        }

        return [
            'total_queries' => count($queries),
            'total_time' => $totalTime,
            'slow_queries' => $slowQueries,
            'avg_time' => count($queries) > 0 ? $totalTime / count($queries) : 0,
        ];
    }

    /**
     * Get cache performance metrics.
     */
    protected function getCacheMetrics(): array
    {
        $cacheHits = Cache::get('cache_hits', 0);
        $cacheMisses = Cache::get('cache_misses', 0);
        $totalRequests = $cacheHits + $cacheMisses;
        
        return [
            'hits' => $cacheHits,
            'misses' => $cacheMisses,
            'hit_rate' => $totalRequests > 0 ? ($cacheHits / $totalRequests) * 100 : 0,
        ];
    }

    /**
     * Log performance metrics.
     */
    public function logMetrics(string $context = 'general'): void
    {
        $metrics = $this->getMetrics();
        
        Log::info('Performance metrics', [
            'context' => $context,
            'metrics' => $metrics,
            'timestamp' => now()->toISOString(),
        ]);

        // Store aggregated metrics for reporting
        $this->storeAggregatedMetrics($context, $metrics);
    }

    /**
     * Store aggregated performance metrics.
     */
    protected function storeAggregatedMetrics(string $context, array $metrics): void
    {
        $cacheKey = "performance_metrics:{$context}:" . now()->format('Y-m-d-H');
        
        $existing = Cache::get($cacheKey, [
            'requests' => 0,
            'total_time' => 0,
            'total_memory' => 0,
            'total_queries' => 0,
            'slow_queries' => 0,
        ]);

        $aggregated = [
            'requests' => $existing['requests'] + 1,
            'total_time' => $existing['total_time'] + $metrics['total_time'],
            'total_memory' => max($existing['total_memory'], $metrics['peak_memory']),
            'total_queries' => $existing['total_queries'] + $metrics['database_queries']['total_queries'],
            'slow_queries' => $existing['slow_queries'] + count($metrics['database_queries']['slow_queries']),
            'avg_time' => ($existing['total_time'] + $metrics['total_time']) / ($existing['requests'] + 1),
        ];

        Cache::put($cacheKey, $aggregated, now()->addHours(25)); // Keep for 25 hours
    }

    /**
     * Get hourly performance report.
     */
    public function getHourlyReport(string $context = 'general', string $date = null): array
    {
        $date = $date ?: now()->format('Y-m-d');
        $report = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $cacheKey = "performance_metrics:{$context}:{$date}-" . sprintf('%02d', $hour);
            $metrics = Cache::get($cacheKey);
            
            if ($metrics) {
                $report[$hour] = $metrics;
            }
        }

        return $report;
    }

    /**
     * Check if performance is within acceptable limits.
     */
    public function isPerformanceAcceptable(array $thresholds = []): array
    {
        $metrics = $this->getMetrics();
        $defaultThresholds = [
            'max_time' => 2.0, // 2 seconds
            'max_memory' => 128 * 1024 * 1024, // 128MB
            'max_queries' => 50,
            'max_slow_queries' => 5,
        ];

        $thresholds = array_merge($defaultThresholds, $thresholds);
        $issues = [];

        if ($metrics['total_time'] > $thresholds['max_time']) {
            $issues[] = "Response time ({$metrics['total_time']}s) exceeds threshold ({$thresholds['max_time']}s)";
        }

        if ($metrics['peak_memory'] > $thresholds['max_memory']) {
            $memoryMb = round($metrics['peak_memory'] / (1024 * 1024), 2);
            $thresholdMb = round($thresholds['max_memory'] / (1024 * 1024), 2);
            $issues[] = "Memory usage ({$memoryMb}MB) exceeds threshold ({$thresholdMb}MB)";
        }

        if ($metrics['database_queries']['total_queries'] > $thresholds['max_queries']) {
            $issues[] = "Query count ({$metrics['database_queries']['total_queries']}) exceeds threshold ({$thresholds['max_queries']})";
        }

        if (count($metrics['database_queries']['slow_queries']) > $thresholds['max_slow_queries']) {
            $slowCount = count($metrics['database_queries']['slow_queries']);
            $issues[] = "Slow query count ({$slowCount}) exceeds threshold ({$thresholds['max_slow_queries']})";
        }

        return [
            'acceptable' => empty($issues),
            'issues' => $issues,
            'metrics' => $metrics,
        ];
    }
}
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PerformanceMonitoringService;
use App\Services\CacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class PerformanceReportCommand extends Command
{
    protected $signature = 'performance:report {--tenant=} {--days=7}';
    protected $description = 'Generate a performance report for the application';

    public function handle()
    {
        $tenantId = $this->option('tenant');
        $days = (int) $this->option('days');

        $this->info('🚀 Generating Performance Report...');
        $this->newLine();

        // Get performance metrics
        $monitoringService = app(PerformanceMonitoringService::class);
        
        // Application Performance
        $this->info('📊 Application Performance:');
        $this->line('--------------------------------');
        
        $avgResponseTime = $monitoringService->getAverageResponseTime($days);
        $slowQueries = $monitoringService->getSlowQueries($days);
        $errorRate = $monitoringService->getErrorRate($days);
        
        $this->line("Average Response Time: {$avgResponseTime}ms");
        $this->line("Slow Queries (>1s): {$slowQueries}");
        $this->line("Error Rate: {$errorRate}%");
        $this->newLine();

        // Cache Performance
        $this->info('💾 Cache Performance:');
        $this->line('--------------------------------');
        
        $cacheStats = $monitoringService->getCacheStats();
        $this->line("Hit Rate: {$cacheStats['hit_rate']}%");
        $this->line("Miss Rate: {$cacheStats['miss_rate']}%");
        $this->line("Evictions: {$cacheStats['evictions']}");
        
        if (config('cache.default') === 'redis') {
            try {
                $redis = Redis::connection();
                $info = $redis->info('memory');
                $this->line("Memory Usage: {$info['used_memory_human']}");
                $this->line("Connected Clients: {$info['connected_clients']}");
            } catch (\Exception $e) {
                $this->error("Redis connection error: {$e->getMessage()}");
            }
        }
        $this->newLine();

        // Database Performance
        $this->info('🗄️ Database Performance:');
        $this->line('--------------------------------');
        
        $dbStats = $monitoringService->getDatabaseStats($days);
        $this->line("Total Queries: {$dbStats['total_queries']}");
        $this->line("Average Query Time: {$dbStats['avg_query_time']}ms");
        $this->line("Slowest Query: {$dbStats['slowest_query']}ms");
        $this->newLine();

        // Memory Usage
        $this->info('🧠 Memory Usage:');
        $this->line('--------------------------------');
        
        $memoryUsage = memory_get_usage(true);
        $peakMemory = memory_get_peak_usage(true);
        
        $this->line("Current Usage: " . $this->formatBytes($memoryUsage));
        $this->line("Peak Usage: " . $this->formatBytes($peakMemory));
        $this->newLine();

        // Tenant-specific stats if requested
        if ($tenantId) {
            $this->info("🏢 Tenant {$tenantId} Performance:");
            $this->line('--------------------------------');
            
            $tenantStats = $monitoringService->getTenantStats($tenantId, $days);
            $this->line("Page Views: {$tenantStats['page_views']}");
            $this->line("API Requests: {$tenantStats['api_requests']}");
            $this->line("Cache Hit Rate: {$tenantStats['cache_hit_rate']}%");
            $this->newLine();
        }

        // Recommendations  
        $this->info('💡 Performance Recommendations:');
        $this->line('--------------------------------');
        
        $recommendations = $this->generateRecommendations([
            'avg_response_time' => $avgResponseTime,
            'error_rate' => $errorRate,
            'cache_hit_rate' => $cacheStats['hit_rate'],
            'slow_queries' => $slowQueries,
        ]);

        foreach ($recommendations as $recommendation) {
            $this->line("• {$recommendation}");
        }

        $this->newLine();
        $this->info('✅ Performance report generated successfully!');
    }

    protected function formatBytes($size, $precision = 2): string
    {
        $base = log($size, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }

    protected function generateRecommendations(array $metrics): array
    {
        $recommendations = [];

        if ($metrics['avg_response_time'] > 1000) {
            $recommendations[] = 'Consider enabling response caching for slow pages';
            $recommendations[] = 'Review database queries for optimization opportunities';
        }

        if ($metrics['error_rate'] > 5) {
            $recommendations[] = 'High error rate detected - review application logs';
            $recommendations[] = 'Consider implementing circuit breakers for external dependencies';
        }

        if ($metrics['cache_hit_rate'] < 70) {
            $recommendations[] = 'Cache hit rate is low - review caching strategy';
            $recommendations[] = 'Consider warming up critical caches during deployment';
        }

        if ($metrics['slow_queries'] > 10) {
            $recommendations[] = 'Multiple slow queries detected - review database indexes';
            $recommendations[] = 'Consider implementing query result caching';
        }

        if (empty($recommendations)) {
            $recommendations[] = 'Performance looks good! Consider setting up automated monitoring alerts';
        }

        return $recommendations;
    }
}
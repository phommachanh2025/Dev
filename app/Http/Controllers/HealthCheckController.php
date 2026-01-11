<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class HealthCheckController extends Controller
{
    public function check()
    {
        $health = [
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
            'checks' => []
        ];

        // 1. Database Check
        try {
            DB::connection()->getPdo();
            $health['checks']['database'] = [
                'status' => 'healthy',
                'message' => 'Database connection successful'
            ];
        } catch (\Exception $e) {
            $health['status'] = 'unhealthy';
            $health['checks']['database'] = [
                'status' => 'unhealthy',
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
        }

        // 2. Cache Check
        try {
            Cache::put('health_check', 'test', 10);
            $value = Cache::get('health_check');
            if ($value === 'test') {
                $health['checks']['cache'] = [
                    'status' => 'healthy',
                    'message' => 'Cache is working'
                ];
            } else {
                throw new \Exception('Cache value mismatch');
            }
        } catch (\Exception $e) {
            $health['checks']['cache'] = [
                'status' => 'warning',
                'message' => 'Cache not functioning: ' . $e->getMessage()
            ];
        }

        // 3. Disk Space Check
        $diskFree = disk_free_space(storage_path());
        $diskTotal = disk_total_space(storage_path());
        $diskUsedPercent = 100 - (($diskFree / $diskTotal) * 100);

        $health['checks']['disk'] = [
            'status' => $diskUsedPercent > 90 ? 'warning' : 'healthy',
            'message' => sprintf('Disk usage: %.2f%%', $diskUsedPercent),
            'free_space_mb' => round($diskFree / 1024 / 1024, 2),
            'total_space_mb' => round($diskTotal / 1024 / 1024, 2)
        ];

        if ($diskUsedPercent > 90) {
            $health['status'] = 'warning';
        }

        // 4. Queue Check (optional - only if using database queue)
        try {
            if (config('queue.default') === 'database') {
                $failedJobs = DB::table('failed_jobs')->count();
                $health['checks']['queue'] = [
                    'status' => $failedJobs > 100 ? 'warning' : 'healthy',
                    'message' => "Failed jobs: {$failedJobs}",
                    'failed_jobs' => $failedJobs
                ];
            }
        } catch (\Exception $e) {
            $health['checks']['queue'] = [
                'status' => 'info',
                'message' => 'Queue not configured or not using database driver'
            ];
        }

        $statusCode = $health['status'] === 'healthy' ? 200 :
                     ($health['status'] === 'warning' ? 200 : 503);

        return response()->json($health, $statusCode);
    }
}

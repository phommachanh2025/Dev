<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Log an audit event
     *
     * @param string $model Model name
     * @param int|null $modelId Model ID
     * @param string $action Action performed (created, updated, deleted, etc.)
     * @param array|null $oldValues Old values before change
     * @param array|null $newValues New values after change
     * @param string|null $description Additional description
     * @return AuditLog|null
     */
    public static function log(
        string $model,
        ?int $modelId,
        string $action,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $description = null
    ): ?AuditLog {
        try {
            return AuditLog::create([
                'user_id' => Auth::id(),
                'model' => $model,
                'model_id' => $modelId,
                'action' => $action,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'description' => $description,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'performed_at' => now(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Audit logging failed', [
                'error' => $e->getMessage(),
                'model' => $model,
                'action' => $action
            ]);
            return null;
        }
    }

    /**
     * Log a model creation
     */
    public static function logCreated(string $model, int $modelId, array $values, ?string $description = null): ?AuditLog
    {
        return self::log($model, $modelId, 'created', null, $values, $description);
    }

    /**
     * Log a model update
     */
    public static function logUpdated(string $model, int $modelId, array $oldValues, array $newValues, ?string $description = null): ?AuditLog
    {
        return self::log($model, $modelId, 'updated', $oldValues, $newValues, $description);
    }

    /**
     * Log a model deletion
     */
    public static function logDeleted(string $model, int $modelId, array $oldValues, ?string $description = null): ?AuditLog
    {
        return self::log($model, $modelId, 'deleted', $oldValues, null, $description);
    }

    /**
     * Log a login event
     */
    public static function logLogin(int $userId, bool $success = true): ?AuditLog
    {
        return self::log(
            'User',
            $userId,
            $success ? 'login' : 'login_failed',
            null,
            null,
            $success ? 'User logged in successfully' : 'Login attempt failed'
        );
    }

    /**
     * Log a logout event
     */
    public static function logLogout(int $userId): ?AuditLog
    {
        return self::log(
            'User',
            $userId,
            'logout',
            null,
            null,
            'User logged out'
        );
    }

    /**
     * Log an approval action
     */
    public static function logApproval(string $model, int $modelId, string $status, ?string $comments = null): ?AuditLog
    {
        return self::log(
            $model,
            $modelId,
            'approval',
            null,
            ['status' => $status, 'comments' => $comments],
            "Status changed to: {$status}"
        );
    }

    /**
     * Log a critical security event
     */
    public static function logSecurityEvent(string $event, ?string $description = null): ?AuditLog
    {
        return self::log(
            'Security',
            null,
            $event,
            null,
            null,
            $description
        );
    }

    /**
     * Get audit logs for a specific model
     */
    public static function getLogsFor(string $model, ?int $modelId = null)
    {
        $query = AuditLog::where('model', $model);

        if ($modelId) {
            $query->where('model_id', $modelId);
        }

        return $query->with('user')
            ->orderBy('performed_at', 'desc')
            ->get();
    }

    /**
     * Get user activity logs
     */
    public static function getUserActivity(int $userId, int $limit = 50)
    {
        return AuditLog::where('user_id', $userId)
            ->orderBy('performed_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Cleanup old audit logs (called from scheduler)
     */
    public static function cleanupOldLogs(int $daysToKeep = 365): int
    {
        $cutoffDate = now()->subDays($daysToKeep);

        return AuditLog::where('performed_at', '<', $cutoffDate)->delete();
    }
}

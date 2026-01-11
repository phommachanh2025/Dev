<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;

class AuditMiddleware
{
    /**
     * Critical routes that should always be audited
     */
    protected $criticalRoutes = [
        'users.store',
        'users.update',
        'users.destroy',
        'payroll.approve',
        'payroll.store',
        'payroll.update',
        'leave-requests.approve',
        'leave-requests.reject',
        'employees.destroy',
        'roles.store',
        'roles.update',
        'roles.destroy',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only audit authenticated requests
        if (!Auth::check()) {
            return $response;
        }

        // Only audit successful requests (2xx status codes)
        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            return $response;
        }

        // Get the route name
        $routeName = $request->route()?->getName();

        // Audit critical routes
        if ($routeName && $this->shouldAudit($routeName, $request)) {
            $this->auditRequest($request, $routeName);
        }

        return $response;
    }

    /**
     * Determine if the request should be audited
     */
    protected function shouldAudit(string $routeName, Request $request): bool
    {
        // Always audit critical routes
        if (in_array($routeName, $this->criticalRoutes)) {
            return true;
        }

        // Audit POST, PUT, PATCH, DELETE methods for specific patterns
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            // Audit if route contains these patterns
            $patterns = ['store', 'update', 'destroy', 'delete', 'approve', 'reject'];

            foreach ($patterns as $pattern) {
                if (str_contains($routeName, $pattern)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Audit the request
     */
    protected function auditRequest(Request $request, string $routeName): void
    {
        try {
            $method = $request->method();
            $modelName = $this->extractModelName($routeName);
            $modelId = $request->route('id') ?? $request->route($modelName) ?? null;

            // Extract action from route name
            $action = $this->extractAction($routeName, $method);

            // Get relevant data (exclude sensitive fields)
            $data = $this->sanitizeData($request->all());

            // Determine old/new values based on action
            $oldValues = null;
            $newValues = null;

            if (in_array($action, ['created', 'store'])) {
                $newValues = $data;
                $action = 'created';
            } elseif (in_array($action, ['updated', 'update'])) {
                $newValues = $data;
                $action = 'updated';
            } elseif (in_array($action, ['deleted', 'destroy'])) {
                $action = 'deleted';
            } elseif (in_array($action, ['approved', 'approve'])) {
                $newValues = ['status' => 'approved'];
                $action = 'approved';
            } elseif (in_array($action, ['rejected', 'reject'])) {
                $newValues = ['status' => 'rejected'];
                $action = 'rejected';
            }

            $description = $this->buildDescription($routeName, $action, $modelName);

            AuditService::log(
                $modelName,
                $modelId,
                $action,
                $oldValues,
                $newValues,
                $description
            );

        } catch (\Exception $e) {
            // Don't break the request flow if audit fails
            \Log::error('Audit middleware failed', [
                'error' => $e->getMessage(),
                'route' => $routeName
            ]);
        }
    }

    /**
     * Extract model name from route
     */
    protected function extractModelName(string $routeName): string
    {
        $parts = explode('.', $routeName);
        return ucfirst(str_replace('-', '', $parts[0]));
    }

    /**
     * Extract action from route and method
     */
    protected function extractAction(string $routeName, string $method): string
    {
        $parts = explode('.', $routeName);
        $action = end($parts);

        // Map HTTP methods to actions
        $methodMap = [
            'POST' => 'created',
            'PUT' => 'updated',
            'PATCH' => 'updated',
            'DELETE' => 'deleted',
        ];

        return $action === 'store' || $action === 'update' || $action === 'destroy'
            ? ($methodMap[$method] ?? $action)
            : $action;
    }

    /**
     * Build a human-readable description
     */
    protected function buildDescription(string $routeName, string $action, string $modelName): string
    {
        return sprintf(
            '%s %s via %s',
            ucfirst($action),
            $modelName,
            $routeName
        );
    }

    /**
     * Remove sensitive data before logging
     */
    protected function sanitizeData(array $data): array
    {
        $sensitiveFields = [
            'password',
            'password_confirmation',
            'current_password',
            'new_password',
            'token',
            'api_token',
            '_token',
            'remember_token',
            'two_factor_secret',
            'two_factor_recovery_codes',
        ];

        foreach ($sensitiveFields as $field) {
            unset($data[$field]);
        }

        return $data;
    }
}

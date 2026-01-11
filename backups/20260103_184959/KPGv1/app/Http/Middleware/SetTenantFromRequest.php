<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\TenantService;

class SetTenantFromRequest
{
    public function __construct(protected TenantService $tenantService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $tenant = auth()->user()->tenant;
            if ($tenant) {
                $this->tenantService->setCurrentTenant($tenant);
            }
        }

        return $next($request);
    }
}

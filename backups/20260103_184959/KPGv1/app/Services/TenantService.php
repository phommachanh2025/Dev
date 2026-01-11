<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Database\DatabaseManager;

class TenantService
{
    protected DatabaseManager $db;

    public function __construct(DatabaseManager $db)
    {
        $this->db = $db;
    }

    public function createTenant(array $data): Tenant
    {
        $tenant = Tenant::create($data);
        
        // Create database for tenant
        try {
            $this->createTenantDatabase($tenant->database_name);
        } catch (\Exception $e) {
            $tenant->delete();
            throw $e;
        }

        return $tenant;
    }

    public function createTenantDatabase(string $dbName): void
    {
        $this->db->statement("CREATE DATABASE IF NOT EXISTS `{$dbName}`");
    }

    public function dropTenantDatabase(string $dbName): void
    {
        $this->db->statement("DROP DATABASE IF EXISTS `{$dbName}`");
    }

    public function getCurrentTenant(): ?Tenant
    {
        return auth()->user()?->tenant ?? null;
    }

    public function resolveTenantByDomain(string $domain): ?Tenant
    {
        return Tenant::where('domain', $domain)->first();
    }

    public function setCurrentTenant(Tenant $tenant): void
    {
        session(['current_tenant_id' => $tenant->id]);
        config(['app.current_tenant_id' => $tenant->id]);
    }
}

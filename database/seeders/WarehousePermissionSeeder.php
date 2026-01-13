<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class WarehousePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Warehouse Management Permissions
        $permissions = [
            // Warehouse permissions
            'view_warehouses',
            'create_warehouses',
            'edit_warehouses',
            'delete_warehouses',
            'manage_warehouses',

            // Inventory permissions
            'view_inventory',
            'create_inventory',
            'edit_inventory',
            'delete_inventory',
            'manage_inventory',

            // Stock Movement permissions
            'view_stock_movements',
            'create_stock_movements',
            'approve_stock_movements',
            'manage_stock_movements',

            // Stock Adjustment permissions
            'view_stock_adjustments',
            'create_stock_adjustments',
            'approve_stock_adjustments',
            'manage_stock_adjustments',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web'
            ]);
        }

        $this->command->info('✅ Created 18 Warehouse Management permissions');

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    /**
     * Assign permissions to roles
     */
    private function assignPermissionsToRoles(): void
    {
        // Admin - All permissions
        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            $allPermissions = Permission::whereIn('name', [
                'view_warehouses', 'create_warehouses', 'edit_warehouses', 'delete_warehouses', 'manage_warehouses',
                'view_inventory', 'create_inventory', 'edit_inventory', 'delete_inventory', 'manage_inventory',
                'view_stock_movements', 'create_stock_movements', 'approve_stock_movements', 'manage_stock_movements',
                'view_stock_adjustments', 'create_stock_adjustments', 'approve_stock_adjustments', 'manage_stock_adjustments',
            ])->get();
            $adminRole->syncPermissions($adminRole->permissions->merge($allPermissions));
            $this->command->info('✅ Assigned all warehouse permissions to Admin role');
        }

        // HR Manager - View and limited management
        $hrManagerRole = Role::where('name', 'HR Manager')->first();
        if ($hrManagerRole) {
            $hrPermissions = Permission::whereIn('name', [
                'view_warehouses', 'view_inventory', 'view_stock_movements', 'view_stock_adjustments',
            ])->get();
            $hrManagerRole->syncPermissions($hrManagerRole->permissions->merge($hrPermissions));
            $this->command->info('✅ Assigned view permissions to HR Manager role');
        }

        // Create Warehouse Manager role if it doesn't exist
        $warehouseManagerRole = Role::firstOrCreate([
            'name' => 'Warehouse Manager',
            'guard_name' => 'web'
        ]);

        $warehouseManagerPermissions = Permission::whereIn('name', [
            'view_warehouses', 'create_warehouses', 'edit_warehouses',
            'view_inventory', 'create_inventory', 'edit_inventory', 'manage_inventory',
            'view_stock_movements', 'create_stock_movements', 'approve_stock_movements', 'manage_stock_movements',
            'view_stock_adjustments', 'create_stock_adjustments', 'approve_stock_adjustments',
        ])->get();
        $warehouseManagerRole->syncPermissions($warehouseManagerPermissions);
        $this->command->info('✅ Created/Updated Warehouse Manager role with permissions');

        // Create Warehouse Staff role if it doesn't exist
        $warehouseStaffRole = Role::firstOrCreate([
            'name' => 'Warehouse Staff',
            'guard_name' => 'web'
        ]);

        $warehouseStaffPermissions = Permission::whereIn('name', [
            'view_warehouses',
            'view_inventory', 'create_inventory',
            'view_stock_movements', 'create_stock_movements',
            'view_stock_adjustments', 'create_stock_adjustments',
        ])->get();
        $warehouseStaffRole->syncPermissions($warehouseStaffPermissions);
        $this->command->info('✅ Created/Updated Warehouse Staff role with permissions');
    }
}

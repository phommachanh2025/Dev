<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Dashboard
            'view_dashboard',
            
            // Employee Management
            'view_employees',
            'create_employees',
            'edit_employees',
            'delete_employees',
            'manage_employees',
            
            // Department Management
            'view_departments',
            'create_departments',
            'edit_departments',
            'delete_departments',
            'manage_departments',
            
            // Attendance Management
            'view_attendance',
            'create_attendance',
            'edit_attendance',
            'delete_attendance',
            'manage_attendance',
            
            // Leave Management
            'view_leave_requests',
            'create_leave_requests',
            'edit_leave_requests',
            'delete_leave_requests',
            'approve_leave_requests',
            'manage_leave_requests',
            
            // Payroll Management
            'view_payroll',
            'create_payroll',
            'edit_payroll',
            'delete_payroll',
            'approve_payroll',
            'manage_payroll',
            
            // Performance Management
            'view_performance_reviews',
            'create_performance_reviews',
            'edit_performance_reviews',
            'delete_performance_reviews',
            'manage_performance_reviews',
            
            // Training Management
            'view_training',
            'create_training',
            'edit_training',
            'delete_training',
            'manage_training',
            
            // Document Management
            'view_documents',
            'upload_documents',
            'edit_documents',
            'delete_documents',
            'manage_documents',
            
            // User Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_users',
            
            // Reports
            'view_reports',
            'generate_reports',
            'export_reports',
            
            // Settings
            'view_settings',
            'edit_settings',
            'manage_settings',
            
            // Role & Permission Management
            'view_roles',
            'create_roles',
            'edit_roles',
            'delete_roles',
            'assign_roles',
            'view_permissions',
            'create_permissions',
            'edit_permissions',
            'delete_permissions',
            'assign_permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $hrManagerRole = Role::firstOrCreate(['name' => 'hr_manager']);
        $hrStaffRole = Role::firstOrCreate(['name' => 'hr_staff']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);
        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);

        // Assign permissions to roles
        
        // Admin - Full access to everything including role management
        $adminRole->givePermissionTo(Permission::all());
        
        // HR Manager - Full HR access
        $hrManagerPermissions = [
            'view_dashboard',
            'view_employees', 'create_employees', 'edit_employees', 'delete_employees', 'manage_employees',
            'view_departments', 'create_departments', 'edit_departments', 'delete_departments', 'manage_departments',
            'view_attendance', 'create_attendance', 'edit_attendance', 'delete_attendance', 'manage_attendance',
            'view_leave_requests', 'create_leave_requests', 'edit_leave_requests', 'approve_leave_requests', 'manage_leave_requests',
            'view_payroll', 'create_payroll', 'edit_payroll', 'approve_payroll', 'manage_payroll',
            'view_performance_reviews', 'create_performance_reviews', 'edit_performance_reviews', 'manage_performance_reviews',
            'view_training', 'create_training', 'edit_training', 'manage_training',
            'view_documents', 'upload_documents', 'edit_documents', 'manage_documents',
            'view_users', 'create_users', 'edit_users',
            'view_reports', 'generate_reports', 'export_reports',
            'view_settings', 'edit_settings',
        ];
        $hrManagerRole->givePermissionTo($hrManagerPermissions);
        
        // HR Staff - Limited HR access
        $hrStaffPermissions = [
            'view_dashboard',
            'view_employees', 'create_employees', 'edit_employees', 'manage_employees',
            'view_departments',
            'view_attendance', 'create_attendance', 'edit_attendance', 'manage_attendance',
            'view_leave_requests', 'manage_leave_requests',
            'view_payroll', 'create_payroll',
            'view_performance_reviews',
            'view_training', 'manage_training',
            'view_documents', 'upload_documents', 'edit_documents', 'manage_documents',
            'view_reports',
        ];
        $hrStaffRole->givePermissionTo($hrStaffPermissions);
        
        // Manager - Team management permissions
        $managerPermissions = [
            'view_dashboard',
            'view_employees',
            'view_departments',
            'view_attendance',
            'view_leave_requests', 'approve_leave_requests',
            'view_payroll',
            'view_performance_reviews', 'create_performance_reviews', 'edit_performance_reviews',
            'view_training',
            'view_documents',
            'view_reports',
        ];
        $managerRole->givePermissionTo($managerPermissions);
        
        // Employee - Self-service permissions
        $employeePermissions = [
            'view_dashboard',
            'view_employees',
            'view_departments',
            'view_attendance',
            'create_leave_requests',
            'view_payroll',
            'view_performance_reviews',
            'view_training',
            'view_documents',
        ];
        $employeeRole->givePermissionTo($employeePermissions);
        
        // Viewer - Read-only access
        $viewerPermissions = [
            'view_dashboard',
            'view_employees',
            'view_departments',
            'view_attendance',
            'view_leave_requests',
            'view_payroll',
            'view_performance_reviews',
            'view_training',
            'view_documents',
            'view_reports',
        ];
        $viewerRole->givePermissionTo($viewerPermissions);

        // Assign admin role to existing admin user
        $adminUser = User::where('email', 'admin@laodevtech.com')->first();
        if ($adminUser) {
            $adminUser->assignRole('admin');
        }

        // Assign hr_manager role to existing hr user
        $hrUser = User::where('email', 'hr@laodevtech.com')->first();
        if ($hrUser) {
            $hrUser->assignRole('hr_manager');
        }
    }
}
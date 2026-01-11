<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Department;

class FixUserEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // Find admin user
        $adminUser = User::where('email', 'admin@admin.com')->first();
        
        if ($adminUser && !$adminUser->employee) {
            // Ensure we have at least one department
            $department = Department::first();
            if (!$department) {
                $department = Department::create([
                    'name' => 'Administration',
                    'description' => 'Administrative Department',
                    'status' => 'active'
                ]);
            }
            
            // Create employee record for admin user
            Employee::create([
                'user_id' => $adminUser->id,
                'employee_code' => 'EMP-ADMIN-001',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'email' => 'admin@admin.com',
                'phone' => '020-1234-5678',
                'hire_date' => now(),
                'job_title' => 'System Administrator',
                'department_id' => $department->id,
                'salary_amount' => 5000000.00,
                'salary_currency' => 'LAK',
                'status' => 'active'
            ]);
            
            echo "Employee record created for admin user\n";
        }
        
        // Check all users and create employee records if missing
        $usersWithoutEmployee = User::whereDoesntHave('employee')->get();
        
        foreach ($usersWithoutEmployee as $user) {
            $department = Department::first();
            if (!$department) {
                $department = Department::create([
                    'name' => 'General',
                    'description' => 'General Department',
                    'status' => 'active'
                ]);
            }
            
            Employee::create([
                'user_id' => $user->id,
                'employee_code' => 'EMP-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                'first_name' => $user->name ?? 'User',
                'last_name' => $user->id,
                'email' => $user->email,
                'phone' => '020-0000-0000',
                'hire_date' => now(),
                'job_title' => 'Employee',
                'department_id' => $department->id,
                'salary_amount' => 3000000.00,
                'salary_currency' => 'LAK',
                'status' => 'active'
            ]);
            
            echo "Employee record created for user: {$user->email}\n";
        }
    }
}
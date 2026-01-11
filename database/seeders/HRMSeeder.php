<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveType;
use Illuminate\Support\Facades\Hash;

class HRMSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User (or use existing)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@laodevtech.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make('password'),
                'phone' => '020-5555555',
                'address' => 'Vientiane, Laos',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Create HR Manager User (or use existing)
        $hrManagerUser = User::firstOrCreate(
            ['email' => 'hr@laodevtech.com'],
            [
                'first_name' => 'HR',
                'last_name' => 'Manager',
                'password' => Hash::make('password'),
                'phone' => '020-6666666',
                'address' => 'Vientiane, Laos',
                'role' => 'hr_manager',
                'is_active' => true,
            ]
        );

        // Create Departments
        $hrDept = Department::firstOrCreate(
            ['name' => 'Human Resources'],
            ['description' => 'Manages employee relations and policies', 'is_active' => true]
        );

        $itDept = Department::firstOrCreate(
            ['name' => 'Information Technology'],
            ['description' => 'Technology and systems management', 'is_active' => true]
        );

        $financeDept = Department::firstOrCreate(
            ['name' => 'Finance'],
            ['description' => 'Financial planning and accounting', 'is_active' => true]
        );

        $operationsDept = Department::firstOrCreate(
            ['name' => 'Operations'],
            ['description' => 'Daily business operations', 'is_active' => true]
        );

        // Create Employees
        $hrManager = Employee::create([
            'employee_code' => 'EMP0' . rand(1000, 9999),
            'user_id' => $hrManagerUser->id,
            'first_name' => 'HR',
            'last_name' => 'Manager',
            'phone' => '020-6666666',
            'email' => 'hr@laodevtech.com',
            'address' => 'Vientiane, Laos',
            'province' => 'Vientiane',
            'hire_date' => '2024-01-15',
            'job_title' => 'HR Manager',
            'department_id' => $hrDept->id,
            'employment_type' => 'permanent',
            'salary_amount' => 15000000,
            'salary_currency' => 'LAK',
            'status' => 'active',
        ]);

        $itEmployee = Employee::firstOrCreate(
            ['employee_code' => 'EMP002'],
            [
                'first_name' => 'Somchai',
                'last_name' => 'Vongphachanh',
                'phone' => '020-7777777',
                'email' => 'somchai@laodevtech.com',
                'address' => 'Ban Nongbone, Xaysettha District',
                'province' => 'Vientiane',
                'hire_date' => '2024-02-01',
                'job_title' => 'IT Specialist',
                'department_id' => $itDept->id,
                'employment_type' => 'permanent',
                'salary_amount' => 12000000,
            'salary_currency' => 'LAK',
            'status' => 'active',
        ]);

        $financeEmployee = Employee::firstOrCreate(
            ['employee_code' => 'EMP003'],
            [
                'first_name' => 'Bounmy',
                'last_name' => 'Souphanouvong',
                'phone' => '020-8888888',
                'email' => 'bounmy@laodevtech.com',
                'address' => 'Ban Phonxay, Chanthabouly District',
                'province' => 'Vientiane',
                'hire_date' => '2024-03-01',
                'job_title' => 'Accountant',
                'department_id' => $financeDept->id,
                'employment_type' => 'permanent',
                'salary_amount' => 10000000,
                'salary_currency' => 'LAK',
                'status' => 'active',
            ]
        );

        // Update department managers
        $hrDept->update(['manager_id' => $hrManager->id]);

        // Create Leave Types
        LeaveType::firstOrCreate(
            ['name' => 'Annual Leave'],
            [
                'description' => 'Yearly vacation leave',
                'days_per_year' => 21,
                'is_paid' => true,
                'requires_approval' => true,
                'is_active' => true,
            ]
        );

        LeaveType::firstOrCreate(
            ['name' => 'Sick Leave'],
            [
                'description' => 'Medical leave for illness',
                'days_per_year' => 14,
                'is_paid' => true,
            ]
        );

        LeaveType::firstOrCreate(
            ['name' => 'Maternity Leave'],
            [
                'description' => 'Leave for new mothers',
                'days_per_year' => 90,
                'is_paid' => true,
                'requires_approval' => true,
                'is_active' => true,
            ]
        );

        LeaveType::firstOrCreate(
            ['name' => 'Paternity Leave'],
            [
                'description' => 'Leave for new fathers',
                'days_per_year' => 7,
                'is_paid' => true,
                'requires_approval' => true,
                'is_active' => true,
            ]
        );

        LeaveType::firstOrCreate(
            ['name' => 'Personal Leave'],
            [
                'description' => 'Personal time off',
                'days_per_year' => 5,
                'is_paid' => false,
                'requires_approval' => true,
                'is_active' => true,
            ]
        );
    }
}
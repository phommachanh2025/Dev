<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Department;

class FixAdminSeeder extends Seeder
{
    public function run(): void
    {
        echo "Fixing admin user employee relationship...\n";
        
        $adminUser = User::where('email', 'admin@laodevtech.com')->first();
        $hrDept = Department::where('name', 'Human Resources')->first();
        $existingEmp = Employee::where('employee_code', 'EMP001')->first();

        if ($existingEmp && $adminUser) {
            $existingEmp->update(['user_id' => $adminUser->id]);
            echo "Updated EMP001 to link with admin user!\n";
        } else if ($adminUser && $hrDept && !$adminUser->employee) {
            // Create new employee record
            Employee::create([
                'employee_code' => 'ADMIN001',
                'user_id' => $adminUser->id,
                'first_name' => $adminUser->first_name,
                'last_name' => $adminUser->last_name,
                'phone' => $adminUser->phone ?? '020-5555555',
                'email' => $adminUser->email,
                'address' => $adminUser->address ?? 'Vientiane, Laos',
                'province' => 'ວຽງຈັນ',
                'hire_date' => '2024-01-01',
                'job_title' => 'System Administrator',
                'department_id' => $hrDept->id,
                'employment_type' => 'permanent',
                'salary_amount' => 20000000,
                'salary_currency' => 'LAK',
                'status' => 'active',
                'date_of_birth' => '1980-01-01',
                'gender' => 'male',
                'national_id' => '1234567890',
                'emergency_contact_name' => 'Emergency Contact',
                'emergency_contact_phone' => '020-6666666',
            ]);
            echo "Created new admin employee record!\n";
        } else {
            echo "Could not fix admin relationship\n";
        }
    }
}
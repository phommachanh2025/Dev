<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;

class AssignDepartmentManagersSeeder extends Seeder
{
    public function run(): void
    {
        echo "Assigning managers to departments...\n\n";

        // Get all departments that need managers
        $departments = Department::whereNull('manager_id')->get();

        foreach ($departments as $department) {
            // Find employees in this department
            $employees = Employee::where('department_id', $department->id)
                              ->whereHas('user') // Make sure they have user accounts
                              ->get();
            
            if ($employees->count() > 0) {
                // Pick the first employee as manager, or create a dedicated manager role
                $manager = $employees->first();
                
                // Update department to assign manager
                $department->update(['manager_id' => $manager->id]);
                
                // Update the employee's user role to be a manager
                if ($manager->user && $manager->user->role === 'employee') {
                    $manager->user->update(['role' => 'manager']);
                    echo "✅ Assigned {$manager->first_name} {$manager->last_name} as Manager of {$department->name}\n";
                    echo "   Updated role from 'employee' to 'manager'\n";
                } else {
                    echo "✅ Assigned {$manager->first_name} {$manager->last_name} as Manager of {$department->name}\n";
                    echo "   Current role: {$manager->user->role}\n";
                }
                
                // Update employee job title if needed
                if (!str_contains(strtolower($manager->job_title), 'manager')) {
                    $manager->update(['job_title' => $manager->job_title . ' Manager']);
                    echo "   Updated job title to: {$manager->job_title}\n";
                }
                
                echo "\n";
            } else {
                echo "❌ No employees found in {$department->name} to assign as manager\n\n";
            }
        }

        // Special handling for IT department - make sure we have good structure
        $itDept = Department::where('name', 'LIKE', '%ໄອທີ%')->first();
        if ($itDept) {
            // Create a dedicated IT Manager if needed
            $this->createDedicatedITManager($itDept);
        }

        echo "\n=== FINAL DEPARTMENT STRUCTURE ===\n\n";
        
        $allDepts = Department::with('manager.user')->get();
        foreach ($allDepts as $dept) {
            echo "🏢 {$dept->name}\n";
            if ($dept->manager) {
                echo "   👨‍💼 Manager: {$dept->manager->first_name} {$dept->manager->last_name}\n";
                echo "   📧 Email: {$dept->manager->user->email}\n";
                echo "   🎭 Role: {$dept->manager->user->role}\n";
            } else {
                echo "   ❌ No manager assigned\n";
            }
            echo "\n";
        }
    }

    private function createDedicatedITManager($itDept)
    {
        // Find an IT employee to promote
        $itEmployees = Employee::where('department_id', $itDept->id)
                             ->whereHas('user')
                             ->get();
        
        if ($itEmployees->count() > 0) {
            $manager = $itEmployees->first();
            
            // Update to be a proper IT Manager
            $manager->update([
                'job_title' => 'IT Manager',
            ]);
            
            $manager->user->update([
                'role' => 'manager'
            ]);
            
            $itDept->update(['manager_id' => $manager->id]);
            
            echo "🔧 Special IT Manager setup completed for {$manager->first_name} {$manager->last_name}\n";
        }
    }
}
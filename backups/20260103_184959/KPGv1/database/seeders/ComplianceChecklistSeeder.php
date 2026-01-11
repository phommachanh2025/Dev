<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ComplianceChecklist;
use App\Models\User;

class ComplianceChecklistSeeder extends Seeder
{
    public function run(): void
    {
        $employees = User::where('role', 'employee')->limit(3)->get();

        foreach ($employees as $employee) {
            ComplianceChecklist::create([
                'employee_id' => $employee->id,
                'checklist_name' => 'Onboarding Checklist',
                'description' => 'Complete onboarding process for new employee',
                'type' => 'onboarding',
                'items' => [
                    ['id' => 1, 'title' => 'Complete HR orientation', 'completed' => true],
                    ['id' => 2, 'title' => 'IT equipment setup', 'completed' => true],
                    ['id' => 3, 'title' => 'Department introduction', 'completed' => true],
                    ['id' => 4, 'title' => 'Sign employment contract', 'completed' => true],
                    ['id' => 5, 'title' => 'Training initiation', 'completed' => false],
                ],
                'completion_percentage' => 80,
                'status' => 'in_progress',
                'due_date' => now()->addDays(7),
                'completed_at' => null,
            ]);

            ComplianceChecklist::create([
                'employee_id' => $employee->id,
                'checklist_name' => 'Compliance Training',
                'description' => 'Annual compliance and safety training',
                'type' => 'training',
                'items' => [
                    ['id' => 1, 'title' => 'Safety protocol training', 'completed' => true],
                    ['id' => 2, 'title' => 'Data protection training', 'completed' => true],
                    ['id' => 3, 'title' => 'Code of conduct review', 'completed' => true],
                ],
                'completion_percentage' => 100,
                'status' => 'completed',
                'due_date' => now()->subDays(30),
                'completed_at' => now()->subDays(20),
            ]);
        }
    }
}

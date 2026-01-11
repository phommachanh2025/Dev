<?php

namespace Database\Seeders;

use App\Models\Resignation;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class ResignationSeeder extends Seeder
{
    public function run(): void
    {
        // Get first 3 employees for sample resignations
        $employees = Employee::take(3)->get();

        if ($employees->isEmpty()) {
            $this->command->warn('No employees found. Please seed employees first.');
            return;
        }

        foreach ($employees as $index => $employee) {
            Resignation::create([
                'employee_id' => $employee->id,
                'notice_date' => now()->addDays(5 + ($index * 10))->format('Y-m-d'),
                'last_working_day' => now()->addDays(35 + ($index * 10))->format('Y-m-d'),
                'reason' => match ($index) {
                    0 => 'Seeking better opportunities abroad',
                    1 => 'Relocation to home town',
                    default => 'Career change and new direction',
                },
                'notes' => 'Sample resignation for testing purposes',
                'status' => 'pending',
            ]);
        }

        $this->command->info('3 sample resignations created.');
    }
}

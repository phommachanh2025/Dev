<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PerformanceAppraisal;
use App\Models\User;

class PerformanceAppraisalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@laodevtech.com')->first();
        $employees = User::where('role', 'employee')->limit(5)->get();

        foreach ($employees as $employee) {
            PerformanceAppraisal::create([
                'employee_id' => $employee->id,
                'appraiser_id' => $admin->id,
                'period' => '2025 Q1',
                'rating' => 4.5,
                'comments' => 'Excellent performance and dedication',
                'status' => 'completed',
                'appraisal_date' => now()->subDays(15),
            ]);

            PerformanceAppraisal::create([
                'employee_id' => $employee->id,
                'appraiser_id' => $admin->id,
                'period' => '2025 Q2',
                'rating' => null,
                'comments' => null,
                'status' => 'pending',
                'appraisal_date' => null,
            ]);
        }
    }
}

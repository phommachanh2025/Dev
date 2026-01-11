<?php

namespace Database\Seeders;

use App\Models\EmploymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmploymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employmentTypes = [
            ['name' => 'Permanent', 'description' => 'Full-time permanent employee'],
            ['name' => 'Contract', 'description' => 'Contract-based employment'],
            ['name' => 'Part-time', 'description' => 'Part-time employee'],
            ['name' => 'Temporary', 'description' => 'Temporary employee'],
            ['name' => 'Intern', 'description' => 'Internship position'],
            ['name' => 'Consultant', 'description' => 'External consultant'],
        ];

        foreach ($employmentTypes as $employmentType) {
            EmploymentType::create($employmentType);
        }
    }
}

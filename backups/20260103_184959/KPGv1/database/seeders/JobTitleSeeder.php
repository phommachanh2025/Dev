<?php

namespace Database\Seeders;

use App\Models\JobTitle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobTitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobTitles = [
            ['title' => 'CEO', 'description' => 'Chief Executive Officer'],
            ['title' => 'CTO', 'description' => 'Chief Technology Officer'],
            ['title' => 'CFO', 'description' => 'Chief Financial Officer'],
            ['title' => 'HR Manager', 'description' => 'Human Resources Manager'],
            ['title' => 'IT Manager', 'description' => 'Information Technology Manager'],
            ['title' => 'Sales Manager', 'description' => 'Sales Manager'],
            ['title' => 'Marketing Manager', 'description' => 'Marketing Manager'],
            ['title' => 'Accountant', 'description' => 'Accountant'],
            ['title' => 'Software Developer', 'description' => 'Software Developer'],
            ['title' => 'System Administrator', 'description' => 'System Administrator'],
            ['title' => 'Sales Executive', 'description' => 'Sales Executive'],
            ['title' => 'Administrative Assistant', 'description' => 'Administrative Assistant'],
            ['title' => 'Customer Service Representative', 'description' => 'Customer Service Representative'],
        ];

        foreach ($jobTitles as $jobTitle) {
            JobTitle::create($jobTitle);
        }
    }
}

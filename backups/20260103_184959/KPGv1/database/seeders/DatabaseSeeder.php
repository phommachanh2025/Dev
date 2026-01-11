<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            HRMSeeder::class,
            DemoDataSeeder::class,
            BenefitSeeder::class,
            DeductionSeeder::class,
            ResignationSeeder::class,
            RecruitmentSeeder::class,
            TrainingProgramSeeder::class,
            PerformanceAppraisalSeeder::class,
            ComplianceChecklistSeeder::class,
        ]);
    }
}
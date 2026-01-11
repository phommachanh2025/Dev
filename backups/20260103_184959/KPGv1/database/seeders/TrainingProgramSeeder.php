<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TrainingProgram;

class TrainingProgramSeeder extends Seeder
{
    public function run(): void
    {
        TrainingProgram::create([
            'title' => 'Leadership Development',
            'description' => 'Advanced leadership and management skills training',
            'trainer_name' => 'John Smith',
            'training_type' => 'internal',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(14),
            'location' => 'Conference Room A',
            'max_participants' => 30,
            'status' => 'planned',
            'cost' => 5000,
        ]);

        TrainingProgram::create([
            'title' => 'IT Skills Bootcamp',
            'description' => 'Comprehensive IT and programming skills development',
            'trainer_name' => 'Jane Doe',
            'training_type' => 'external',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(8),
            'location' => 'Training Center',
            'max_participants' => 25,
            'status' => 'ongoing',
            'cost' => 3500,
        ]);

        TrainingProgram::create([
            'title' => 'Communication Excellence',
            'description' => 'Enhance communication and presentation skills',
            'trainer_name' => 'Michael Brown',
            'training_type' => 'internal',
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(5),
            'location' => 'Main Hall',
            'max_participants' => 20,
            'status' => 'completed',
            'cost' => 2000,
        ]);
    }
}

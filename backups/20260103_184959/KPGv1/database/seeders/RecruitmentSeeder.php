<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecruitmentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@laodevtech.com')->first();
        
        if (!$admin) {
            return;
        }

        // Create Job Postings
        $jobs = [
            [
                'title' => 'Senior Software Engineer',
                'description' => 'We are looking for an experienced software engineer to join our team.',
                'requirements' => 'Bachelor degree in Computer Science, 5+ years experience with PHP/Laravel',
                'department' => 'IT',
                'position_type' => 'Full-time',
                'salary_min' => 3000,
                'salary_max' => 5000,
                'currency' => 'USD',
                'posted_date' => now()->subDays(10),
                'closing_date' => now()->addDays(20),
                'status' => 'active',
                'vacancy_count' => 2,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Human Resources Manager',
                'description' => 'Seeking an HR professional to manage recruitment and employee relations.',
                'requirements' => 'Bachelor degree in HR, 3+ years HR experience',
                'department' => 'Human Resources',
                'position_type' => 'Full-time',
                'salary_min' => 2000,
                'salary_max' => 3500,
                'currency' => 'USD',
                'posted_date' => now()->subDays(5),
                'closing_date' => now()->addDays(25),
                'status' => 'active',
                'vacancy_count' => 1,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Business Analyst',
                'description' => 'Join our team as a Business Analyst to drive digital transformation.',
                'requirements' => 'Bachelor degree in Business or IT, 2+ years experience',
                'department' => 'Business',
                'position_type' => 'Full-time',
                'salary_min' => 1800,
                'salary_max' => 2800,
                'currency' => 'USD',
                'posted_date' => now()->subDays(15),
                'closing_date' => now()->addDays(10),
                'status' => 'active',
                'vacancy_count' => 3,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($jobs as $job) {
            JobPosting::create($job);
        }

        // Create Candidates
        $candidates = [
            [
                'first_name' => 'Khampha',
                'last_name' => 'Sengsotha',
                'email' => 'khampha@example.com',
                'phone' => '020-1111111',
                'summary' => 'Experienced software engineer with expertise in web development',
                'location' => 'Vientiane',
                'current_position' => 'Senior Developer',
                'experience_years' => '6',
                'qualification_level' => 'Master',
                'skills' => 'PHP, Laravel, JavaScript, PostgreSQL, Docker',
                'source' => 'LinkedIn',
                'status' => 'new',
            ],
            [
                'first_name' => 'Somsavanh',
                'last_name' => 'Phomsavanh',
                'email' => 'somsavanh@example.com',
                'phone' => '020-2222222',
                'summary' => 'HR professional with 4 years of experience',
                'location' => 'Vientiane',
                'current_position' => 'HR Specialist',
                'experience_years' => '4',
                'qualification_level' => 'Bachelor',
                'skills' => 'Recruitment, Employee Relations, Payroll',
                'source' => 'Job board',
                'status' => 'new',
            ],
            [
                'first_name' => 'Phimolsiriphan',
                'last_name' => 'Sayalath',
                'email' => 'phimol@example.com',
                'phone' => '020-3333333',
                'summary' => 'Business analyst with strong analytical skills',
                'location' => 'Vientiane',
                'current_position' => 'Business Analyst',
                'experience_years' => '3',
                'qualification_level' => 'Bachelor',
                'skills' => 'Business Analysis, Process Improvement, Data Analysis',
                'source' => 'Referral',
                'status' => 'new',
            ],
        ];

        $createdCandidates = [];
        foreach ($candidates as $candidate) {
            $createdCandidates[] = Candidate::create($candidate);
        }

        // Create Job Applications
        $jobPostings = JobPosting::all();
        foreach ($createdCandidates as $candidate) {
            foreach ($jobPostings->random(2) as $job) {
                JobApplication::firstOrCreate(
                    [
                        'job_posting_id' => $job->id,
                        'candidate_id' => $candidate->id,
                    ],
                    [
                        'status' => 'applied',
                        'applied_date' => now()->subDays(rand(1, 10)),
                        'application_notes' => 'Application received from candidate',
                    ]
                );
            }
        }
    }
}

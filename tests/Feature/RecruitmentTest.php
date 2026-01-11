<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Candidate;
use App\Models\JobPosting;
use App\Models\JobApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
        ]);
    }

    public function test_can_view_job_postings_list(): void
    {
        $this->actingAs($this->admin)
            ->get(route('job-postings.index'))
            ->assertStatus(200)
            ->assertViewIs('job-postings.index');
    }

    public function test_can_create_job_posting(): void
    {
        $data = [
            'title' => 'Senior Developer',
            'description' => 'We are hiring',
            'department' => 'IT',
            'position_type' => 'Full-time',
            'vacancy_count' => 2,
            'posted_date' => now()->format('Y-m-d'),
            'status' => 'active',
        ];

        $this->actingAs($this->admin)
            ->post(route('job-postings.store'), $data)
            ->assertRedirect(route('job-postings.index'));

        $this->assertDatabaseHas('job_postings', [
            'title' => 'Senior Developer',
            'department' => 'IT',
        ]);
    }

    public function test_can_view_job_posting(): void
    {
        $job = JobPosting::factory()->create(['created_by' => $this->admin->id]);

        $this->actingAs($this->admin)
            ->get(route('job-postings.show', $job->id))
            ->assertStatus(200)
            ->assertViewIs('job-postings.show');
    }

    public function test_can_view_candidates_list(): void
    {
        $this->actingAs($this->admin)
            ->get(route('candidates.index'))
            ->assertStatus(200)
            ->assertViewIs('candidates.index');
    }

    public function test_can_create_candidate(): void
    {
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '020-1234567',
            'location' => 'Vientiane',
            'qualification_level' => 'Bachelor',
            'source' => 'Job board',
        ];

        $this->actingAs($this->admin)
            ->post(route('candidates.store'), $data)
            ->assertRedirect(route('candidates.index'));

        $this->assertDatabaseHas('candidates', [
            'email' => 'john@example.com',
        ]);
    }

    public function test_can_view_candidate(): void
    {
        $candidate = Candidate::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('candidates.show', $candidate->id))
            ->assertStatus(200)
            ->assertViewIs('candidates.show');
    }

    public function test_can_view_job_applications(): void
    {
        JobApplication::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('job-applications.index'))
            ->assertStatus(200)
            ->assertViewIs('job-applications.index');
    }

    public function test_can_view_job_application(): void
    {
        $application = JobApplication::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('job-applications.show', $application->id))
            ->assertStatus(200)
            ->assertViewIs('job-applications.show');
    }

    public function test_can_update_application_status(): void
    {
        $application = JobApplication::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('job-applications.update-status', $application->id), [
                'status' => 'interview',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'interview',
        ]);
    }
}

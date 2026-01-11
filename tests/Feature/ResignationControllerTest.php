<?php

namespace Tests\Feature;

use App\Models\Resignation;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResignationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $employee;
    protected $hrManager;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->employee = Employee::factory()->create();
        $this->hrManager = User::factory()->create();
        $this->hrManager->assignRole('hr_manager');
    }

    public function test_can_view_resignations_list()
    {
        $this->actingAs($this->hrManager)
            ->get(route('resignations.index'))
            ->assertStatus(200)
            ->assertViewIs('resignations.index');
    }

    public function test_can_create_resignation_form()
    {
        $this->actingAs($this->user)
            ->get(route('resignations.create'))
            ->assertStatus(200)
            ->assertViewIs('resignations.create');
    }

    public function test_can_store_resignation()
    {
        $data = [
            'employee_id' => $this->employee->id,
            'notice_date' => now()->addDays(5)->format('Y-m-d'),
            'last_working_day' => now()->addDays(35)->format('Y-m-d'),
            'reason' => 'Seeking better opportunities',
        ];

        $this->actingAs($this->user)
            ->post(route('resignations.store'), $data)
            ->assertRedirect(route('resignations.show', 1));

        $this->assertDatabaseHas('resignations', [
            'employee_id' => $this->employee->id,
            'reason' => 'Seeking better opportunities',
        ]);
    }

    public function test_can_view_resignation()
    {
        $resignation = Resignation::factory()->create();

        $this->actingAs($this->hrManager)
            ->get(route('resignations.show', $resignation))
            ->assertStatus(200)
            ->assertViewIs('resignations.show');
    }

    public function test_can_approve_resignation()
    {
        $resignation = Resignation::factory()->create(['status' => 'pending']);

        $this->actingAs($this->hrManager)
            ->post(route('resignations.approve', $resignation))
            ->assertRedirect(route('resignations.show', $resignation));

        $this->assertEquals('approved', $resignation->fresh()->status);
    }

    public function test_cannot_approve_as_employee()
    {
        $resignation = Resignation::factory()->create(['status' => 'pending']);

        $this->actingAs($this->user)
            ->post(route('resignations.approve', $resignation))
            ->assertStatus(403);
    }

    public function test_validation_fails_with_invalid_dates()
    {
        $data = [
            'employee_id' => $this->employee->id,
            'notice_date' => now()->addDays(35)->format('Y-m-d'),
            'last_working_day' => now()->addDays(5)->format('Y-m-d'), // Invalid: before notice_date
        ];

        $this->actingAs($this->user)
            ->post(route('resignations.store'), $data)
            ->assertSessionHasErrors('last_working_day');
    }
}

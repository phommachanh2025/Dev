<?php

namespace Tests\Unit\Models;

use App\Models\Resignation;
use App\Models\Employee;
use App\Models\ExitInterview;
use App\Models\FinalSettlement;
use Tests\TestCase;

class ResignationTest extends TestCase
{
    protected $resignation;
    protected $employee;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->employee = Employee::factory()->create();
        $this->resignation = Resignation::create([
            'employee_id' => $this->employee->id,
            'notice_date' => now()->addDays(5),
            'last_working_day' => now()->addDays(35),
            'reason' => 'Test resignation',
            'status' => 'pending',
        ]);
    }

    public function test_resignation_belongs_to_employee()
    {
        $this->assertInstanceOf(Employee::class, $this->resignation->employee);
        $this->assertEquals($this->employee->id, $this->resignation->employee->id);
    }

    public function test_resignation_has_exit_interview()
    {
        $exitInterview = ExitInterview::create([
            'resignation_id' => $this->resignation->id,
            'interview_date' => now(),
            'interviewed_by' => 1,
            'overall_experience' => 'good',
        ]);

        $this->assertTrue($this->resignation->exitInterview()->exists());
        $this->assertInstanceOf(ExitInterview::class, $this->resignation->exitInterview);
    }

    public function test_resignation_has_final_settlement()
    {
        $settlement = FinalSettlement::create([
            'resignation_id' => $this->resignation->id,
            'settlement_date' => now(),
            'basic_salary' => 1000,
            'total_payout' => 1000,
            'payment_status' => 'pending',
        ]);

        $this->assertTrue($this->resignation->finalSettlement()->exists());
        $this->assertInstanceOf(FinalSettlement::class, $this->resignation->finalSettlement);
    }

    public function test_resignation_approval()
    {
        $user = \App\Models\User::factory()->create();
        
        $this->resignation->approve($user);
        
        $this->assertEquals('approved', $this->resignation->status);
        $this->assertEquals($user->id, $this->resignation->approved_by);
        $this->assertNotNull($this->resignation->approved_at);
    }

    public function test_resignation_rejection()
    {
        $this->resignation->reject();
        
        $this->assertEquals('rejected', $this->resignation->status);
    }

    public function test_resignation_mark_as_completed()
    {
        $this->resignation->approve(\App\Models\User::factory()->create());
        $this->resignation->markAsCompleted();
        
        $this->assertEquals('completed', $this->resignation->status);
    }

    public function test_get_notice_period_days()
    {
        $days = $this->resignation->getNoticePeriodDays();
        
        $this->assertEquals(30, $days);
    }
}

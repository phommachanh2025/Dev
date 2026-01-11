<?php

namespace Tests\Unit\Models;

use App\Models\FinalSettlement;
use App\Models\Resignation;
use Tests\TestCase;

class FinalSettlementTest extends TestCase
{
    protected $settlement;
    protected $resignation;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->resignation = Resignation::factory()->create();
        $this->settlement = FinalSettlement::create([
            'resignation_id' => $this->resignation->id,
            'settlement_date' => now(),
            'basic_salary' => 1000,
            'allowances' => 200,
            'outstanding_leave_payout' => 300,
            'gratuity' => 500,
            'deductions' => 100,
            'total_payout' => 1900,
            'payment_status' => 'pending',
        ]);
    }

    public function test_settlement_belongs_to_resignation()
    {
        $this->assertInstanceOf(Resignation::class, $this->settlement->resignation);
        $this->assertEquals($this->resignation->id, $this->settlement->resignation->id);
    }

    public function test_calculate_total_payout()
    {
        $total = $this->settlement->calculateTotalPayout();
        
        $expected = 1000 + 200 + 300 + 500 - 100;
        $this->assertEquals($expected, $total);
    }

    public function test_settlement_mark_as_paid()
    {
        $this->settlement->markAsPaid();
        
        $this->assertEquals('paid', $this->settlement->payment_status);
        $this->assertEquals($this->settlement->total_payout, $this->settlement->amount_paid);
        $this->assertNotNull($this->settlement->payment_date);
    }

    public function test_zero_total_payout()
    {
        $settlement = FinalSettlement::create([
            'resignation_id' => $this->resignation->id,
            'settlement_date' => now(),
            'basic_salary' => 100,
            'deductions' => 500,
            'total_payout' => 0,
            'payment_status' => 'pending',
        ]);

        $total = $settlement->calculateTotalPayout();
        $this->assertEquals(0, $total);
    }
}

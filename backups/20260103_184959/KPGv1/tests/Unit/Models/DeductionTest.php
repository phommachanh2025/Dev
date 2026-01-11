<?php

namespace Tests\Unit\Models;

use App\Models\Deduction;
use Tests\TestCase;

class DeductionTest extends TestCase
{
    protected $deduction;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->deduction = Deduction::create([
            'name' => 'Income Tax',
            'type' => 'progressive',
            'amount' => 10,
            'frequency' => 'monthly',
            'is_active' => true,
            'effective_from' => now()->subMonths(1),
            'effective_to' => null,
        ]);
    }

    public function test_deduction_is_active_when_within_date_range()
    {
        $this->assertTrue($this->deduction->isActive());
    }

    public function test_deduction_is_not_active_when_outside_date_range()
    {
        $deduction = Deduction::create([
            'name' => 'Future Tax',
            'type' => 'percentage',
            'amount' => 5,
            'frequency' => 'monthly',
            'is_active' => true,
            'effective_from' => now()->addMonths(1),
        ]);

        $this->assertFalse($deduction->isActive());
    }

    public function test_deduction_is_not_active_when_disabled()
    {
        $this->deduction->update(['is_active' => false]);
        
        $this->assertFalse($this->deduction->isActive());
    }
}

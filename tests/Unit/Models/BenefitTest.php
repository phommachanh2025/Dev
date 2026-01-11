<?php

namespace Tests\Unit\Models;

use App\Models\Benefit;
use Tests\TestCase;

class BenefitTest extends TestCase
{
    protected $benefit;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->benefit = Benefit::create([
            'name' => 'Health Insurance',
            'type' => 'fixed',
            'amount' => 500,
            'frequency' => 'monthly',
            'is_active' => true,
            'effective_from' => now()->subMonths(1),
            'effective_to' => null,
        ]);
    }

    public function test_benefit_is_active_when_within_date_range()
    {
        $this->assertTrue($this->benefit->isActive());
    }

    public function test_benefit_is_not_active_when_outside_date_range()
    {
        $benefit = Benefit::create([
            'name' => 'Future Benefit',
            'type' => 'fixed',
            'amount' => 300,
            'frequency' => 'monthly',
            'is_active' => true,
            'effective_from' => now()->addMonths(1),
        ]);

        $this->assertFalse($benefit->isActive());
    }

    public function test_benefit_is_not_active_when_disabled()
    {
        $this->benefit->update(['is_active' => false]);
        
        $this->assertFalse($this->benefit->isActive());
    }
}

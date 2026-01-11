<?php

namespace Database\Seeders;

use App\Models\Deduction;
use Illuminate\Database\Seeder;

class DeductionSeeder extends Seeder
{
    public function run(): void
    {
        $deductions = [
            [
                'name' => 'Income Tax',
                'description' => 'Personal income tax deduction',
                'type' => 'progressive',
                'amount' => 10,
                'frequency' => 'monthly',
                'calculation_rule' => 'Based on salary bracket',
                'is_mandatory' => true,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Social Security',
                'description' => 'Social security contribution',
                'type' => 'percentage',
                'amount' => 5,
                'frequency' => 'monthly',
                'calculation_rule' => '5% of gross salary',
                'is_mandatory' => true,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Provident Fund',
                'description' => 'Employee provident fund contribution',
                'type' => 'percentage',
                'amount' => 5,
                'frequency' => 'monthly',
                'calculation_rule' => '5% of basic salary',
                'is_mandatory' => false,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Health Insurance Deduction',
                'description' => 'Employee contribution to health insurance',
                'type' => 'fixed',
                'amount' => 100,
                'frequency' => 'monthly',
                'calculation_rule' => 'Fixed amount per month',
                'is_mandatory' => true,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Loan Repayment',
                'description' => 'EMI for employee loans',
                'type' => 'fixed',
                'amount' => 0,
                'frequency' => 'monthly',
                'calculation_rule' => 'Variable based on employee',
                'is_mandatory' => false,
                'effective_from' => now()->format('Y-m-d'),
            ],
        ];

        foreach ($deductions as $deduction) {
            Deduction::create($deduction);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Benefit;
use Illuminate\Database\Seeder;

class BenefitSeeder extends Seeder
{
    public function run(): void
    {
        $benefits = [
            [
                'name' => 'Health Insurance',
                'description' => 'Comprehensive health insurance coverage',
                'type' => 'fixed',
                'amount' => 500,
                'frequency' => 'monthly',
                'is_mandatory' => true,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Life Insurance',
                'description' => 'Life insurance benefit',
                'type' => 'fixed',
                'amount' => 200,
                'frequency' => 'monthly',
                'is_mandatory' => true,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Performance Bonus',
                'description' => 'Performance-based bonus',
                'type' => 'percentage',
                'amount' => 10,
                'frequency' => 'yearly',
                'is_mandatory' => false,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Travel Allowance',
                'description' => 'Monthly travel allowance',
                'type' => 'fixed',
                'amount' => 150,
                'frequency' => 'monthly',
                'is_mandatory' => false,
                'effective_from' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Mobile Allowance',
                'description' => 'Mobile phone allowance',
                'type' => 'fixed',
                'amount' => 50,
                'frequency' => 'monthly',
                'is_mandatory' => false,
                'effective_from' => now()->format('Y-m-d'),
            ],
        ];

        foreach ($benefits as $benefit) {
            Benefit::create($benefit);
        }
    }
}

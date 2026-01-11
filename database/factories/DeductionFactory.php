<?php

namespace Database\Factories;

use App\Models\Deduction;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeductionFactory extends Factory
{
    protected $model = Deduction::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word() . ' Deduction',
            'description' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(['fixed', 'percentage', 'progressive']),
            'amount' => $this->faker->numberBetween(50, 500),
            'frequency' => $this->faker->randomElement(['monthly', 'yearly']),
            'is_mandatory' => $this->faker->boolean(),
            'is_active' => true,
            'effective_from' => now()->format('Y-m-d'),
        ];
    }
}

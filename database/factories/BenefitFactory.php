<?php

namespace Database\Factories;

use App\Models\Benefit;
use Illuminate\Database\Eloquent\Factories\Factory;

class BenefitFactory extends Factory
{
    protected $model = Benefit::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word() . ' Benefit',
            'description' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(['fixed', 'percentage', 'variable']),
            'amount' => $this->faker->numberBetween(100, 1000),
            'frequency' => $this->faker->randomElement(['monthly', 'yearly', 'one_time']),
            'is_mandatory' => $this->faker->boolean(),
            'is_active' => true,
            'effective_from' => now()->format('Y-m-d'),
        ];
    }
}

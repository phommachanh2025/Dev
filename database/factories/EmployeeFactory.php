<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_code' => 'EMP' . $this->faker->unique()->numberBetween(1000, 9999),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->address(),
            'province' => $this->faker->state(),
            'district' => $this->faker->city(),
            'date_of_birth' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'hire_date' => $this->faker->date(),
            'employment_type' => $this->faker->randomElement(['permanent', 'contract', 'part_time', 'intern']),
            'job_title' => $this->faker->jobTitle(),
            'salary_amount' => $this->faker->randomFloat(2, 1000, 5000),
            'salary_currency' => 'LAK',
            'status' => 'active',
            'has_biometric' => false,
        ];
    }
}

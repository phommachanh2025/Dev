<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'role' => $this->faker->randomElement(['admin', 'hr_manager', 'hr_staff', 'manager', 'employee']),
            'is_active' => $this->faker->boolean(90),
            'notes' => $this->faker->optional()->sentence(),
            'password_changed_at' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
            'must_change_password' => false,
            'failed_login_attempts' => 0,
            'two_factor_enabled' => false,
        ];
    }
}

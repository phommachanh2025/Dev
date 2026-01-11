<?php

namespace Database\Factories;

use App\Models\Resignation;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResignationFactory extends Factory
{
    protected $model = Resignation::class;

    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'notice_date' => $this->faker->dateTimeBetween('+5 days', '+10 days')->format('Y-m-d'),
            'last_working_day' => $this->faker->dateTimeBetween('+35 days', '+45 days')->format('Y-m-d'),
            'reason' => $this->faker->sentence(),
            'status' => 'pending',
        ];
    }
}

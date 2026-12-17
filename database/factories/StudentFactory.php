<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Intake;
use App\Models\Batch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => strtoupper(fake()->name()),
            'no' => fake()->numerify('01#########'),
            'email' => fake()->unique()->safeEmail(),
            'intake_id' => Intake::factory(),
            'batch_id' => Batch::factory(),
        ];
    }
}

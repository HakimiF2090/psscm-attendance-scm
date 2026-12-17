<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\TrainingClass;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'class_id' => TrainingClass::factory(),
            'student_id' => Student::factory(),
            'status' => fake()->randomElement(['Hadir', 'Tidak Hadir', 'Bersebab']),
        ];
    }
}

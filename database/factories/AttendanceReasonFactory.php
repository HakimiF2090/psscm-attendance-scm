<?php

namespace Database\Factories;

use App\Models\AttendanceReason;
use App\Models\TrainingClass;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceReason>
 */
class AttendanceReasonFactory extends Factory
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
            'reason_text' => fake()->sentence(),
            'file_path' => 'uploads/reasons/reason_' . fake()->numberBetween(1, 100) . '_' . fake()->time('U') . '.pdf',
            'status' => fake()->randomElement(['Pending', 'Locked']),
            'submitted_at' => fake()->dateTime(),
        ];
    }
}

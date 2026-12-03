<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EnrollmentNote>
 */
class EnrollmentNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => User::factory()->coach(),
            'enrollment_id' => Enrollment::factory()->learning(),
            'body' => fake()->sentence(4),
        ];
    }
}

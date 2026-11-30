<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Enrollment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EnrollmentGoal>
 */
class EnrollmentGoalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'enrollment_id' => Enrollment::factory()->learning(),
            'title' => fake()->sentence(1),
            'target_date' => now()->format('Y-m-d'),
            'description' => fake()->sentence(4),
            'achieved_at' => null,
        ];
    }

    public function archived(): static
    {
        return $this->state(fn () => [
            'achieved_at' => now()->addDays(3),
        ]);
    }
}

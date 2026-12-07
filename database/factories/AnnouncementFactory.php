<?php

namespace Database\Factories;

use App\Enums\AnnouncementTargetType;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(1),
            'body' => fake()->sentence(4),
            'target_type' => AnnouncementTargetType::AllStudents->value,
            'dispatched_count' => 10,
            'dispatched_at' => now(),
            'dispatcher_id' => User::factory()->admin(),
        ];
    }

    public function allStudents(): static
    {
        return $this->state(fn () => [
            'target_type' => AnnouncementTargetType::AllStudents->value,
            'dispatched_count' => 10,
        ]);
    }

    public function certifications(): static
    {
        return $this->state(fn () => [
            'target_type' => AnnouncementTargetType::Certification->value,
            'target_certification_id' => Certification::factory(),
            'dispatched_count' => 5,
        ]);
    }

    public function student(): static
    {
        return $this->state(fn () => [
            'target_type' => AnnouncementTargetType::User->value,
            'target_user_id' => User::factory()->student(),
            'dispatched_count' => 1,
        ]);
    }
}

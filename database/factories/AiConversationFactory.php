<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AiConversation;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiConversation>
 */
class AiConversationFactory extends Factory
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
            'enrollment_id' => null,
            'section_id' => null,
            'title' => '新しいチャット',
            'last_message_at' => now(),
        ];
    }

    public function defaultEnrollment(): static
    {
        return $this->state(function (array $attributes) {
            $user = $this->resolveUser($attributes['user_id']);

            return [
                'user_id' => $user->id,
                'enrollment_id' => $user->withDefaultEnrollment()->id,
            ];
        });
    }

    public function withEnrollment(): static
    {
        return $this->state(function (array $attributes) {
            $user = $this->resolveUser($attributes['user_id']);
            $enrollment = Enrollment::factory()->for($user, 'user')->learning()->create();

            return [
                'user_id' => $user->id,
                'enrollment_id' => $enrollment->id,
            ];
        });
    }

    public function withSection(): static
    {
        return $this->state(function (array $attributes) {
            $user = $this->resolveUser($attributes['user_id']);
            $enrollment = Enrollment::factory()->for($user, 'user')->learning()->create();
            $section = Section::factory()->for($enrollment, 'enrollment')->create();

            return [
                'user_id' => $user->id,
                'enrollment_id' => $enrollment->id,
                'section_id' => $section->id,
            ];
        });
    }

    private function resolveUser(mixed $userAttribute): User
    {
        if ($userAttribute instanceof Factory) {
            return $userAttribute->create();
        }

        if ($userAttribute instanceof User) {
            return $userAttribute;
        }

        return User::findOrFail($userAttribute);
    }
}

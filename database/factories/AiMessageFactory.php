<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AiChatMessageRole;
use App\Enums\AiChatMessageStatus;
use App\Models\AiConversation;
use App\Models\AiMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiMessage>
 */
class AiMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ai_conversation_id' => AiConversation::factory(),
            'role' => AiChatMessageRole::User,
            'content' => fake()->sentence(4),
            'status' => AiChatMessageStatus::Completed,
        ];
    }

    public function user(): static
    {
        return $this->state(fn () => [
            'role' => AiChatMessageRole::User,
        ]);
    }

    public function model(): static
    {
        return $this->state(fn () => [
            'role' => AiChatMessageRole::Model,
        ]);
    }
}

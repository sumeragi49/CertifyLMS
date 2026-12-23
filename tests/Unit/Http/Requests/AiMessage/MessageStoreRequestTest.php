<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests\AiMessage;

use App\Models\AiConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MessageStoreRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_validation_passes_with_valid_plan(): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create();

        $message = [
            'content' => '試験対策について教えてください。',
        ];

        $response = $this->actingAs($student)->post(route('ai-chat.conversations.messages.store', $conversation), $message);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('ai_messages', ['content' => '試験対策について教えてください。']);
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
        ]);

        $payload = [
            'content' => 'content',
            ...$overrides,
        ];

        $response = $this->actingAs($student)->postJson(route('ai-chat.conversations.messages.store', $conversation), $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'content 未指定で 422' => [['content' => ''], 'content'],
            'content 2001 文字で 422' => [['content' => str_repeat('a', 2001)], 'content'],
        ];
    }

    public function test_authorize_returns_false_for_coach(): void
    {
        $coach = User::factory()->coach()->create();
        $conversation = AiConversation::factory()->create();

        $message = [
            'content' => '試験対策について教えてください。',
        ];

        $response = $this->actingAs($coach)->post(route('ai-chat.conversations.messages.store', $conversation), $message);

        $response->assertForbidden();
    }

    public function test_authorize_returns_false_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $conversation = AiConversation::factory()->create();

        $message = [
            'content' => '試験対策について教えてください。',
        ];

        $response = $this->actingAs($admin)->post(route('ai-chat.conversations.messages.store', $conversation), $message);

        $response->assertForbidden();
    }
}

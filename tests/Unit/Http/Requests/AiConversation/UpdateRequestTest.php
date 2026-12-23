<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests\AiConversation;

use App\Models\AiConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UpdateRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_validation_passes_with_valid_ai_conversation(): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
        ]);

        $updateConversation = [
            'title' => '基本情報',
        ];

        $response = $this->actingAs($student)->patch(route('ai-chat.conversations.update', $conversation), $updateConversation);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('ai_conversations', ['title' => '基本情報']);
    }

    public function test_authorize_returns_false_for_coach(): void
    {
        $coach = User::factory()->coach()->create();
        $conversation = AiConversation::factory()->create();

        $response = $this->actingAs($coach)->patchJson(route('ai-chat.conversations.update', $conversation), [
            'title' => 'Sample',
        ]);

        $response->assertForbidden();
    }

    public function test_authorize_returns_false_for_student(): void
    {
        $admin = User::factory()->admin()->create();
        $conversation = AiConversation::factory()->create();

        $response = $this->actingAs($admin)->patchJson(route('ai-chat.conversations.update', $conversation), [
            'title' => 'Sample',
        ]);

        $response->assertForbidden();
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
        ]);

        $payload = [
            'title' => '基本情報',
            ...$overrides,
        ];

        $response = $this->actingAs($student)->patchJson(route('ai-chat.conversations.update', $conversation), $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'title 未指定で 422' => [['title' => ''], 'title'],
            'title 101 文字で 422' => [['title' => str_repeat('a', 101)], 'title'],
        ];
    }
}

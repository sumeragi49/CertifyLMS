<?php

declare(strict_types=1);

namespace Tests\Feature\Http\AiChat;

use App\Models\AiConversation;
use App\Models\User;
use Gemini\Laravel\Facades\Gemini;
use Gemini\Responses\GenerativeModel\GenerateContentResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageStoreTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_message_only_store_ai_chat(): void
    {
        Gemini::fake([
            GenerateContentResponse::fake([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => '毎日少しずつ復習するのがおすすめです。',
                                ],
                            ],
                        ],
                    ],
                ],
            ]),
        ]);

        $student = User::factory()->student()->create();

        $conversation = AiConversation::factory()->create();

        $response = $this->actingAs($student)->post(route('ai-chat.conversations.messages.store', $conversation), [
            'content' => 'おすすめの勉強方法を教えてください',
        ]);

        $response->assertRedirect(route('ai-chat.conversations.show', $conversation));

        $this->assertDatabaseHas('ai_messages', [
            'ai_conversation_id' => $conversation->id,
            'content' => 'おすすめの勉強方法を教えてください',
        ]);

        $this->assertDatabaseHas('ai_messages', [
            'ai_conversation_id' => $conversation->id,
            'content' => '毎日少しずつ復習するのがおすすめです。',
        ]);
    }
}

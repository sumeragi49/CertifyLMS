<?php

declare(strict_types=1);

namespace Tests\Feature\Http\AiChat;

use App\Models\AiConversation;
use App\Models\User;
use Gemini\Laravel\Facades\Gemini;
use Gemini\Responses\GenerativeModel\GenerateContentResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_create_ai_chat(): void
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

        $response = $this->actingAs($student)->post(route('ai-chat.conversations.store'), [
            'content' => 'おすすめの勉強方法を教えてください',
        ]);

        $conversation = AiConversation::latest('id')->first();

        $response->assertRedirect(route('ai-chat.conversations.show', $conversation));

        $this->assertDatabaseHas('ai_conversations', [
            'user_id' => $student->id,
        ]);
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

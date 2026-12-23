<?php

declare(strict_types=1);

namespace Tests\Feature\Http\AiChat;

use App\Models\AiConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_update_ai_chat_title(): void
    {
        $student = User::factory()->student()->create();

        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
        ]);

        $response = $this->actingAs($student)->patch(route('ai-chat.conversations.update', $conversation), [
            'title' => '基本情報技術者試験',
        ]);

        $response->assertRedirect(route('ai-chat.conversations.show', $conversation));

        $this->assertDatabaseHas('ai_conversations', [
            'title' => '基本情報技術者試験',
        ]);
    }
}

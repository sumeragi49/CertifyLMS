<?php

declare(strict_types=1);

namespace Tests\Feature\Http\AiChat;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndexTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_sees_empty_state_when_no_conversation(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('ai-chat.index'))
            ->assertOk()
            ->assertViewIs('ai-chat.empty-state');
    }

    public function test_student_sees_show_when_conversation(): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
        ]);
        $message = AiMessage::factory()->create([
            'ai_conversation_id' => $conversation->id,
        ]);

        $this->actingAs($student)
            ->get(route('ai-chat.index'))
            ->assertOk()
            ->assertViewIs('ai-chat.show');
    }

    public function test_coach_cannot_sees_empty_state_when_no_conversation(): void
    {
        $coach = User::factory()->coach()->create();

        $this->actingAs($coach)
            ->get(route('ai-chat.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_sees_empty_state_when_no_conversation(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('ai-chat.index'))
            ->assertForbidden();
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\User;
use App\Policies\AiMessagePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiMessageTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_student_can_full_access(): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create();
        $message = AiMessage::factory()->create([
            'ai_conversation_id' => $conversation->id,
        ]);
        $policy = new AiMessagePolicy;

        $this->assertTrue($policy->create($student));
    }

    public function test_coach_cannot_full_access(): void
    {
        $coach = User::factory()->coach()->create();
        $conversation = AiConversation::factory()->create();
        $message = AiMessage::factory()->create([
            'ai_conversation_id' => $conversation->id,
        ]);
        $policy = new AiMessagePolicy;

        $this->assertFalse($policy->create($coach));
    }

    public function test_admin_cannot_full_access(): void
    {
        $admin = User::factory()->admin()->create();
        $conversation = AiConversation::factory()->create();
        $message = AiMessage::factory()->create([
            'ai_conversation_id' => $conversation->id,
        ]);
        $policy = new AiMessagePolicy;

        $this->assertFalse($policy->create($admin));
    }
}

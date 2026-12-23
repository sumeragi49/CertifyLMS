<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiConversationTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_conversation_relation_returns_parent_user(): void
    {
        // Arrange
        $user = User::factory()->student()->create();
        $conversation = AiConversation::factory()->for($user, 'user')->create();

        // Act
        $parent = $conversation->user;

        // Assert
        $this->assertTrue($parent->is($user));
    }

    public function test_conversation_relation_returns_parent_message(): void
    {
        // Arrange
        $conversation = AiConversation::factory()->create();
        AiMessage::factory()->for($conversation, 'conversation')->create();
        AiMessage::factory()->for($conversation, 'conversation')->create();
        AiMessage::factory()->create();

        // Act
        $messages = $conversation->messages;

        // Assert
        $this->assertCount(2, $messages, '対象  の message のみが取得されるはず');
    }

    public function test_conversation_relation_returns_parent_enrollment(): void
    {
        // Arrange
        $enrollment = Enrollment::factory()->create();
        $conversation = AiConversation::factory()->for($enrollment, 'enrollment')->create();

        // Act
        $parent = $conversation->enrollment;

        // Assert
        $this->assertTrue($parent->is($enrollment));
    }

    public function test_conversation_relation_returns_parent_section(): void
    {
        // Arrange
        $section = Section::factory()->create();
        $conversation = AiConversation::factory()->for($section, 'section')->create();

        // Act
        $parent = $conversation->section;

        // Assert
        $this->assertTrue($parent->is($section));
    }
}

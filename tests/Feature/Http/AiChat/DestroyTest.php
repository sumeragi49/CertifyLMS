<?php

declare(strict_types=1);

namespace Tests\Feature\Http\AiChat;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Certification;
use App\Models\Chapter;
use App\Models\Enrollment;
use App\Models\Part;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestroyTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_delete_conversation_and_message(): void
    {
        $student = User::factory()->student()->create();
        $certification = Certification::factory()->create();
        $part = Part::factory()->create([
            'certification_id' => $certification->id,
        ]);
        $chapter = Chapter::factory()->create([
            'part_id' => $part->id,
        ]);
        $section = Section::factory()->create([
            'chapter_id' => $chapter->id,
        ]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $student->id,
            'certification_id' => $certification->id,
        ]);
        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'title' => '基本情報技術者試験',
        ]);
        $message = AiMessage::factory()->create([
            'ai_conversation_id' => $conversation->id,
            'content' => '模擬試験の対策を教えてください。',
        ]);

        $response = $this->actingAs($student)
            ->delete(route('ai-chat.conversations.destroy', $conversation));

        $response->assertRedirect(route('ai-chat.index'));

        $this->assertDatabaseMissing('ai_conversations', [
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'title' => '基本情報技術者試験',
        ]);

        $this->assertDatabaseMissing('ai_messages', [
            'content' => '模擬試験の対策を教えてください。',
        ]);
    }
}

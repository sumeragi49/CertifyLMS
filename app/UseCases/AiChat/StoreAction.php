<?php

declare(strict_types=1);

namespace App\UseCases\AiChat;

use App\Enums\AiChatMessageRole;
use App\Enums\AiChatMessageStatus;
use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class StoreAction
{
    /**
     * @return Collection<int,
     */
    public function __invoke(User $student, array $validated): array
    {
        return DB::transaction(function () use ($student, $validated) {
            $conversation = AiConversation::create([
                'user_id' => $student->id,
                'enrollment_id' => $student->default_enrollment_id,
                'last_message_at' => now(),
            ]);

            $userMessage = AiMessage::create([
                'ai_conversation_id' => $conversation->id,
                'content' => $validated['content'],
                'status' => AiChatMessageStatus::Pending->value,
                'role' => AiChatMessageRole::User->value,
            ]);

            return [
                'conversation' => $conversation,
                'userMessage' => $userMessage,
            ];
        });
    }
}

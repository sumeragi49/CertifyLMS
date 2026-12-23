<?php

declare(strict_types=1);

namespace App\UseCases\AiChat;

use App\Enums\AiChatMessageRole;
use App\Enums\AiChatMessageStatus;
use App\Models\AiConversation;
use App\Models\AiMessage;
use Illuminate\Support\Facades\DB;

final class MessageStoreAction
{
    /**
     * @return Collection<int,
     */
    public function __invoke(AiConversation $conversation, array $validated): array
    {
        return DB::transaction(function () use ($conversation, $validated) {
            $userMessage = AiMessage::create([
                'ai_conversation_id' => $conversation->id,
                'content' => $validated['content'],
                'status' => AiChatMessageStatus::Pending->value,
                'role' => AiChatMessageRole::User->value,
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);

            return [
                'userMessage' => $userMessage,
            ];
        });
    }
}

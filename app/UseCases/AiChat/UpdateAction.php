<?php

declare(strict_types=1);

namespace App\UseCases\AiChat;

use App\Models\AiConversation;
use Illuminate\Support\Facades\DB;

final class UpdateAction
{
    public function __invoke(AiConversation $conversation, array $validated): AiConversation
    {
        return DB::transaction(function () use ($conversation, $validated) {
            $conversation->update([
                'title' => $validated['title'],
            ]);

            return $conversation->fresh();
        });
    }
}

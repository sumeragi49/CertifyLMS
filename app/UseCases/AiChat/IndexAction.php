<?php

declare(strict_types=1);

namespace App\UseCases\AiChat;

use App\Models\AiConversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

final class IndexAction
{
    /**
     * @return Collection<int,
     */
    public function __invoke(User $student): array
    {
        $conversation = AiConversation::query()
            ->with('user', 'enrollment', 'section', 'messages')
            ->where('user_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->first();

        return [
            'conversation' => $conversation,
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\UseCases\AiChat;

use App\Models\AiConversation;
use Illuminate\Database\Eloquent\Collection;

final class ShowAction
{
    /**
     * @return Collection<int,
     */
    public function __invoke(AiConversation $conversation): AiConversation
    {
        return $conversation->load([
            'enrollment',
            'section.chapter.part.certification',
            'messages' => fn ($q) => $q->orderBy('id'),
        ]);
    }
}

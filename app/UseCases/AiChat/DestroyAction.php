<?php

declare(strict_types=1);

namespace App\UseCases\AiChat;

use App\Models\AiConversation;
use Illuminate\Support\Facades\DB;

final class DestroyAction
{
    public function __invoke(AiConversation $conversation): void
    {
        DB::transaction(fn () => $conversation->delete());
    }
}

<?php

declare(strict_types=1);

namespace App\Enums;

enum AiChatMessageRole: string
{
    case User = 'user';
    case Model = 'model';

    public function label(): string
    {
        return match ($this) {
            self::User => '生徒',
            self::Model => 'gemini',
        };
    }
}

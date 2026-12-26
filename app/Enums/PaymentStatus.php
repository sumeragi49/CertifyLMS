<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Error = 'error';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Error => 'エラー',
            self::Completed => '完了',
        };
    }
}

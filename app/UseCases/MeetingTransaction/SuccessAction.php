<?php

declare(strict_types=1);

namespace App\UseCases\MeetingTransaction;

use App\Models\Payment;
use App\Models\User;

final class SuccessAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(User $user): array
    {
        $payment = Payment::query()
            ->latest()
            ->first();

        return [
            'payment' => $payment,
        ];
    }
}

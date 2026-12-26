<?php

declare(strict_types=1);

namespace App\UseCases\MeetingTransaction;

use App\Models\MeetingPack;
use App\Models\User;

final class IndexAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(User $student): array
    {
        $plans = MeetingPack::query()
            ->where('status', 'published')
            ->get();

        return [
            'plans' => $plans,
        ];
    }
}

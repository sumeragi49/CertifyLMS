<?php

declare(strict_types=1);

namespace App\UseCases\Notification;

use App\Models\InfoNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class ReadAllAction
{
    public function __invoke(): Collection
    {
        $user = auth()->user();

        $notifications = InfoNotification::query()
            ->where('notifiable_id', $user->id)
            ->where('read_at', null)
            ->get();

        if ($notifications->isEmpty()) {
            return $notifications;
        }

        return DB::transaction(function () use ($notifications) {
            $notifications->each->update([
                'read_at' => now(),
            ]);

            return $notifications->fresh();
        });
    }
}

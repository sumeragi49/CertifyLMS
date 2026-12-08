<?php

declare(strict_types=1);

namespace App\UseCases\Notification;

use App\Models\InfoNotification;
use Illuminate\Support\Facades\DB;

final class ReadAction
{
    public function __invoke(InfoNotification $notification): InfoNotification
    {
        return DB::transaction(function () use ($notification) {

            if (! is_null($notification->read_at)) {
                abort(400, 'この通知はすでに既読になっています。');
            }

            $notification->update([
                'read_at' => now(),
            ]);

            return $notification->fresh();
        });
    }
}

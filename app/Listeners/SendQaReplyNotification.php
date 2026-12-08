<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\QaReplyReserved;
use App\Notifications\QaReplyMessageNotification;

class SendQaReplyNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(QaReplyReserved $event): void
    {
        $recipient = $event->reply->thread->user;

        $recipient->notify(new QaReplyMessageNotification($event->reply));
    }
}

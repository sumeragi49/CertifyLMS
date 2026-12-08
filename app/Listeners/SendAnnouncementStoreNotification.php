<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\AnnouncementTargetType;
use App\Enums\UserRole;
use App\Events\AnnouncementMessageSent;
use App\Models\User;
use App\Notifications\AnnouncementMessageNotification;

class SendAnnouncementStoreNotification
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
    public function handle(AnnouncementMessageSent $event): void
    {
        $recipients = collect();

        if ($event->announcement->target_type === AnnouncementTargetType::AllStudents) {
            $recipients = User::query()
                ->where('role', UserRole::Student)
                ->get();

        } elseif ($event->announcement->target_type === AnnouncementTargetType::Certification) {
            $recipients = User::query()
                ->with('enrollments')
                ->whereHas('enrollments',
                    fn ($q) => $q->where('certification_id', $event->announcement->targetCertification->id),
                )
                ->where('role', UserRole::Student)
                ->get();

        } elseif ($event->announcement->target_type === AnnouncementTargetType::User) {
            $recipients = User::query()
                ->where('id', $event->announcement->targetUser->id)
                ->get();
        }

        foreach ($recipients as $recipient) {
            $recipient->notify(new AnnouncementMessageNotification($event->announcement));
        }
    }
}

<?php

namespace Tests\Unit\Listeners;

use App\Events\AnnouncementMessageSent;
use App\Listeners\SendAnnouncementStoreNotification;
use App\Models\Announcement;
use App\Models\User;
use App\Models\Certification;
use App\Notifications\AnnouncementMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SendAnnouncementStoreNotificationTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_handle_sends_announcement_notification_recipient(): void
    {
        Notification::fake();

        $recipient = User::factory()->student()->create();

        $announcement = Announcement::factory()->create();

        $listener = new SendAnnouncementStoreNotification();
        $listener->handle(new AnnouncementMessageSent($announcement));

        Notification::assertSentTo(
            [$recipient],
            AnnouncementMessageNotification::class,
        );
    }

    public function test_handle_sends_announcement_notification_recipients(): void
    {
        Notification::fake();

        $recipients = User::factory()->student(15)->create();

        $announcement = Announcement::factory()->create();

        $listener = new SendAnnouncementStoreNotification();
        $listener->handle(new AnnouncementMessageSent($announcement));

        Notification::assertSentTo(
            [$recipients],
            AnnouncementMessageNotification::class,
        );
    }
}

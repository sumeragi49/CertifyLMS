<?php

declare(strict_types=1);

namespace Tests\Unit\Notifications;

use App\Models\Announcement;
use App\Models\User;
use App\Notifications\AnnouncementMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Tests\TestCase;

class AnnouncementMessageNotificationTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_to_mail_has_announcement_greeting(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();
        $announcement = Announcement::factory()->create();
        $notification = new AnnouncementMessageNotification($announcement);

        // Act
        $mail = $notification->toMail($admin);

        // Assert
        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertSame('こんにちは！', $mail->greeting);
    }

    public function test_to_database_announcement_message(): void
    {
        $admin = User::factory()->admin()->create();
        $announcement = Announcement::factory()->create();

        $admin->notify(new AnnouncementMessageNotification($announcement));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $admin->id,
            'type' => 'App\Notifications\AnnouncementMessageNotification',
        ]);
    }
}

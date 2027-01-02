<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Meeting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class SendMeetingReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        private Meeting $meeting,
        private string $window
    ) {
        $this->id = (string) Str::ulid();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $message = match ($this->window) {
            'eve' => '予定されていた面談が明日にあります',
            'one_hour_before' => '予定されていた面談が1時間後にあります',
        };

        return (new MailMessage)
            ->greeting('こんにちは！')
            ->line('予定されている面談の通知です')
            ->line($message)
            ->line('ご確認ください。');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $message = match ($this->window) {
            'eve' => '予定されていた面談が明日にあります',
            'one_hour_before' => '予定されていた面談が1時間後にあります',
        };

        return [
            'notification_type' => 'meeting_reminder',
            'title' => '面談の日程通知',
            'message' => $message,
        ];
    }
}

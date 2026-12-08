<?php

declare(strict_types=1);

namespace Tests\Unit\Notifications;

use App\Models\Meeting;
use App\Models\User;
use App\Notifications\SendMeetingReminderNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Tests\TestCase;

class SendMeetingReminderNotificationTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_to_mail_has_eve_meeting_greeting_for_student(): void
    {
        // Arrange
        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
            'scheduled_at' => now()->addDay(),
        ]);
        $window = 'eve';

        $notification = new SendMeetingReminderNotification($meeting, $window);

        // Act
        $mail = $notification->toMail($student);

        // Assert
        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertSame('こんにちは！', $mail->greeting);
    }

    public function test_to_database_has_eve_meeting_for_student(): void
    {
        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
            'scheduled_at' => now()->addDay(),
        ]);
        $window = 'eve';

        $student->notify(new SendMeetingReminderNotification($meeting, $window));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => 'App\Notifications\SendMeetingReminderNotification',
        ]);
    }

    public function test_to_mail_has_eve_meeting_greeting_for_coach(): void
    {
        // Arrange
        $coach = User::factory()->coach()->create();
        $meeting = Meeting::factory()->create([
            'coach_id' => $coach->id,
            'scheduled_at' => now()->addDay(),
        ]);
        $window = 'eve';

        $notification = new SendMeetingReminderNotification($meeting, $window);

        // Act
        $mail = $notification->toMail($coach);

        // Assert
        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertSame('こんにちは！', $mail->greeting);
    }

    public function test_to_database_has_eve_meeting_for_coach(): void
    {
        $coach = User::factory()->coach()->create();
        $meeting = Meeting::factory()->create([
            'coach_id' => $coach->id,
            'scheduled_at' => now()->addDay(),
        ]);
        $window = 'eve';

        $coach->notify(new SendMeetingReminderNotification($meeting, $window));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $coach->id,
            'type' => 'App\Notifications\SendMeetingReminderNotification',
        ]);
    }

    public function test_to_mail_has_one_hour_before_meeting_greeting_for_student(): void
    {
        // Arrange
        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
            'scheduled_at' => now()->addHour(),
        ]);
        $window = 'one_hour_before';

        $notification = new SendMeetingReminderNotification($meeting, $window);

        // Act
        $mail = $notification->toMail($student);

        // Assert
        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertSame('こんにちは！', $mail->greeting);
    }

    public function test_to_database_has_one_hour_before_meeting_for_student(): void
    {
        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
            'scheduled_at' => now()->addHour(),
        ]);
        $window = 'one_hour_before';

        $student->notify(new SendMeetingReminderNotification($meeting, $window));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => 'App\Notifications\SendMeetingReminderNotification',
        ]);
    }

    public function test_to_mail_has_one_hour_before_meeting_greeting_for_coach(): void
    {
        // Arrange
        $coach = User::factory()->coach()->create();
        $meeting = Meeting::factory()->create([
            'coach_id' => $coach->id,
            'scheduled_at' => now()->addHour(),
        ]);
        $window = 'one_hour_before';

        $notification = new SendMeetingReminderNotification($meeting, $window);

        // Act
        $mail = $notification->toMail($coach);

        // Assert
        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertSame('こんにちは！', $mail->greeting);
    }

    public function test_to_database_has_one_hour_before_meeting_for_coach(): void
    {
        $coach = User::factory()->coach()->create();
        $meeting = Meeting::factory()->create([
            'coach_id' => $coach->id,
            'scheduled_at' => now()->addHour(),
        ]);
        $window = 'one_hour_before';

        $coach->notify(new SendMeetingReminderNotification($meeting, $window));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $coach->id,
            'type' => 'App\Notifications\SendMeetingReminderNotification',
        ]);
    }
}

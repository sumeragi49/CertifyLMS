<?php

namespace Tests\Feature\Commands;

use App\Models\User;
use App\Models\Meeting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SendMeetingRemindersTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_user_update_meeting_notification_eve_at(): void
    {
        Notification::fake();
        $this->travelTo(Carbon::create(2026, 12, 1, 0, 0, 0));

        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
            'scheduled_at' => now()->addDay(),
        ]);

        $this->artisan('notifications:send-meeting-reminders --window=eve')
            ->assertExitCode(0)
            ->expectsOutputToContain('1時間前判定:');

        $this->assertSame('2026-12-01 00:00:00', $meeting->fresh()->notification_eve_at->format("Y-m-d H:i:s"));

        $this->travelBack();
    }

    public function test_user_update_meeting_notification_one_hour_before_at(): void
    {
        Notification::fake();
        $this->travelTo(Carbon::create(2026, 12, 1, 0, 0, 0));

        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
            'scheduled_at' => now()->addHour(),
        ]);

        $this->artisan('notifications:send-meeting-reminders --window=one_hour_before')
            ->assertExitCode(0)
            ->expectsOutputToContain('前日判定:');

        $this->assertSame('2026-12-01 00:00:00', $meeting->fresh()->notification_one_hour_before_at->format("Y-m-d H:i:s"));

        $this->travelBack();
    }
}

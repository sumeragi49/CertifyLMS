<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Meeting;
use App\Notifications\SendMeetingReminderNotification;
use Carbon\Carbon;

class SendMeetingReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-meeting-reminders {--window= : eve}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '面談予定の前日,一時間前になったお知らせ通知を送信します。';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $window = $this->option('window');

        if (! in_array($window, ['eve', 'one_hour_before'], true)) {
            $this->error("-> 対象の通知はありません。");
            return self::FAILURE;
        }

        $now = now();
        $eveDay = $now->copy()->addDay();
        $oneHourBefore = $now->copy()->addHour();

        $this->info("=== 判定基準日 ===");
        $this->info("前日判定: " . $eveDay->toDateString());
        $this->info("1時間前判定: " . $oneHourBefore->toDateString());
        $this->info("======");

        $query = Meeting::query()-> with(['student', 'coach']);

        if ($window === 'eve') {
            $query -> whereBetween('scheduled_at', [
                $eveDay->copy()->startOfDay(),
                $eveDay->copy()->endOfDay(),
            ])->whereNull('notification_eve_at');
        }

        if ($window === 'one_hour_before') {
            $query -> whereBetween('scheduled_at', [
                $oneHourBefore->copy()->startOfHour(),
                $oneHourBefore->copy()->endOfHour(),
            ])->whereNull('notification_one_hour_before_at');
        }

        $meetings = $query->get();

        $this->info("取得できた件数: " . $meetings->count() . "件");

        foreach ($meetings as $meeting) {
            if (! $meeting->student || ! $meeting->coach) {
                continue;
        }

            $meeting->student->notify(new SendMeetingReminderNotification($meeting, $window));
            $meeting->coach->notify(new SendMeetingReminderNotification($meeting, $window));

            if ($window === 'eve') {
                $meeting->update([
                    'notification_eve_at' => now(),
                ]);
            } else {
                $meeting->update([
                    'notification_one_hour_before_at' => now(),
                ]);
            }
        }

        return self::SUCCESS;
    }
}

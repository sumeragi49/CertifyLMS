<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Certification;
use App\Models\InfoNotification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student = User::where('email','student@certify-lms.test')
                -> first();

        $coach = User::where('email', 'coach@certify-lms.test')
              -> first();

        $allStudents = User::query()
                 -> where('role', 'student')
                 -> get();

        $targetCertification = Certification::query()
                            -> where('name', '基本情報技術者試験')
                            -> first();

        $certificationStudents = User::query()
                             -> with('enrollments')
                             -> whereHas('enrollments',
                                    fn ($q) => $q->where('certification_id', $targetCertification->id),
                                )
                             -> get();

        $targetStudent = User::query()
                      -> where('email', 'student@certify-lms.test')
                      -> first();

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\ChatMessageNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $student->id,
            'data' =>json_encode([
                "notification_type" => "chat_message_received",
                "title" => "チャットの返信",
                "message" => "新着のメッセージが届きました。",
                'url' => route('chat.index'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),

        ];
        DB::table('notifications')->insert($param);

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\QaReplyMessageNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $student->id,
            'data' => json_encode([
                "notification_type" => "qa_reply_received",
                "title" => "質問の返信",
                "message" => "質問の返答が届きました。",
                'url' => route('qa-board.index'),
            ], JSON_UNESCAPED_UNICODE),
            'read_at' => now(),
            'created_at' => now(),
        ];
        DB::table('notifications')->insert($param);

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\MeetingBookedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $student->id,
            'data' => json_encode([
                "notification_type" => "meeting_reserved",
                "title" => "面談の確定",
                "message" => "面談の予約が確定されました。",
                'url' => route('meetings.index'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ];
        DB::table('notifications')->insert($param);

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\MeetingBookedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $student->id,
            'data' => json_encode([
                "notification_type" => "meeting_canceled",
                "title" => "面談のキャンセル",
                "message" => "面談がキャンセルされました。",
                'url' => route('meetings.index'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ];
        DB::table('notifications')->insert($param);

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\MeetingBookedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $coach->id,
            'data' => json_encode([
                "notification_type" => "meeting_reserved",
                "title" => "面談の確定",
                "message" => "面談の予約が確定されました。",
                'url' => route('coach.meetings.index'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ];
        DB::table('notifications')->insert($param);

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\MeetingBookedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $coach->id,
            'data' => json_encode([
                "notification_type" => "meeting_canceled",
                "title" => "面談のキャンセル",
                "message" => "面談がキャンセルされました。",
                'url' => route('coach.meetings.index'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ];
        DB::table('notifications')->insert($param);

        $param = [
            'id' => Str::ulid(),
            'type' => 'App\Notifications\QaThreadNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $coach->id,
            'data' => json_encode([
                "notification_type" => "completion_approved",
                "title" => "問題の解決",
                "message" => "質問が解決状態になりました。",
                'url' => route('qa-board.index'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ];
        DB::table('notifications')->insert($param);

        $this->createAllStudentsNotification($allStudents);
        $this->createCertificationNotification($certificationStudents);
        $this->createOnlyUserNotification($targetStudent);
    }

    private function createAllStudentsNotification(Collection $allStudents): array
    {
        $allStudentsNotifications = [];
        foreach ($allStudents as $targetStudent)
            $allStudentNotifications []= InfoNotification::factory()
                ->state([
                    'type' => 'App\Notifications\AnnounceMessageNotification',
                    'notifiable_type' => 'App\Models\User',
                    'notifiable_id' => $targetStudent->id,
                    'data' => [
                        'notification_type' => 'admin_announcement','title' => 'メンテナンスのお知らせ',
                        'message' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
                    ],
                ])
                ->create();

        return $allStudentsNotifications;
    }

    private function createCertificationNotification(Collection $certificationStudents): array
    {
        $certificationNotifications = [];
        foreach ($certificationStudents as $targetStudent)
            $certificationNotifications []= InfoNotification::factory()
                ->state([
                    'type' => 'App\Notifications\AnnounceMessageNotification',
                    'notifiable_type' => 'App\Models\User',
                    'notifiable_id' => $targetStudent->id,
                    'data' => [
                        'notification_type' => 'admin_announcement','title' => '資格の試験日の変更のお知らせ','message' => '~月~日13:00から~月~日14:00からに試験日が変更になりました。受験者は注意してください。'
                    ],
                ])
                ->create();

        return $certificationNotifications;
    }

    private function createOnlyUserNotification(User $targetStudent): InfoNotification
    {
        $onlyUserNotification = InfoNotification::factory()
            ->state([
                'type' => 'App\Notifications\AnnounceMessageNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $targetStudent->id,
                'data' => [
                    'notification_type' => 'admin_announcement',
                    'title' => '試験合格の通知',
                    'message' => '受講していた資格の取得おめでとうございます。現在受講中の資格の取得も頑張ってください。',
                ],
            ])
            ->create();

        return $onlyUserNotification;
    }
}

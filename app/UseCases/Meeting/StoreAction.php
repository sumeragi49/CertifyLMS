<?php

declare(strict_types=1);

namespace App\UseCases\Meeting;

use App\Enums\MeetingStatus;
use App\Events\MeetingReserved;
use App\Exceptions\MeetingQuota\InsufficientMeetingQuotaException;
use App\Exceptions\Mentoring\MeetingNoAvailableCoachException;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\Meeting;
use App\Models\User;
use App\Services\CoachMeetingLoadService;
use App\Services\GoogleCalendarService;
use App\Services\MeetingAvailabilityService;
use App\Services\MeetingQuotaService;
use App\UseCases\MeetingQuota\ConsumeQuotaAction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class StoreAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(
        Enrollment $enrollment,
        Request $request,
        MeetingAvailabilityService $availabilityService,
        CoachMeetingLoadService $coachLoadService,
        MeetingQuotaService $quotaService,
        ConsumeQuotaAction $consumeAction,
        GoogleCalendarService $calendarService,
    ): Meeting {
        $scheduledAt = Carbon::parse($request->validated('scheduled_at'));
        $topic = $request->validated('topic');
        $student = $enrollment->user;

        $meeting = DB::transaction(function () use (
            $enrollment,
            $student,
            $scheduledAt,
            $topic,
            $availabilityService,
            $coachLoadService,
            $quotaService,
            $consumeAction,
            $calendarService,
        ) {
            if ($quotaService->remaining($student) < 1) {
                throw new InsufficientMeetingQuotaException;
            }

            $availabilityService->validateSlot($enrollment->certification, $scheduledAt);

            $candidates = $this->findAvailableCoaches($enrollment->certification, $scheduledAt);
            if ($candidates->isEmpty()) {
                throw new MeetingNoAvailableCoachException;
            }

            $coach = $coachLoadService->leastLoadedCoach($candidates);

            try {
                $meeting = Meeting::create([
                    'enrollment_id' => $enrollment->id,
                    'coach_id' => $coach->id,
                    'student_id' => $student->id,
                    'scheduled_at' => $scheduledAt,
                    'status' => MeetingStatus::Reserved->value,
                    'topic' => $topic,
                    'meeting_url_snapshot' => $coach->meeting_url,
                ]);
            } catch (UniqueConstraintViolationException $e) {
                // 同時刻に他受講生が先行予約した race condition: UNIQUE(coach_id, scheduled_at) で弾かれた
                throw new MeetingNoAvailableCoachException($e);
            }

            $transaction = ($consumeAction)($student, $meeting->id);
            $meeting->update(['meeting_quota_transaction_id' => $transaction->id]);

            DB::afterCommit(function () use ($meeting, $coach, $topic, $calendarService): void {
                broadcast(new MeetingReserved($meeting->load('student')))->toOthers();

                if ($coach && $coach->googleCredential) {
                    try {
                        $start = Carbon::parse($meeting->scheduled_at)->timezone('Asia/Tokyo');
                        $end = $start->copy()->addHour();
                        $title = '面談: '.($meeting->student->name ?? '受講生');

                        $description = collect([
                            $topic ? "相談内容: {$topic}" : null,
                            $meeting->meeting_url_snapshot ? "面談URL: {$meeting->meeting_url_snapshot}" : null,
                        ])->filter()->implode("\n");

                        $googleEventId = $calendarService->createEvent(
                            user: $coach,
                            title: $title,
                            start: $start,
                            end: $end,
                            description: $meeting->notes ?? 'アプリから予約された面談です。'
                        );

                        $meeting->update(['google_event_id' => $googleEventId]);

                    } catch (Throwable $e) {
                        // Google APIの通信エラー等で面談予約自体をロールバックさせない場合はログ記録のみにする
                        Log::error('Googleカレンダーへの予定登録に失敗しました', [
                            'meeting_id' => $meeting->id,
                            'coach_id' => $coach->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            });

            return $meeting->fresh();
        });

        return $meeting;
    }

    /**
     * 担当コーチ集合のうち、(1) 当該時刻に有効な availability 枠があり、
     * (2) 当該時刻に reserved / completed の Meeting を持たないコーチ集合を返す。
     *
     * @return Collection<int, User>
     */
    private function findAvailableCoaches(Certification $certification, Carbon $scheduledAt): Collection
    {
        $time = $scheduledAt->format('H:i:s');

        return $certification->coaches()
            ->whereHas('coachAvailabilities', function ($q) use ($scheduledAt, $time) {
                $q->where('day_of_week', $scheduledAt->dayOfWeek)
                    ->where('is_active', true)
                    ->where('start_time', '<=', $time)
                    ->where('end_time', '>', $time);
            })
            ->whereDoesntHave('meetingsAsCoach', function ($q) use ($scheduledAt) {
                $q->where('scheduled_at', $scheduledAt)
                    ->whereIn('status', [MeetingStatus::Reserved->value, MeetingStatus::Completed->value]);
            })
            ->get();
    }
}

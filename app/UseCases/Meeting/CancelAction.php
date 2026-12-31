<?php

declare(strict_types=1);

namespace App\UseCases\Meeting;

use App\Enums\MeetingStatus;
use App\Events\MeetingCancelReserved;
use App\Exceptions\Mentoring\MeetingAlreadyStartedException;
use App\Exceptions\Mentoring\MeetingStatusTransitionException;
use App\Models\Meeting;
use App\Services\GoogleCalendarService;
use App\UseCases\MeetingQuota\RefundQuotaAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class CancelAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(
        Meeting $meeting,
        RefundQuotaAction $refundAction,
        GoogleCalendarService $calendarService,
    ): void {
        $googleEventId = $meeting->google_event_id;
        $actor = auth()->user();

        $coach = $meeting->coach;

        DB::transaction(function () use ($meeting, $actor, $refundAction) {
            $locked = Meeting::query()->whereKey($meeting->id)->lockForUpdate()->first();
            if ($locked === null || $locked->status !== MeetingStatus::Reserved) {
                throw MeetingStatusTransitionException::forCancel();
            }

            if ($locked->scheduled_at->lessThanOrEqualTo(now())) {
                throw new MeetingAlreadyStartedException;
            }

            $transaction = $refundAction($meeting->student, $meeting->id);

            $locked->update([
                'status' => MeetingStatus::Canceled->value,
                'canceled_by_user_id' => $actor->id,
                'canceled_at' => now(),
            ]);
        });

        DB::afterCommit(function () use ($meeting, $coach, $googleEventId, $calendarService): void {
            broadcast(new MeetingCancelReserved($meeting->load('student', 'coach')))->toOthers();

            if ($coach && $coach->googleCredential && $googleEventId) {
                try {
                    $calendarService->deleteEvent($coach, $googleEventId);
                } catch (Throwable $e) {
                    // すでにGoogle側で削除済み(404/410)の場合や通信エラー時はログ記録のみ行う
                    Log::error('Googleカレンダーの予定削除に失敗しました', [
                        'meeting_id' => $meeting->id,
                        'coach_id' => $coach->id,
                        'google_event_id' => $googleEventId,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });
    }
}

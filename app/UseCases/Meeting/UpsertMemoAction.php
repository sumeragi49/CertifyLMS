<?php

declare(strict_types=1);

namespace App\UseCases\Meeting;

use App\Enums\MeetingStatus;
use App\Http\Requests\Meeting\UpsertMemoRequest;
use App\Models\Meeting;
use App\Models\MeetingMemo;
use Illuminate\Support\Facades\DB;

final class UpsertMemoAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(Meeting $meeting, UpsertMemoRequest $request): MeetingMemo
    {
        $body = $request->validated('body');

        $meetingMemo = DB::transaction(function () use ($meeting, $body) {
            if (! in_array($meeting->status, [MeetingStatus::Reserved, MeetingStatus::Completed], true)) {
                throw MeetingStatusTransitionException::forMemo();
            }

            return MeetingMemo::updateOrCreate(
                ['meeting_id' => $meeting->id],
                ['body' => $body],
            );
        });

        return $meetingMemo;
    }
}

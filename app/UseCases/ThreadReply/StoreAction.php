<?php

declare(strict_types=1);

namespace App\UseCases\ThreadReply;

use App\Events\QaReplyReserved;
use App\Models\QaReply;
use App\Models\QaThread;
use Illuminate\Support\Facades\DB;

final class StoreAction
{
    public function __invoke(QaThread $thread, array $validated): QaReply
    {
        return DB::transaction(function () use ($thread, $validated) {
            $reply = QaReply::create([
                'user_id' => auth()->user()->id,
                'qa_thread_id' => $thread->id,
                'body' => $validated['body'],
            ]);

            DB::afterCommit(function () use ($reply): void {
                broadcast(new QaReplyReserved($reply->load('user')))->toOthers();
            });

            return $reply;
        });
    }
}

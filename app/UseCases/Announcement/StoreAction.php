<?php

declare(strict_types=1);

namespace App\UseCases\Announcement;

use App\Events\AnnouncementMessageSent;
use App\Enums\AnnouncementTargetType;
use App\Models\User;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

final class StoreAction
{
    public function __invoke(User $admin, array $validated): Announcement
    {
        $targetCertification = null;
        $targetUser = null;
        $dispatchedCount = null;

        if ($validated['target_type'] === 'certification') {
            $targetCertification = $validated['target_certification_id'] ?? null;
            $dispatchedCount = User::with('enrollments')
                             -> whereHas(
                                    'enrollments',
                                    fn ($q) => $q->where('certification_id', $validated['target_certification_id']),
                            )
                             -> where('role', 'student')
                             -> get()
                             -> count();

        } elseif ($validated['target_type'] === 'student') {
            $targetUser = $validated['target_user_id'] ?? null;
            $dispatchedCount = 1;

        } elseif ($validated['target_type'] === 'all_students') {
            $targetCertification = null;
            $targetUser = null;
            $dispatchedCount = User::query()
                            -> where('role', 'student')
                            -> get()
                            -> count();
        }

        return DB::transaction(function () use ($validated, $targetCertification, $targetUser, $dispatchedCount, $admin) {
            $announcement = Announcement::create([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'target_type' => $validated['target_type'],
                'target_certification_id' => $targetCertification,
                'target_user_id' => $targetUser,
                'dispatched_count' => $dispatchedCount,
                'dispatched_at' => now(),
                'dispatcher_id' => $admin->id,
            ]);

            DB::afterCommit(function () use ($announcement): void {
                event(new AnnouncementMessageSent($announcement));
            });

            return $announcement;
        });
    }
}
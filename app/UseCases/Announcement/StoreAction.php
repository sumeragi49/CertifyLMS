<?php

declare(strict_types=1);

namespace App\UseCases\Announcement;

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

        if ($validated['target_type'] === 'certification') {
            $targetCertification = $validated['target_certification_id'] ?? null;
        } elseif ($validated['target_type'] === 'student') {
            $targetUser = $validated['target_user_id'] ?? null;
        } elseif ($validated['target_type'] === 'all_student') {
            $targetCertification = null;
            $targetUser = null;
        }

        return DB::transaction(fn () => Announcement::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'target_type' => $validated['target_type'],
            'target_certification_id' => $targetCertification,
            'target_user_id' => $targetUser,
            'dispatched_count' => null,
            'dispatched_at' => now(),
            'dispatcher_id' => $admin->id,
        ]));
    }
}
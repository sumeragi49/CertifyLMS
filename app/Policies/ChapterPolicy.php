<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Chapter;
use App\Models\Part;
use App\Models\User;

/**
 * Chapter の認可ポリシー。
 *
 * - admin: 全資格配下を CRUD 可
 * - coach: 担当資格配下のみ CRUD 可
 * - student: Published 状態のみ閲覧可
 */
class ChapterPolicy
{
    public function viewAny(User $auth, Part $part): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->partAssignedCoach($auth, $part->certification),
            default => false,
        };
    }

    public function view(User $auth, Chapter $chapter): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->chapterAssignedCoach($auth, $chapter),
            UserRole::Student => true && $this->chapterStudent($auth, $chapter) && $auth->status !== UserStatus::Graduated
            && $chapter->status === ContentStatus::Published,
            default => $chapter->status === ContentStatus::Published,
        };
    }

    public function create(User $auth, Part $part): bool
    {
        return $this->partCanManage($auth, $part);
    }

    public function update(User $auth, Chapter $chapter): bool
    {
        return $this->chapterCanManage($auth, $chapter);
    }

    public function delete(User $auth, Chapter $chapter): bool
    {
        return $this->chapterCanManage($auth, $chapter);
    }

    public function publish(User $auth, Chapter $chapter): bool
    {
        return $this->chapterCanManage($auth, $chapter);
    }

    public function unpublish(User $auth, Chapter $chapter): bool
    {
        return $this->chapterCanManage($auth, $chapter);
    }

    public function reorder(User $auth, Part $part): bool
    {
        return $this->canManage($auth, $part);
    }

    private function partCanManage(User $auth, Part $part): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->partAssignedCoach($auth, $part),
            default => false,
        };
    }

    private function partAssignedCoach(User $coach, Part $part): bool
    {
        return $part->certification->coaches()->where('users.id', $coach->id)->exists();
    }

    private function chapterCanManage(User $auth, Chapter $chapter): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->chapterAssignedCoach($auth, $chapter),
            default => false,
        };
    }

    private function chapterAssignedCoach(User $coach, Chapter $chapter): bool
    {
        return $chapter->part->certification->coaches()->where('users.id', $coach->id)->exists();
    }

    private function chapterStudent(User $student, Chapter $chapter): bool
    {
        return $chapter->part->certification->enrollments()->where('user_id', $student->id)->exists();
    }
}

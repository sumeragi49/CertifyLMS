<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Chapter;
use App\Models\Section;
use App\Models\User;

/**
 * Section の認可ポリシー。
 *
 * - admin: 全資格配下を CRUD 可
 * - coach: 担当資格配下のみ CRUD 可、Draft 状態の view も可
 * - student: Section / Chapter / Part が全て Published 状態のときのみ閲覧可(cascade visibility)
 */
class SectionPolicy
{
    public function viewAny(User $auth, Chapter $chapter): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->chapterAssignedCoach($auth, $chapter),
            default => false,
        };
    }

    public function view(User $auth, Section $section): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->sectionAssignedCoach($auth, $section),
            UserRole::Student => true
                && $this->sectionStudent($auth, $section)
                && $auth->status !== UserStatus::Graduated
                && $section->status === ContentStatus::Published
                && $section->chapter->status === ContentStatus::Published
                && $section->chapter->part->status === ContentStatus::Published,
            default => false,
        };
    }

    public function create(User $auth, Chapter $chapter): bool
    {
        return $this->chapterCanManage($auth, $chapter);
    }

    public function update(User $auth, Section $section): bool
    {
        return $this->sectionCanManage($auth, $section);
    }

    public function delete(User $auth, Section $section): bool
    {
        return $this->sectionCanManage($auth, $section);
    }

    public function publish(User $auth, Section $section): bool
    {
        return $this->sectionCanManage($auth, $section);
    }

    public function unpublish(User $auth, Section $section): bool
    {
        return $this->sectionCanManage($auth, $section);
    }

    public function reorder(User $auth, Chapter $chapter): bool
    {
        return $this->chapterCanManage($auth, $chapter);
    }

    public function preview(User $auth, Section $section): bool
    {
        return $this->sectionCanManage($auth, $section);
    }

    public function sectionView(User $auth, Section $section): bool
    {
        return $auth->role === UserRole::Student && $this->sectionStudent($auth, $section);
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

    private function sectionCanManage(User $auth, Section $section): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->sectionAssignedCoach($auth, $section),
            default => false,
        };
    }

    private function sectionAssignedCoach(User $coach, Section $section): bool
    {
        return $section->chapter->part->certification->coaches()->where('users.id', $coach->id)->exists();
    }

    private function sectionStudent(User $student, Section $section): bool
    {
        return $section->chapter->part->certification->enrollments()->where('user_id', $student->id)->exists();
    }
}

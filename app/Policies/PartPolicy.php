<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Certification;
use App\Models\Part;
use App\Models\User;

/**
 * Part の認可ポリシー。
 *
 * - admin: 全資格配下を CRUD 可
 * - coach: 担当資格(certification_coach_assignments)配下のみ CRUD 可
 * - student: Published 状態のみ閲覧可
 */
class PartPolicy
{
    public function viewAny(User $auth, Certification $certification): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->certAssignedCoach($auth, $certification),
            default => false,
        };
    }

    public function view(User $auth, Part $part): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->certAssignedCoach($auth, $part->certification),
            UserRole::Student => true && $this->partStudent($auth, $part) && $auth->status !== UserStatus::Graduated
            && $part->status === ContentStatus::Published,
            default => $part->status === ContentStatus::Published,
        };
    }

    public function create(User $auth, Certification $certification): bool
    {
        return $this->certCanManage($auth, $certification);
    }

    public function update(User $auth, Part $part): bool
    {
        return $this->partCanManage($auth, $part);
    }

    public function delete(User $auth, Part $part): bool
    {
        return $this->partCanManage($auth, $part);
    }

    public function publish(User $auth, Part $part): bool
    {
        return $this->partCanManage($auth, $part);
    }

    public function unpublish(User $auth, Part $part): bool
    {
        return $this->partCanManage($auth, $part);
    }

    public function reorder(User $auth, Certification $certification): bool
    {
        return $this->certCanManage($auth, $certification);
    }

    private function certCanManage(User $auth, Certification $certification): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->certAssignedCoach($auth, $certification),
            default => false,
        };
    }

    private function certAssignedCoach(User $coach, Certification $certification): bool
    {
        return $certification->coaches()->where('users.id', $coach->id)->exists();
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

    private function partStudent(User $student, Part $part): bool
    {
        return $part->certification->enrollments()->where('user_id', $student->id)->exists();
    }
}

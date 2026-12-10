<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Section;
use App\Models\SectionImage;
use App\Models\User;

/**
 * 教材内画像(SectionImage) の認可ポリシー。コーチは担当資格配下のセクション、admin は全資格でアップロード / 削除可。
 */
class SectionImagePolicy
{
    public function create(User $auth, Section $section): bool
    {
        return $this->sectionCanManage($auth, $section);
    }

    public function delete(User $auth, SectionImage $image): bool
    {
        return $this->imageCanManage($auth, $image);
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

    private function imageCanManage(User $auth, SectionImage $image): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->imageAssignedCoach($auth, $image),
            default => false,
        };
    }

    private function imageAssignedCoach(User $coach, SectionImage $image): bool
    {
        return $image->section->chapter->part->certification->coaches()->where('users.id', $coach->id)->exists();
    }
}

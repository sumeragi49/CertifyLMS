<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Certificate;
use App\Models\User;

class DownloadPolicy
{
    /**
     * Create a new policy instance.
     */
    public function pdf(User $auth, Certificate $certificate): bool
    {
        return match ($auth->role) {
            UserRole::Admin => true,
            UserRole::Coach => true && $this->assignedCoach($auth, $certificate),
            UserRole::Student => true && $auth->id === $certificate->user_id,
            default => false,
        };
    }

    private function assignedCoach(User $coach, Certificate $certificate): bool
    {
        return $certificate->enrollment->certification->coaches()->where('users.id', $coach->id)->exists();
    }
}

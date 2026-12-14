<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\QaReply;
use App\Models\User;

class ReplyPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, QaReply $reply): bool
    {
        return $user->id === $reply->user_id && $user->status !== UserStatus::Graduated;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return match ($user->role) {
            UserRole::Coach => true,
            UserRole::Student => true && $user->status !== UserStatus::Graduated,
            default => false,
        };
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, QaReply $reply): bool
    {
        return $user->id === $reply->user_id && $user->status !== UserStatus::Graduated;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, QaReply $reply): bool
    {
        return $user->id === $reply->user_id && $user->status !== UserStatus::Graduated || in_array($user->role, [UserRole::Admin], true);
    }
}

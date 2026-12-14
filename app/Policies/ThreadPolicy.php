<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\QaThread;
use App\Models\User;

class ThreadPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // return $user->role === UserRole::Student;
        return match ($user->role) {
            UserRole::Admin => true,
            UserRole::Coach => true,
            UserRole::Student => true && $user->status !== UserStatus::Graduated,
            default => false,
        };
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return match ($user->role) {
            UserRole::Admin => true,
            UserRole::Coach => true,
            UserRole::Student => true && $user->status !== UserStatus::Graduated,
            default => false,
        };
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return match ($user->role) {
            UserRole::Admin => true,
            UserRole::Coach => true,
            UserRole::Student => true && $user->status !== UserStatus::Graduated,
            default => false,
        };
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, QaThread $thread): bool
    {
        return $user->id === $thread->user_id && $user->status !== UserStatus::Graduated;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, QaThread $thread): bool
    {
        return $user->id === $thread->user_id && $user->status !== UserStatus::Graduated || in_array($user->role, [UserRole::Admin], true);
    }

    /**
     * Determine whether the user can resolve the model.
     */
    public function resolve(User $user, QaThread $thread): bool
    {
        return $user->id === $thread->user_id && $user->status !== UserStatus::Graduated;
    }

    /**
     * Determine whether the user can unresolve the model.
     */
    public function unResolve(User $user, QaThread $thread): bool
    {
        return $user->id === $thread->user_id && $user->status !== UserStatus::Graduated;
    }
}

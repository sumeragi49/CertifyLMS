<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\AiConversation;
use App\Models\User;

class AiConversationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $auth): bool
    {
        return $auth->role === UserRole::Student;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $auth, AiConversation $conversation): bool
    {
        return $auth->id === $conversation->user_id && $auth->role === UserRole::Student;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $auth): bool
    {
        return $auth->role === UserRole::Student;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $auth, AiConversation $conversation): bool
    {
        return $auth->id === $conversation->user_id && $auth->role === UserRole::Student;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $auth, AiConversation $conversation): bool
    {
        return $auth->id === $conversation->user_id && $auth->role === UserRole::Student;
    }
}

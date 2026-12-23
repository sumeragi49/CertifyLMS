<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class AiMessagePolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $auth): bool
    {
        return $auth->role === UserRole::Student;
    }
}

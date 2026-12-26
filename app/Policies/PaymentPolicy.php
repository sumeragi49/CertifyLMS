<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class PaymentPolicy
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
    public function create(User $auth): bool
    {
        return $auth->role === UserRole::Student;
    }

    /**
     * Determine whether the user can create models.
     */
    public function success(User $auth): bool
    {
        return $auth->role === UserRole::Student;
    }
}

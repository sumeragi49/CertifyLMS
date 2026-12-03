<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EnrollmentNotePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Enrollment $enrollment): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Coach], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EnrollmentNote $enrollmentNote): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Enrollment $enrollment): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Coach], true);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EnrollmentNote $note): bool
    {
        return $user->id === $note->user_id || in_array($user->role, [UserRole::Admin], true);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EnrollmentNote $note): bool
    {
        return $user->id === $note->user_id || in_array($user->role, [UserRole::Admin], true);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EnrollmentNote $enrollmentNote): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EnrollmentNote $enrollmentNote): bool
    {
        //
    }
}

<?php

declare(strict_types=1);

namespace App\UseCases\Meeting;

use App\Enums\EnrollmentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

final class CreateFallbackAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(User $user): Collection
    {
        $enrollments = $user
            ?->enrollments()
            ->whereIn('status', [EnrollmentStatus::Learning->value, EnrollmentStatus::Passed->value])
            ->with('certification')
            ->get();

        return $enrollments;
    }
}

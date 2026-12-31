<?php

declare(strict_types=1);

namespace App\UseCases\Meeting;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;

final class CreateAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(Enrollment $enrollment): Enrollment
    {
        abort_unless($enrollment->user_id === auth()->id(), 403);
        abort_unless($enrollment->status === EnrollmentStatus::Learning, 403);

        $enrollment->loadMissing('certification');

        return $enrollment;
    }
}

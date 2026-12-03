<?php

declare(strict_types=1);

namespace App\UseCases\EnrollmentNote;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use Illuminate\Support\Facades\DB;

final class StoreAction
{
    public function __invoke(
        User $coach,
        array $validated,
        Enrollment $enrollment,
        ): EnrollmentNote
    {
        return DB::transaction(fn () => EnrollmentNote::create([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => $validated['body'],
        ]));
    }
}
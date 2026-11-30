<?php

declare(strict_types=1);

namespace App\UseCases\EnrollmentGoal;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use Illuminate\Support\Facades\DB;

final class StoreAction
{
    public function __invoke(
        User $student,
        array $validated,
        Enrollment $enrollment,
        ): EnrollmentGoal
    {
        return DB::transaction(fn () => EnrollmentGoal::create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'title' => $validated['title'],
            'target_date' => $validated['target_date'],
            'description' => $validated['description'],
        ]));
    }
}
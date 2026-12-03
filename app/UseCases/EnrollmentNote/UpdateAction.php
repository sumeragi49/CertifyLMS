<?php

declare(strict_types=1);

namespace App\UseCases\EnrollmentNote;

use App\Models\User;
use App\Models\EnrollmentNote;
use Illuminate\Support\Facades\DB;

final class UpdateAction
{
    public function __invoke(
        User $coach,
        EnrollmentNote $note,
        array $validated
    ): EnrollmentNote
    {
        return DB::transaction(function () use ($note, $validated) {
            $note->update($validated);

            return $note->fresh();
        });
    }
}
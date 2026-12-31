<?php

declare(strict_types=1);

namespace App\UseCases\Meeting;

use App\Models\Meeting;

final class ShowAction
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(Meeting $meeting): Meeting
    {
        $meeting->loadMissing([
            'enrollment.certification',
            'coach',
            'student',
            'canceledBy',
            'meetingMemo',
        ]);

        return $meeting;
    }
}

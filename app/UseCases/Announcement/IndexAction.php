<?php

declare(strict_types=1);

namespace App\UseCases\Announcement;

use App\Models\User;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Collection;

final class IndexAction
{
    /**
     * @return Collection<int, CertificationCategory>
     */
    public function __invoke(User $admin): array
    {
        $announcements = Announcement::query()
                      -> paginate(10);

        return [
            'announcements' => $announcements,
        ];
    }
}
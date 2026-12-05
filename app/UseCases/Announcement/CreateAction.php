<?php

declare(strict_types=1);

namespace App\UseCases\Announcement;

use App\Models\Certification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * 指定資格配下の Part 一覧を、配下 Chapter の Section 件数付きで Eager Load して返すユースケース。
 */
final class CreateAction
{
    /**
     * @return Collection<int, Part>
     */
    public function __invoke(): array
    {
        $students = User::query()
                 -> where('role', 'student')
                 -> get();

        $certifications = Certification::query()
                       -> where('status', 'published')
                       -> get();

        return [
            'students' => $students,
            'certifications' => $certifications,
        ];
    }
}
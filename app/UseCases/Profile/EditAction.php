<?php

declare(strict_types=1);

namespace App\UseCases\Profile;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class EditAction
{
    public function __invoke(User $user, array $tabs = []): Array
    {
        $activeTab = $tabs['tab'] ?? null;

        $tabs = [
            'profile' => 'プロフィール',
            'password' => 'パスワード',
        ];

        return [
            'user' => $user,
            'activeTab' => $activeTab,
            'tabs' => $tabs,
        ];
    }
}
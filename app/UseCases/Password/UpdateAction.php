<?php

declare(strict_types=1);

namespace App\UseCases\Password;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

final class UpdateAction
{
    public function __invoke(User $user, array $validated): User
    {
        return DB::transaction(function () use ($user,$validated) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            return $user->fresh();
        });
    }
}
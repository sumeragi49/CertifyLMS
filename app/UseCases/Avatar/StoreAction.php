<?php

declare(strict_types=1);

namespace App\UseCases\Avatar;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class StoreAction
{
    public function __invoke(User $user, array $validated): User
    {
        if (request('avatar')) {
            $file = request()->file('avatar')->getClientOriginalName();

            $name = now()->format('Ymd_His').'_'.$file;

            request()->file('avatar')->storeAs('images', $name, 'public');

            $validated['avatar'] = '/storage/images/'.$name;
        }

        return DB::transaction(function () use ($user, $validated) {
            $user->update([
                'avatar_url' => $validated['avatar'],
            ]);

            return $user->fresh();
        });
    }
}

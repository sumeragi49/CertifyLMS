<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Password\UpdateRequest;
use App\UseCases\Password\UpdateAction;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, UpdateAction $action): RedirectResponse
    {
        $user = auth()->user();

        $action($user, $request->validated());

        return redirect()
            ->route('settings.profile.edit')
            ->with('success', 'パスワードを変更しました。');
    }
}
